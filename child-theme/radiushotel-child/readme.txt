=== RadiusHotel Child ===

A child theme for RadiusHotel. Use it for your own changes, so updating RadiusHotel never
overwrites them.

== Installation ==

1. Install and activate the RadiusHotel theme first (Appearance > Themes).
2. Upload radiushotel-child.zip in Appearance > Themes > Add New > Upload Theme.
3. Activate "RadiusHotel Child".

WordPress keeps Customizer settings per theme. Activate the child theme before you
import a demo or set up the Customizer; if you switch later, set the Customizer up
again (menus and widgets carry over).

== Customising ==

* CSS: add it to style.css. It loads after RadiusHotel's styles and the Customizer colours.
* PHP: add it to functions.php. RadiusHotel's hooks and filters are listed in the theme
  documentation (docs/index.html in the RadiusHotel package).
* Templates: copy a file from the radiushotel folder into radiushotel-child with the same path,
  e.g. template-parts/blog/content.php, then edit the copy.
* Images, CSS and JS files: a file in the child theme at the same path as one in
  radiushotel/assets/ is used instead of the parent's.
