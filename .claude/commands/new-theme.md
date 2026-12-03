---
description: Clone this theme and its -core plugin into a new theme + plugin with every name/prefix renamed
argument-hint: "-<newname>  e.g. -radiushotel  (add --dry-run to preview)"
allowed-tools: Bash(python3 .claude/commands/new-theme.py:*), Bash(php -l:*), Bash(find:*), Bash(grep:*), Bash(ls:*)
---

Create a new theme and companion plugin from the current ones. Arguments: **$ARGUMENTS**

Rules:
- The current theme and its `<theme>-core` plugin are **read-only**. Do not edit, stage, commit or
  branch in either repo. Everything goes into the new folders.
- Do not hand-edit the rename. The script does it in one go.

## 1. Run the clone script

```bash
python3 .claude/commands/new-theme.py $ARGUMENTS
```

The script:
- takes the name with or without a leading dash (`-radiushotel` → `radiushotel`). It must be letters/digits only,
  because it becomes the PHP namespace. If the user wants inner capitals for class names (e.g. `radiushotel`),
  pass it that way: UPPER/lower variants are derived from it.
- copies `<theme>` → `../<new>` and `<theme>-core` → `../<new>-core`, skipping `.git`, `node_modules`,
  `build/`, `.DS_Store` and `*.zip`.
- replaces `RADIUSHOTEL` → `RADIUSHOTEL`, `RadiusHotel` → `RadiusHotel`, `radiushotel` → `radiushotel` (any other casing → lowercase)
  in every text file and in file/folder names (`radiushotel-core.php` → `radiushotel-core.php`,
  `languages/radiushotel.pot`, `child-theme/radiushotel-child`, …). Binary files are copied unchanged.
- fixes `vendor/composer` (PSR-4 prefix lengths and a fresh autoloader hash, so the old and new plugin can be
  active together without a "class already declared" fatal).
- refuses to overwrite an existing destination, and ends with a leftover check.

If the script exits with an error (bad name, destination exists, plugin not found), report it and stop.

## 2. Verify

1. Lint the PHP in both new folders and report any errors:
   `find ../<new> ../<new>-core -name '*.php' -not -path '*/node_modules/*' -print0 | xargs -0 -n1 php -l | grep -v '^No syntax errors'`
2. Spot-check: `style.css` header (Theme Name, Text Domain), the plugin header in `<new>-core.php`,
   `composer.json` PSR-4 namespace, `functions.php` (`<New>\Init::instance()`, `<new>_theme_init`).
3. Confirm the source repos are untouched: `git -C <theme> status --short` and
   `git -C ../<theme>-core status --short` must show nothing new apart from what was already there.

## 3. Report

Tell the user the two new paths, the replacement counts, any warnings from the script, and the next steps:
- `cd ../<new> && bun install && npm run dev && npm run production` (node_modules is not copied; rebuild so
  the CSS comes from the renamed Sass),
- the new folders have no git history; run `git init` there if wanted,
- update `screenshot.png`, theme/plugin descriptions, author URIs and demo URLs by hand if needed,
- for WordPress, place/symlink `<new>` in `wp-content/themes` and `<new>-core` in `wp-content/plugins`.
