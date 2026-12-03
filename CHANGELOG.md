# Changelog

= 1.0.1 ( UNRELEASE ) =
Removed: Newspaper features: obituary, birth and podcast pages, news ticker, Listen button.
Removed: Projects and Services templates, settings, sidebars and related posts.
Removed: Extra header, top bar, menu drawer, footer and single post styles; style 1 stays.
Removed: Newspaper demo content and newspaper theme documentation.
Tweaked: Author box no longer shows journalist credentials and topics.
New: "radiushotel_after_header" hook below the site header, used for header ads.
Tweaked: Smaller gap between the header and the featured image on single posts.
Fixed: A page's own top and bottom spacing was ignored on pages without a banner.
Fixed: The page Breadcrumb option was ignored; the banner always followed the Customizer.
Fixed: Banner height from the page settings only worked with a background image.
Fixed: Menu alignment chosen for a page had no effect.
Fixed: Pages set to a sidebar layout stayed full width when the Page Sidebar was empty.
New: RadiusHotel Child theme, packaged as its own zip by npm run zip.
New: Theme documentation in the docs folder.
Tweaked: Theme screenshot now shows the Broadsheet homepage.
Fixed: Activating a child theme caused a fatal error (plugin installer path).
Fixed: Images, CSS and JS placed in a child theme did not replace the parent's.
Tweaked: Stories with a scrollytelling block show at full width (needs RadiusHotel Core).
Fixed: Category and tag pages had no title when the page banner was turned off.
Tweaked: Archive titles no longer start with "Category:" or "Tag:".
Fixed: Author box under stories showed the signed-in visitor instead of the story's author.
Fixed: Author box job title and social links were never shown.
New: Author box shows the writer's credentials and topics (needs RadiusHotel Core).
Tweaked: Author box under stories is now on by default.
New: Obituary and birth announcement pages, archives and town listings (needs RadiusHotel Core).
Fixed: Author archive pages showed a fatal error.
Fixed: Search and author pages showed no posts; they now use the blog style.
Fixed: Customizer control labels were not translatable with the theme language files.
Tweaked: Theme header now lists GPL license, requirements and accurate tags.
Tweaked: RadiusHotel Framework and Demo Importer replaced by One Click Demo Import in recommended plugins.
Fixed: Recommended plugins notice showed a file name instead of "and".
Fixed: Customizer multi-select lists had a stray clear button and unreadable highlighted items.
Tweaked: Redesigned Grid 1-3 and List 1-3 blog styles; lists always show one post per row.
Fixed: Raw Addons Pro styles no longer break the theme blog grid and list layouts.
New: Blog setting to show the first sticky post full width or in the grid.
Fixed: Blog "Grid Column" and "Blog Style" settings were ignored; posts showed in one column.
New: Raw Addons header and footer templates replace the theme header and footer.
Tweaked: Removed leftover debug code from the theme.
Fixed: Security - theme files opened directly no longer reveal server paths.
Fixed: Customizer font list now loads from the theme files instead of a slow HTTP request.
Fixed: Security - fallback menu output escaped; removed unsafe variable extraction.
Fixed: Security - Customizer font weights and gallery images are no longer inserted as raw HTML.
Fixed: Security - Customizer selects, numbers and colors now save only valid values.
Fixed: Customizer text button choices showed no options.
Fixed: Security - demo URL parameters (style, column, layout, banner) now accept only valid values.
Fixed: Menu mega-menu, image and query settings no longer lost when menus save outside the Menus screen.
Fixed: Security - menu item settings now verified on save; menu links and labels escaped.
Fixed: Security - SVG upload limited to administrators; SVG files containing scripts are rejected.
Fixed: Security - escaped top bar, nav drawer, banner title, social meta tags and Customizer fields.
Fixed: Security - theme options could be changed by URL; now only demo style/layout choices allowed.
Fixed: Security - visitors could reset Customizer settings by URL; reset now needs admin and confirmation.
Tweaked: Customizer controls redesigned with a modern, Elementor-style panel look.
Tweaked: Layout and style choices now show their name and a selected check mark.
Fixed: Customizer list items no longer gain extra spaces or steal focus on load.
Fixed: Block editor now uses the customizer fonts, colors and content width like the front-end.
Fixed: Editor block spacing, quotes, buttons, columns and images now match the post page.
Fixed: Image captions no longer overflow the screen on mobile.
Fixed: Linked images no longer overflow on mobile; spacing now matches unlinked images.
Fixed: Gallery shows two columns on mobile; captions no longer show scrollbars.
Fixed: Quote "Plain" style no longer shows a border; "Large" style keeps the theme border.
Fixed: Classic editor blockquotes now use the theme quote style.
Fixed: Ordered list numbers 10 and above no longer stick out of the content.
Fixed: Group block no longer limited to 840px width on the front-end.
Fixed: Single post title keeps the customizer heading color and weight when plugins override it.
Tweaked: Video and audio play buttons use the theme accent colour on hover.
New: Podcast show pages with the show header and a playable episode list.
New: Dark mode: Customizer default (light, dark or device setting) and a dark colour palette.
New: Light/dark switcher in the header; readers keep their choice across pages.
Fixed: Post meta had no space after "by" and mixed colours for author, date and category.
Fixed: Post and archive content now lines up with Elementor headers and footers.
New: "Listen to Article" switch under Blog Single settings (needs RadiusHotel Core).
Fixed: Switching light/dark mode left article text in the old colour for a second.
