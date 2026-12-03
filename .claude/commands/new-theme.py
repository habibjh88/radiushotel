#!/usr/bin/env python3
"""
Clone this theme and its companion "<theme>-core" plugin under a new name.

    python3 .claude/commands/new-theme.py radiushotel [--dry-run]

The source theme and plugin are only read, never written. The copies are created
next to them (../radiushotel and ../radiushotel-core), with every case variant of the old
name replaced in file contents and in file/folder names:

    RADIUSHOTEL -> RADIUSHOTEL,  RadiusHotel -> RadiusHotel,  radiushotel -> radiushotel
"""
import argparse
import os
import re
import shutil
import sys
import uuid

# Not copied: VCS data, dependencies (reinstall with bun), build output.
SKIP_DIRS = {".git", "node_modules", "build", ".sass-cache", ".idea", ".vscode"}
SKIP_FILES = {".DS_Store", "Thumbs.db"}
SKIP_EXT = {".zip"}


def variants(name):
    return {
        "upper": name.upper(),
        "title": name[0].upper() + name[1:],
        "lower": name.lower(),
    }


def make_replacer(old, new):
    o, n = variants(old), variants(new)
    mapping = {o["upper"]: n["upper"], o["title"]: n["title"], o["lower"]: n["lower"]}
    pattern = re.compile(re.escape(old), re.IGNORECASE)

    def replace(text):
        odd = [0]

        def sub(m):
            if m.group(0) in mapping:
                return mapping[m.group(0)]
            # Any other mixed casing falls back to the lowercase new name.
            odd[0] += 1
            return n["lower"]

        text, count = pattern.subn(sub, text)
        return text, count, odd[0]

    return replace


def is_text(data):
    if b"\0" in data[:8192]:
        return False
    try:
        data.decode("utf-8")
        return True
    except UnicodeDecodeError:
        return False


def clone(src, dst, replace, dry_run, stats):
    for root, dirs, files in os.walk(src):
        dirs[:] = sorted(d for d in dirs if d not in SKIP_DIRS)
        rel = os.path.relpath(root, src)
        out_dir = dst if rel == "." else os.path.join(dst, replace(rel)[0])
        if not dry_run:
            os.makedirs(out_dir, exist_ok=True)
        for f in sorted(files):
            if f in SKIP_FILES or os.path.splitext(f)[1].lower() in SKIP_EXT:
                continue
            src_file = os.path.join(root, f)
            new_name, renamed, _ = replace(f)
            dst_file = os.path.join(out_dir, new_name)
            if renamed:
                stats["renamed"] += 1
            if os.path.islink(src_file):
                if not dry_run:
                    os.symlink(os.readlink(src_file), dst_file)
                continue
            with open(src_file, "rb") as fh:
                data = fh.read()
            if is_text(data):
                text, n, odd = replace(data.decode("utf-8"))
                if n:
                    stats["files"] += 1
                    stats["hits"] += n
                if odd:
                    stats["odd"].append(os.path.relpath(dst_file, dst))
                if re.search(r's:\d+:"[^"]*' + re.escape(stats["new"]), text):
                    stats["serialized"].append(os.path.relpath(dst_file, dst))
                if not dry_run:
                    with open(dst_file, "w", encoding="utf-8", newline="") as fh:
                        fh.write(text)
                    shutil.copystat(src_file, dst_file)
            else:
                stats["binary"] += 1
                if not dry_run:
                    shutil.copy2(src_file, dst_file)


def fix_composer(dst):
    """PSR-4 prefix lengths change with the name, and the autoloader class suffix must be
    unique, or the old and new plugin can't be active together (class redeclared fatal)."""
    comp = os.path.join(dst, "vendor", "composer")
    if not os.path.isdir(comp):
        return
    static = os.path.join(comp, "autoload_static.php")
    if os.path.exists(static):
        with open(static, encoding="utf-8") as fh:
            s = fh.read()
        # Rebuild $prefixLengthsPsr4 (grouped by first letter) from the $prefixDirsPsr4 keys.
        dirs = re.search(r"\$prefixDirsPsr4 = array \((.*?)\n    \);", s, re.S)
        if dirs:
            groups = {}
            for p in re.findall(r"^        '((?:[^'\\]|\\\\)+)' =>", dirs.group(1), re.M):
                groups.setdefault(p[0], []).append(p)
            block = "public static $prefixLengthsPsr4 = array (\n"
            for letter, prefixes in groups.items():
                block += "        '%s' => \n        array (\n" % letter
                for p in prefixes:
                    block += "            '%s' => %d,\n" % (p, len(p.replace("\\\\", "\\")))
                block += "        ),\n"
            block += "    );"
            s = re.sub(r"public static \$prefixLengthsPsr4 = array \(.*?\n    \);", lambda _: block, s, count=1, flags=re.S)
        with open(static, "w", encoding="utf-8") as fh:
            fh.write(s)
    real = os.path.join(comp, "autoload_real.php")
    if os.path.exists(real):
        with open(real, encoding="utf-8") as fh:
            m = re.search(r"ComposerAutoloaderInit([0-9a-f]+)", fh.read())
        if m:
            old_hash, new_hash = m.group(1), uuid.uuid4().hex
            for root, _, files in os.walk(os.path.join(dst, "vendor")):
                for f in files:
                    if f.endswith(".php"):
                        p = os.path.join(root, f)
                        with open(p, encoding="utf-8") as fh:
                            c = fh.read()
                        if old_hash in c:
                            with open(p, "w", encoding="utf-8") as fh:
                                fh.write(c.replace(old_hash, new_hash))


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("name", help="new theme slug, e.g. radiushotel")
    ap.add_argument("--dry-run", action="store_true")
    # Accept the "-radiushotel" flag style: strip dashes from anything that isn't a known option.
    argv = [a if a in ("--dry-run", "-h", "--help") else a.lstrip("-") for a in sys.argv[1:]]
    args = ap.parse_args(argv)

    new = args.name.strip()
    if not re.fullmatch(r"[A-Za-z][A-Za-z0-9]*", new):
        sys.exit("Name must be letters/digits only, starting with a letter (it becomes a PHP namespace): %r" % new)

    theme_src = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
    old = os.path.basename(theme_src)
    plugin_src = os.path.join(os.path.dirname(theme_src), old + "-core")
    if new.lower() == old.lower():
        sys.exit("New name equals the current name.")
    if not os.path.isdir(plugin_src):
        sys.exit("Companion plugin not found: %s" % plugin_src)

    replace = make_replacer(old, new)
    jobs = [
        (theme_src, os.path.join(os.path.dirname(theme_src), new.lower())),
        (plugin_src, os.path.join(os.path.dirname(plugin_src), new.lower() + "-core")),
    ]
    for _, dst in jobs:
        if os.path.exists(dst):
            sys.exit("Destination already exists, not overwriting: %s" % dst)

    v = variants(new)
    print("%s -> %s / %s / %s%s" % (old, v["upper"], v["title"], v["lower"], "  (dry run)" if args.dry_run else ""))
    for src, dst in jobs:
        stats = dict(new=v["lower"], files=0, hits=0, renamed=0, binary=0, odd=[], serialized=[])
        clone(src, dst, replace, args.dry_run, stats)
        if not args.dry_run:
            fix_composer(dst)
        print("\n%s\n  -> %s" % (src, dst))
        print("  %d replacements in %d files, %d paths renamed, %d binary files copied as-is"
              % (stats["hits"], stats["files"], stats["renamed"], stats["binary"]))
        if stats["odd"]:
            print("  unusual casing replaced with lowercase in: " + ", ".join(stats["odd"][:10]))
        if stats["serialized"]:
            print("  WARNING serialized PHP strings may have wrong lengths in: " + ", ".join(stats["serialized"][:10]))

    if not args.dry_run and old.lower() not in new.lower():
        print("\nLeftover check:")
        left = False
        for _, dst in jobs:
            for root, dirs, files in os.walk(dst):
                dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
                for f in files + dirs:
                    if old.lower() in f.lower():
                        print("  name: " + os.path.join(root, f)); left = True
                for f in files:
                    p = os.path.join(root, f)
                    try:
                        with open(p, "rb") as fh:
                            data = fh.read()
                    except OSError:
                        continue
                    if is_text(data) and old.lower() in data.decode("utf-8").lower():
                        print("  content: " + p); left = True
        print("  none" if not left else "  (see above)")


if __name__ == "__main__":
    main()
