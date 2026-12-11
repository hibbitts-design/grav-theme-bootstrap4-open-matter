# v6.4.35
## 12/11/2026

1. [](#bugfix)
    * A button linking to a page of the site (such as /course/modules/week-1) now starts from the site's own folder, so it works when Grav is installed in a folder such as /my-site

# v6.4.34
## 11/27/2026

1. [](#bugfix)
    * H5P content shows at full width when a page first loads in Firefox, instead of small until the window is resized

# v6.4.33
## 11/15/2026

1. [](#improved)
    * README: a notice that it will soon be in maintenance mode, pointing to Grav Open Course Space, the free successor, and how existing courses move across

# v6.4.32
## 11/14/2026

1. [](#bugfix)
    * PDF shortcode: the PDF now shows in the browser's own PDF viewer, instead of Google's viewer, which sometimes started a "gview" download that failed with "File wasn't available on site"
    * Module 3 and Module 5 videos, which are no longer on YouTube, are now Nielsen Norman Group's Customer Journey Mapping 101 and AmberlightUX's Usability Testing

# v6.4.31
## 11/10/2026

1. [](#new)
    * Course list pages can show text below the course cards: a line with just `===` in the page's content puts the text after it below the cards, as on Open Publishing Space's Guides List

# v6.4.30
## 11/08/2026

1. [](#improved)
    * The module list's hover shade is lighter than the current page's, so the page being read stays clearly highlighted

# v6.4.29
## 11/06/2026

1. [](#bugfix)
    * Hero header images (such as a blog's) fill the header again with the 2025 and 2026 styles, instead of showing a small, enlarged corner

# v6.4.28
## 11/04/2026

1. [](#new)
    * Accordion sections: [details summary="…" class="accordion"] shows as rows like the Accordion page type, in light and dark

# v6.4.27
## 10/30/2026

1. [](#improved)
    * Course and module cards: a little less space under titles and at the bottom of each card

# v6.4.26
## 10/29/2026

1. [](#improved)
    * A page's Markdown version (Grav 2's .md address) keeps its callouts as > [!NOTE] and so on, so Docsify-This, GitHub and others show them as callouts
2. [](#bugfix)
    * A page's Markdown version (Grav 2) no longer comes out empty on pages without their own main content area, such as standard pages

# v6.4.25
## 10/28/2026

1. [](#improved)
    * Previous/Next Bar on Phones: page titles are a little smaller, so more of each shows, as in Grav Open Publishing Space guides

# v6.4.24
## 10/28/2026

1. [](#new)
    * Previous/Next Bar on Phones: a new theme option (off by default) for a Previous/Next bar fixed to the bottom of the screen on module pages, as in Grav Open Publishing Space guides

# v6.4.23
## 10/28/2026

1. [](#bugfix)
    * Side Box: its text now lines up with the module list instead of being set in

# v6.4.22
## 10/28/2026

1. [](#new)
    * Side Box: Markdown under the module list, from a page's, the Modules page's or the course's new Side Box setting (`side_box`), as in Grav Open Publishing Space guides

# v6.4.21
## 10/28/2026

1. [](#bugfix)
    * Link to Course List: the "All Courses" link now sits on the page itself, rather than on a strip of the site's background colour

# v6.4.20
## 10/28/2026

1. [](#new)
    * Arrow keys: on module pages, the left and right arrow keys go to the previous and next page, as in Grav Open Publishing Space guides – handy when presenting a module by screen sharing
    * Link to Course List: a new theme option (off by default) adds an "All Courses" link below the NavBar of each course's pages on MultiCourse sites
    * Keep My Place: a course's Modules page shows returning readers a "Continue where you left off" box, as in Grav Open Publishing Space guides. On by default; can be turned off in the theme options, or per course with `keep_my_place: false`
2. [](#bugfix)
    * NavBar: on phones, a long site or course name now wraps instead of running off the screen

# v6.4.19
## 10/28/2026

1. [](#new)
    * Learning Objectives: a course page's new Learning Objectives setting (`learning_objectives`, on its Module tab) is shown at the top of the page as a Learning Objectives box – on module pages, Modules pages and standard course pages – using the same setting as Quark 2 Open Publishing and Quark Open Publishing guides, so a guide page's objectives carry over to a course unchanged

# v6.4.18
## 10/26/2026

1. [](#new)
    * Hide sidebar: on wider screens, a "Hide sidebar" button at the top right of a module page's sidebar hides it (the module list and its search box), leaving a small button in the same place to show it again, so readers can focus on the page; the page is centred at a comfortable width, and a page inside a module shows its link back to the module. The choice is remembered in the reader's browser, and phones are unchanged. It can be turned off with the new Hide Sidebar Button theme option, as in Quark 2 Open Publishing and Quark Open Publishing

# v6.4.17
## 10/25/2026

1. [](#bugfix)
    * The NavBar menu button only shows when the menu has items, so a MultiCourse course list page (whose courses aren't in the menu) no longer shows a button that opens an empty menu

# v6.4.16
## 10/23/2026

1. [](#improved)
    * Dark mode: code blocks switch to the One Dark colours that match the Prism Highlight plugin's default One Light theme, instead of staying light
1. [](#bugfix)
    * Dark mode: tables in page content have a dark header background and dark borders, instead of light header text on a light background (all three Dark Mode stylesheets)

# v6.4.15
## 10/23/2026

1. [](#improved)
    * The link-only and title-only templates for iFrame, PDF and SpeakerDeck pages are the same as in Quark 2 Open Publishing and Quark Open Publishing, and each stays on one line for Page Inject
    * The [clearboth], [twitter], [hideifembedded], [showifembedded] and [h5p] shortcodes and the H5P page template are the same as in the Quark themes (code layout and comments only; an [h5p] activity is now wrapped in a span rather than a paragraph, and the H5P page no longer adds two line breaks after the activity)
1. [](#bugfix)
    * An iFrame page shown as a title with Page Inject (template=partials/iframetitleonly) now shows its title, instead of its address
    * The SpeakerDeck link-only template no longer adds a space before the link address and the title

# v6.4.14
## 10/20/2026

1. [](#new)
    * On phones, a page inside a module starts with a link back up to its module, above the page title, as in Grav Open Publishing Space
1. [](#improved)
    * README: the link back to the module on phones

# v6.4.13
## 10/20/2026

1. [](#improved)
    * Module list: on a page inside a module, only that page is bold, and its module looks like the others, as in Grav Open Publishing Space

# v6.4.12
## 10/20/2026

1. [](#improved)
    * Module list: only the module or page being read has the grey highlight; on a page inside a module, that module is shown in bold without one
    * On phones, the course search box and module list share one box, with the current module or page as a rounded row inside it and a thin line beside a module's pages, as in Grav Open Publishing Space
    * On phones, the "On this page" box is slimmer, with a "›" on the right in place of the triangle, as in Grav Open Publishing Space

# v6.4.11
## 10/19/2026

1. [](#new)
    * The / key jumps to the course search box, ready to type (as on GitHub and many documentation sites), except while typing in a box, as in Grav Helios Course Hub
1. [](#improved)
    * README: the / key for search

# v6.4.10
## 10/18/2026

1. [](#improved)
    * French and German translations are complete, for every text the theme shows readers (search, error pages, module pages, pagination, Previous/Next and more)
    * Text that was only in English in the templates – such as Previous/Next and "In this module" on module pages, "On this page", pagination and several labels screen readers hear – is now translatable
    * README: which languages are complete

# v6.4.9
## 10/18/2026

1. [](#new)
    * Tap or click an image in a page that's shown smaller than its full size to see it larger, filling the screen (handy for diagrams and screenshots on phones), as in Grav Open Publishing Space; Escape, the Close button or a tap closes it
1. [](#improved)
    * README: seeing an image larger

# v6.4.8
## 10/18/2026

1. [](#improved)
    * Demo content: the Welcome module has a "Start here" badge on its card, a captioned photo, and text shown only on the site or only when embedded ([hideifembedded] and [showifembedded]), as in Grav Open Course Hub

# v6.4.7
## 10/17/2026

1. [](#new)
    * Badge Label and Badge Color settings for modules and their pages: a short badge such as "New", "Draft" or "Due Friday" on the page's card, shown as on the course cards
    * Captions for images in plain Markdown: an italic line right after an image on its own line (such as `*Photo by …*`) shows as a caption – smaller, softer and just below the image – so photo credits and captions need no HTML, as in Quark Open Publishing
1. [](#improved)
    * Images in page text are no taller than a little over half the screen, so an image and the text around it fit on screen together, when reading or presenting a module (card and header images are unchanged)
    * [topics] index: letters a little larger and bold, letters without topics clearly faded and skipped by screen readers, and a clear outline on the letter with keyboard focus, as in Grav Helios Course Hub
    * README: image captions and badges on module cards
1. [](#bugfix)
    * A module group named with just a number (such as `group: 2026`) no longer stops the Modules page from loading
    * Green and Purple badges (Badge Color on course and module cards, or `[badge type="success"]` and `type="info"`) have enough contrast for their white text, and Purple is now purple instead of teal

# v6.4.6
## 10/15/2026

1. [](#new)
    * A "Skip to content" link, shown when it gets keyboard focus, takes keyboard users past the NavBar to the page content (not on embedded or chromeless pages)
1. [](#bugfix)
    * Demo content: the UX Techniques Guide's Job Stories page has its own title, not Interviews

# v6.4.5
## 10/15/2026

1. [](#bugfix)
    * RSS Feeds pages show each item's preview text and image again with Twig Feeds 5, which no longer provides item.description
    * RSS Feeds preview images keep their shape when narrowed to fit the page

# v6.4.4
## 10/14/2026

1. [](#bugfix)
    * Embedded module pages leave out their Previous and Next buttons, as in Helios Course Hub

# v6.4.3
## 10/13/2026

1. [](#bugfix)
    * On blog posts and weekly units, the site name in the NavBar links to the home page, not the blog

# v6.4.2
## 10/13/2026

1. [](#bugfix)
    * In chromeless mode (/chromeless:true), links to other sites and email links work
    * In chromeless mode, links with # or ? and links to files such as PDFs open the right address

# v6.4.1
## 10/13/2026

1. [](#improved)
    * Demo content: the old separate blog demo is removed, as the course demo now includes a course blog
1. [](#bugfix)
    * Yes/No switches in the theme and page settings show their labels in Admin on hosts with PHP's native YAML extension
    * Git Sync link fields in the theme and page settings show as normal text boxes in Admin 2

# v6.4.0
## 10/13/2026

1. [](#new)
    * Blog sidebar with Popular Tags, Archives and RSS, per blog, on blog pages only
    * Filtered blog lists say what they show, with a link back to all posts
    * Module pages list their sections under the current page in the module list (with the Page TOC plugin), or in an "On this page" box on phones
1. [](#improved)
    * More even spacing around course panels (the announcement and reminders box), in every Theme Style
    * The module list stays in view while reading a long module page, and its heading matches the other sidebar headings
    * Quieter blog tags, Archives and RSS buttons in 2026 Modern
    * Accessibility: page regions, one page title per page, and screen reader labels for blog links
    * README: modules, a blog, or weekly units, and a Blogs section
1. [](#bugfix)
    * Featured posts no longer top filtered blog lists
    * Tag links on a blog page open that blog's list
    * Panels above blog posts no longer add empty paragraphs

# v6.3.3
## 10/12/2026

1. [](#bugfix)
    * Course search leaves out pages inside any unpublished page, such as the unpublished Modules example, instead of only those in an unpublished course

# v6.3.2
## 10/12/2026

1. [](#improved)
    * Demo content: a separate Weekly Units page for the weekly units (now at weekly-units/week-01 and so on), a Home page with just the announcement and reminders, pages reordered, and the (unpublished) Modules example, matching the Open Course Hub skeleton
    * README: page address example updated for the Weekly Units page

# v6.3.1
## 10/12/2026

1. [](#new)
    * Group headings in the module list, as on the cards
1. [](#improved)
    * Module pages: the module list is now on the right, where the course sidebar is on other pages, with the course search box above it
    * The "On this page" list is removed, so module pages match the rest of the course and Open Publishing Space; the Page TOC plugin is no longer used
1. [](#bugfix)
    * Module pages show only the content when embedded in an LMS, as other pages do

# v6.3.0
## 10/11/2026

1. [](#new)
    * Modules, as in Grav Helios Course Hub: a Modules page with module cards, and module pages with a module list and Previous/Next buttons
    * "On this page" list on module pages, with the Page TOC plugin
    * Module Description Lines theme option for the module cards
    * Optional header image on module pages
1. [](#improved)
    * Sections pages: the section list matches the module list, and screen readers announce the current section
    * Demo content: weekly pages renamed from `module-NN` to `week-NN`

# v6.2.2
## 10/11/2026

1. [](#improved)
    * On phones, more space between the page content and the sidebar below it

# v6.2.1
## 10/10/2026

1. [](#improved)
    * Demo content: new Topics page and UX Techniques Guide example (unpublished, using the accordion page type), matching the Open Course Hub skeleton

# v6.2.0
## 10/10/2026

1. [](#new)
    * Header Image Height option "Standard on home pages, hidden elsewhere": the full image on the home page (and each course home page), and no image on other pages
1. [](#improved)
    * Theme options reorganized to match Quark Open Publishing: Open Matter Options now lists Chromeless Site, Menu, Creative Commons License and H5P Setup; Bootstrap4 Options groups Visual Style, Header Defaults and Sidebar Defaults
    * Shorter Header Image Height help, and clearer labels: "NavBar Position", "Display Dropdowns in Menu", "H5P Embed Source URL" and "Custom Git Repository Tree URL"
    * The header image code uses plain steps, with comments

# v6.1.8
## 10/10/2026

1. [](#improved)
    * Updated screenshots, showing the slate blue NavBar used by the Open Course Hub skeleton

# v6.1.7
## 10/09/2026

1. [](#improved)
    * No "Setup Git Sync" link is shown before Git Sync is connected to a repository, so visitors don't see an unfinished setup step; set it up in the Admin Panel (its own menu item in Grav 2, or Plugins → Git Sync in Grav 1.7)

# v6.1.6
## 10/08/2026

1. [](#improved)
    * Deprecated the [twitter] shortcode, as X has heavily restricted embedded timelines; it will be removed in a future release
    * Deprecated the experimental [wcstopnote] shortcode and Web Component Stop Note page type; they will be removed in a future release
    * Removed the Twitter feed from the demo sidebar

# v6.1.5
## 10/08/2026

1. [](#bugfix)
    * The NavBar highlights a Multi-Section page's menu item on its sections (Grav 1.7)

# v6.1.4
## 10/08/2026

1. [](#improved)
    * Tinted NavBar Look keeps the NavBar colour's own hue, with the same lightness for every colour (browsers from 2024 onwards)

# v6.1.3
## 10/08/2026

1. [](#improved)
    * 2026 Modern: Accordion page sections as a clean list matching the site's cards, with a chevron that points down when closed and up when open
    * Accordion page sections are announced correctly by screen readers when closed or open
1. [](#bugfix)
    * 2026 Modern: no gaps between the Accordion page's sections

# v6.1.2
## 10/07/2026

1. [](#improved)
    * Updated screenshots

# v6.1.1
## 10/07/2026

1. [](#bugfix)
    * 2026 Modern: no extra space above the first heading on pages with a hidden page title, such as the course list page
    * A course one folder deeper keeps the NavBar colour set on its parent folder
    * Remove stray characters from the NavBar's HTML

# v6.1.0
## 10/07/2026

1. [](#new)
    * 2026 Modern Theme Style: 2026 Refresh with bolder headings, Grav Helios-style callouts, card-style boxes, rounded images, underlined links and a clearer current page in the NavBar
    * NavBar Look option: Solid colour, or Tinted (subtle, standard or strong) with dark text, frosted when Sticky Top
1. [](#improved)
    * Existing mytheme installations require manual update of mytheme/blueprints.yaml to surface the new theme options

# v6.0.3
## 10/06/2026

1. [](#bugfix)
    * The Setup Git Sync and Site Theme Files links are no longer shown when the Git Sync plugin is turned off

# v6.0.2
## 10/04/2026

1. [](#new)
    * Show Search Box option for the course list page (off by default; the all-courses search box was shown automatically in 6.0.0 and 6.0.1)

# v6.0.1
## 10/04/2026

1. [](#new)
    * "Standard on home pages, slim elsewhere" option for Header Image Height
1. [](#improved)
    * Existing mytheme installations require manual update of mytheme/blueprints.yaml to surface the new theme option

# v6.0.0
## 10/03/2026

1. [](#new)
    * Course search with the SimpleSearch plugin, limited to the current course
    * Course content shortcodes, as in Helios Course Hub (`[objectives]`, `[references]` and more)
    * `[topics]` shortcode for an A–Z topics index
    * GitHub-style alerts (`> [!NOTE]` etc.) shown as Bootstrap alerts, with the GitHub Markdown Alerts plugin
    * Course card description, badge, group and image fields, as in Helios Course Hub
    * Courses can also be set up with a `course.md` file, as in Helios Course Hub
    * Print stylesheet
    * Header Image Height and Display Syndicate Links theme options
    * Friendlier Page Not Found page
1. [](#improved)
    * `?embedded=true` and `?edit_link=false` URL parameters, as in Helios Course Hub
    * `ratio` and `title` options for the iFrame, Google Slides, PDF and H5P shortcodes
    * Current page marked in the NavBar
    * Refreshed sidebar headings, weekly headings, badges and form fields
    * Existing mytheme installations require manual update of mytheme/blueprints.yaml to surface the new theme options
1. [](#bugfix)
    * Embedly Card and Link Preview Card pages no longer show their HTML as text on Grav 2
    * iFrame shortcode `aspectratio` option no longer ignored
    * H5P embeds keep resizing when Grav's cache is enabled
    * Cmd-click on internal links now opens a new tab
    * Readable Dark Mode button text
    * Fixed invalid markup in blog post titles and embedded "View all" links

# v5.2.3
## 10/02/2026

1. [](#new)
    * Optional Instructor(s) line on course cards, using the same field as Helios Course Hub
1. [](#improved)
    * Refreshed course cards: whole card clickable, edge-to-edge images, quieter titles
    * Point demo documentation links to the README on GitHub
1. [](#bugfix)
    * Course card images no longer announced as "Card image cap"

# v5.2.2
## 10/02/2026

1. [](#bugfix)
    * jQuery now loads on Grav 2.0.14 and later even when a site's configuration still points to the removed jQuery 2.1.4, falling back to Grav's bundled jQuery 3 (restores Bootstrap menus and theme scripts)

# v5.2.1
## 10/02/2026

1. [](#improved)
    * Rewrote README in streamlined style with light and dark mode screenshots, with demo links now pointing to the Open Course Hub demo
    * Removed unused README image (assets/readme_1.png)
1. [](#bugfix)
    * Dark Mode Auto (System) now loads its stylesheet before custom.css, so site customizations are kept as in Dark Mode On
    * Dark Mode Auto (System) now shows Embedly cards in their dark style
    * Embedly Card pages show their card again, instead of always reporting the link as no longer available
    * Embedly cards for pages on sites with bot protection (e.g. Medium) are no longer hidden as unavailable; only missing pages are
    * Replaced the Guerrilla UX Testing reading in the demo content, no longer available, with the Usability Geek article

# v5.2.0
## 10/01/2026

1. [](#improved)
    * Removed support for the legacy Presentation plugin (Presentation List page type, presentation blueprints and partials, and related options and CSS)
    * Removed unused Bootswatch stylesheet files (Bootswatch support was removed in v5.0.0)
    * Removed legacy NextGen Editor shortcode integration (NextGen Editor has been replaced by Editor Pro)

# v5.1.2
## 10/01/2026

1. [](#bugfix)
    * Git Sync edit links now use the configured remote branch instead of always `master`
    * Git Sync edit links now strip only a trailing `.git` from the repository URL (fixes repos such as `name.github.io`)
    * Fix H5P content title not displaying
    * Fix latest custom page type ignoring the parent page's content order setting
    * Only show featured posts that belong to the current blog (previously matched by slug, so same-named blogs in different courses shared featured posts)

# v5.1.1
## 08/02/2026

1. [](#bugfix)
    * Handle unreachable Embedly URLs with a clear "no longer available" link instead of a silent broken card
    * Explicitly zero out image margin sides in the link preview card, for defensive consistency across any theme this shortcode is bundled with

# v5.1.0
## 07/11/2026

1. [](#improved)
    * Fix Grav 2 raw HTML/tagfilter escaping in Embedly, H5P, and Twitter shortcodes by moving embed scripts to the Assets API

# v5.0.9
## 07/10/2026

1. [](#new)
    * Add self-hosted [linkpreviewcard] shortcode as a working replacement for legacy Embedly card

# v5.0.8
## 07/09/2026

1. [](#improved)
    * Add 1.7|2.0 compatibility flags

# v5.0.7
## 06/17/2026

1. [](#bugfix)
    * Replace any pre-registered badge shortcode handler with the theme's own to ensure compatibility

# v5.0.6
## 06/17/2026

1. [](#bugfix)
    * Guard against duplicate badge shortcode registration introduced in shortcode-core v6.0.0

# v5.0.5
## 06/10/2026

1. [](#bugfix)
    * Display navbar Logout link text with expected color
    * Fix accordion formating CSS h2 issue

# v5.0.4
## 05/11/2026

1. [](#improved)
    * Add Embedly card dark mode support with Off/On/Auto (System) setting for bootstrap4-open-matter and mytheme.

# v5.0.3
## 05/10/2026

1. [](#improved)
    * Add dark mode support for Embedly cards gated on theme dark_mode.enabled option.

# v5.0.2
## 04/22/2026

1. [](#improved)
    * Streamlined Theme Style options to 2026 Refresh and Classic.

# v5.0.1
## 04/21/2026

1. [](#improved)
    * Update card image to use aspect-ratio 16/9 for consistent display across screen sizes
    * Updated card layout to responsively transition from three to two to one column as screen width decreases.

# v5.0.0
## 04/21/2026

1. [](#new)
    * Added 2026 Refresh theme with accessibility and rendering refinements, plus Dark Mode option for all theme styles. 2025 theme and Classic theme still available via theme settings.
1. [](#improved)
    * Removed Bootswatch theme stylesheets. Sites using a custom Bootswatch theme should switch to a Theme Style option.
    * Existing mytheme installations require manual update of mytheme.yaml and mytheme/blueprints.yaml to surface new Theme Style and Dark Mode options.

# v4.0.2
## 09/01/2025

1. [](#improved)
    * Updated demo pages in theme '_demo' folder
    
# v4.0.1
## 08/31/2025

1. [](#improved)
    * Minor theme cleanup

# v4.0.0
## 08/30/2025

1. [](#new)
    * Refreshed theme (theme-2025.css), including optional dark mode. Original theme still available (theme-classic.css).
    * Updated demo pages in theme '_demo' folder

# v3.8.4
## 08/25/2025

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.8.3
## 12/06/2024

1. [](#improved)
    * Changed theme author information to HibbittsDesign.org
    * Set version 4.0.1 of TwigFeeds plugin as dependency

# v3.8.2
## 11/22/2022

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.8.1
## 04/26/2022

1. [](#improved)
    * Updated example Canvas LMS link colour to the most recent release of Canvas

# v3.8.0
## 04/26/2022

1. [](#improved)
    * Additional support of the alias 'standalone' for 'chromeless'

# v3.7.9
## 09/25/2021

1. [](#improved)
    * Relocated support for NextGen Editor custom media embeds to 'site.js' file to properly support script asset loading

# v3.7.8
## 08/06/2021

1. [](#bugfix)
    * Added check for <a> (anchor tag) without href attribute

# v3.7.7
## 06/16/2021

1. [](#new)
    * Adjusted custom list bullet presentation

# v3.7.6
## 04/29/2021

1. [](#new)
    * Added initial support for NextGen Editor custom media embeds

# v3.7.5
## 03/23/2021

1. [](#improved)
    * Better handling of breadcrumbs for MultiCourse Hub pages

# v3.7.4
## 03/20/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.7.3
## 03/19/2021

1. [](#improved)
    * Removed display of Anchors Plugin link icons on Topics pages

# v3.7.2
## 03/10/2021

1. [](#bugfix)
    * Fixed incorrect appearance of hover and focus on dropdown menu items

# v3.7.1
## 03/08/2021

1. [](#bugfix)
    * Included loading of v4.6 bootstrap.min.js by default
1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.7.0
## 03/02/2021

1. [](#improved)
    * Updated example CSS customizations for Canvas LMS

# v3.6.9
## 03/01/2021

1. [](#bugfix)
    * Fixed incorrect appearance of hover and focus on some elements

# v3.6.8
## 03/01/2021

1. [](#improved)
    * Removed Breadcrumbs plugin as dependency

# v3.6.7
## 03/01/2021

1. [](#improved)
    * Removed Feed plugin as dependency

# v3.6.6
## 02/28/2021

1. [](#bugfix)
    * Removed unneeded dependencies of Archives, TaxonomyList and SimpleSearch plugins

# v3.6.5
## 02/28/2021

1. [](#improved)
    * Updated Bootstrap to v4.6
    * Updated Bootswatch to v4.6

# v3.6.4
## 02/28/2021

1. [](#improved)
    * Reduced plugin dependencies, thanks to the new Grav Skeleton build process

# v3.6.3
## 02/18/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.6.2
## 02/18/2021

1. [](#improved)
    * Changed default sort order for Course Subsites List

# v3.6.1
## 02/18/2021

1. [](#improved)
    * Changed default for Course Subsites List to 2 cards per row

# v3.6.0
## 02/17/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.5.9
## 02/17/2021

1. [](#bugfix)
    * Fixed several display format issues with iFrame template and blueprint
    * Fixed incorrect variable name in iFrame template

# v3.5.8
## 02/16/2021

1. [](#improved)
    * Updated Default Editor PDF and H5P shortcode syntax to be compatible with NextGen shortcode previews

# v3.5.7
## 02/15/2021

1. [](#improved)
    * Updated GoogleSlides shortcode formatting to use Bootstrap responsive embed class

# v3.5.6
## 02/03/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.5.5
## 02/02/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.5.4
## 01/31/2021

1. [](#improved)
    * Set Course Subsite page blueprint default folder ('home')

# v3.5.3
## 01/30/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder (numeric prefixes used for home page modular content ordering, thanks to @ricardo118)

# v3.5.2
## 01/29/2021

1. [](#bugfix)
    * Removed unneeded <br> tags in Partial templates
1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.5.1
## 01/28/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.5.0
## 01/26/2021

1. [](#improved)
    * Updated theme blueprints for Grav 1.7

# v3.4.9
## 01/25/2021

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.4.8
## 01/15/2021

1. [](#new)
    * GoogleSlides shortcode updated to handle double `_` characters in URL (thanks @GeorgesPapas)

# v3.4.7
## 01/05/2021

1. [](#new)
    * Initial NextGen Editor support for H5P shortcode

# v3.4.6
## 12/21/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.4.5
## 12/20/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.4.4
## 12/20/2020

1. [](#new)
    * Initial NextGen Editor support for PDF shortcode
1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.4.3
## 12/19/2020

1. [](#new)
    * Initial NextGen Editor support for GoogleSlides, Button and Badge shortcodes

# v3.4.2
## 11/29/2020

1. [](#improved)
    * Updated theme screenshots

# v3.4.1
## 11/28/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.4.0
## 11/09/2020

1. [](#bugfix)
    * Corrected CSS styling for active page button on RSSFeeds page

# v3.3.9
## 09/06/2020

1. [](#improved)
    * Added support for External Links Plugin target with badge shortcode target

# v3.3.8
## 09/04/2020

1. [](#bugfix)
    * Corrected CSS styling for button, badge, and navbar-branding elements

# v3.3.7
## 09/04/2020

1. [](#improved)
    * Updated Link page blueprint to include badge label, type and url

# v3.3.6
## 09/03/2020

1. [](#improved)
    * Added support for badge types and urls in link page types

# v3.3.5
## 09/03/2020

1. [](#improved)
    * Added `target` attribute to badge shortcode

# v3.3.4
## 08/16/2020

1. [](#bugfix)
    * Fixed issue with modular item display on Blog pages

# v3.3.3
## 07/24/2020

1. [](#improved)
    * Adjusted visual appearance of badges for link page types

# v3.3.2
## 07/24/2020

1. [](#improved)
    * Added support of link `url` to badges
    * Adjusted visual appearance of badges

# v3.3.1
## 07/22/2020

1. [](#bugfix)
    * Updated templates for latest RC build (v.15)

# v3.3.0
## 07/22/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.2.9
## 07/19/2020

1. [](#bugfix)
    * Fixed Presentation blueprint error (thanks @SteveDaulton)
    * Fixed Section and Subsection blueprint error

# v3.2.8
## 07/12/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.2.7
## 07/10/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.2.6
## 07/08/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.2.5
## 07/03/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.2.4
## 07/03/2020

1. [](#new)
    * Added GoogleSlides Shortcode ([googleslides="url"]) to display embedded Google Slides

# v3.2.3
## 06/09/2020

1. [](#improved)
    * Updated Divs for use with the ShowIfEmbedded and HideIfEmbedded Shortcodes

# v3.2.2
## 06/08/2020

1. [](#bugfix)
    * Fixed improperly closed Div within ShowIfEmbedded and HideIfEmbedded Shortcodes

# v3.2.1
## 06/06/2020

1. [](#new)
    * Added ShowIfEmbedded and HideIfEmbedded Shortcodes to only show content when embedded (i.e. chromeless) or not

# v3.2.0
## 06/04/2020

1. [](#new)
    * Added CSS classes to only show content when chromeless or not chromeless (e.g. '[div class="chromeless-show"]' and [div class="chromeless-hide"]) (thanks @ricardo118)
    * Added CSS class to force column content to keep together (e.g. '[div class="keeptogether"]'), for use with the Columns Shortcode

# v3.1.9
## 05/26/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.1.8
## 05/23/2020

1. [](#improved)
    * Updated inherited theme file paths for multisite compatibility

# v3.1.7
## 04/30/2020

1. [](#bugfix)
    * Restored list item indent within Important Reminders area for correct display of associated badges

# v3.1.6
## 04/28/2020

1. [](#new)
    * Added `badge` shortcode for display of badges

# v3.1.5
## 04/26/2020

1. [](#new)
    * Added `linktextonly` template for text only display of link items
    * Added checking for URL value when displaying `link` page types
1. [](#improved)
    * Added support for optional display of title links for `embedlycard` page types

# v3.1.4
## 03/09/2020

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v3.1.3
## 03/09/2020

1. [](#improved)
    * Added subsite group titles to subsitelist template
    * Updated demo pages in theme '_demo' folder

# v3.1.2
## 03/08/2020

1. [](#bugfix)
    * Revised Bootstrap CSS loading logic to handle non-existent theme config

# v3.1.1
## 02/22/2020

1. [](#bugfix)
    * Updated Pagination Twig to handle wider range of URLs correctly (thanks @oleg-sh)

# v3.1.0
## 02/19/2020

1. [](#improved)
    * Removed deprecated course and courselist templates and blueprints (now subsite and subsitelist, i.e. `subsite.md` and `subsitelist.md`).

# v3.0.9
## 02/14/2020

1. [](#new)
    * Updated demo pages in theme '_demo' folder
1. [](#bugfix)
    * Fixed MultiCourse home page link for blog post pages

# v3.0.8
## 02/13/2020

1. [](#new)
    * Updated demo pages in theme '_demo' folder

# v3.0.7
## 02/06/2020

1. [](#new)
  * Support for Menu property in Sections pages (thanks to @awrog for the suggestion and initial Twig)

# v3.0.6
## 01/31/2020

1. [](#new)
  * Support for Navbar background color for each subsite
1. [](#improved)
  * Improved Presentation page blueprint
  * Updated demo pages in theme '_demo' folder

# v3.0.5
## 01/28/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder

# v3.0.4
## 01/27/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder

# v3.0.3
## 01/27/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder

# v3.0.2
## 01/26/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder

# v3.0.1
## 01/26/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder
  * Updated customized template for embedded Presentations with most recent Presentation Plugin release

# v3.0.0
## 01/24/2020

1. [](#improved)
  * Improved placement of CC License and Git Sync Links within pages
  * Updated demo pages in theme '_demo' folder

# v2.9.9
## 01/24/2020

1. [](#improved)
  * Added ordering and direction options for subsite list pages
  * Added support for CC License display for subsite list pages
  * Updated demo pages in theme '_demo' folder

# v2.9.8
## 01/23/2020

1. [](#improved)
  * Added support of `subsite` and `subsitelist` templates for broader use of multisite (e.g. multicourse) sites
  * Updated demo pages in theme '_demo' folder

# v2.9.7
## 01/21/2020

1. [](#improved)
  * Blog post date format is now determined from system config setting
  * Vertical centering of footer content improved when minimal page content is present
  * Updated demo pages in theme '_demo' folder
1. [](#bugfix)
  * Restored display of taxonomy tags on blog post pages (Sections pages now use the `filter` taxonomy item, which is also needed to be in Taxonomy `site.yaml` config)

# v2.9.6
## 01/07/2020

1. [](#improved)
  * Updated demo pages in theme '_demo' folder
  * Reduced plugin dependencies (removed automatic installation of Anchors, Archives, Breadcrumbs, Feed and TaxonomyList)

# v2.9.5
## 01/07/2020

1. [](#bugfix)
  * Single course home page link now fully works with root install of Grav

# v2.9.4
## 01/06/2020

1. [](#improved)
  * Changed default demo content from Blog to Basic Course Hub site

# v2.9.3
## 01/02/2020

1. [](#improved)
  * Updated CSS for left/right image alignment (thanks to @OleVik)

# v2.9.2
## 12/19/2019

1. [](#improved)
  * Improved handling of Favicons for MultiCourse Hubs.

# v2.9.1
## 12/19/2019

1. [](#new)
  * Experimental support for a custom Favicon per course (thanks to @drbfraser for the initial suggestion)
1. [](#improved)
  * Added 'wc' prefix to example Web Component shortcode, template, and blueprint
  * Updated demo pages in theme '_demo' folder

# v2.9.0
## 12/18/2019

1. [](#new)
  * Support for custom links (e.g. PDFs) with embedded Presentations

# v2.8.9
## 12/17/2019

1. [](#new)
  * Added Anchors Plugin as dependency, for use with the Topics index page

# v2.8.8
## 12/09/2019

1. [](#new)
  * Added CSS style for Topics index page
1. [](#improved)
  * Updated demo pages in theme '_demo' folder

# v2.8.7
## 12/08/2019

1. [](#improved)
  * Changed reference of "Menubar" to "Menu" in theme setting

# v2.8.6
## 12/08/2019

1. [](#improved)
    * Reorganized theme options for Git Sync Link and Custom Menu Items (thanks to @MakaryGo for the initial suggestion)
    * Renamed template/blueprint of PageAccordion to Accordion, PageRSSFeeds to RSSFeeds,  MenubarItem to Menuitem, CustomContentList to CustomPageTypes, and LatestContentItem to LatestCustomPageType
    * Removed deprecated swipedeck template partials
    * Updated demo pages in theme '_demo' folder

# v2.8.5
## 11/29/2019

1. [](#improved)
    * Streamlined blueprints options and text labels, and removed subsequently unneeded blueprints
    * Removed unused custompagetypes blueprint and template (deprecated with customcontentlist)

# v2.8.4
## 11/27/2019

1. [](#improved)
    * Removed deprecated swipedeck template, blueprint and shortcode

# v2.8.3
## 11/22/2019

1. [](#improved)
    * Updated experimental Markdown file Shortcode ([markdownfile url=""]) to support displaying Grav Markdown pages (frontmatter is removed)

# v2.8.2
## 11/21/2019

1. [](#new)
    * Added links blueprint

# v2.8.1
## 11/18/2019

1. [](#bugfix)
    * Updated Alert modular template to only use checkmarks for unordered lists

# v2.8.0
## 11/08/2019

1. [](#new)
    * Added experimental Markdown file Shortcode ([markdownfile url=""]) to embed external Markdown files (thanks to @OleVik for help along the way)

# v2.7.9
## 10/21/2019

1. [](#new)
    * Included experimental Web Components ShortCode 'StopNote' ([wcstopnote title="" message=""]), which is made possible by the Web Components Plugin by @btopro.
    * Included experimental Web Components template and blueprint 'StopNote', which is made possible by the Web Components Plugin by @btopro.

# v2.7.8
## 10/17/2019

1. [](#improved)
    * Updated PageRSSFeeds template for TwigFeeds 4.0 Beta
    * Updated demo pages in theme '_demo' folder
1. [](#bugfix)
    * MultiCourse home page link now works with root install of Grav

# v2.7.8-beta.2
## 10/16/2019

1. [](#bugfix)
    * MultiCourse home page link now works with root install of Grav

# v2.7.8-beta.1
## 10/06/2019

1. [](#improved)
    * Updated PageRSSFeeds template for TwigFeeds 4.0 Beta
    * Updated demo pages in theme '_demo' folder

# v2.7.7
## 09/30/2019

1. [](#improved)
    * Made Course List card column width options more understandable
1. [](#bugfix)
    * Fixed display of Sidebar on Course List pages

# v2.7.6
## 09/18/2019

1. [](#improved)
    * Added enhanced support for header image paths in modular items

# v2.7.5
## 09/16/2019

1. [](#improved)
    * Updated JS to be the same as Quark Open Publishing JS

# v2.7.4
## 09/13/2019

1. [](#improved)
    * Set image within Course List cards to be clickable

# v2.7.3
## 09/12/2019

1. [](#improved)
    * Revised options for Course List card column widths (3,4,5,8 and 12)
1. [](#bugfix)    
    * Support CTRL + click to open links in new tab as expected

# v2.7.2
## 09/03/2019

1. [](#new)
    * Added links templates to provide an auto-generated index of all links within a folder
    * Added new linkbutton template (to display link as a button)
1. [](#improved)
    * Added option for Course List card column widths (3-6)

# v2.7.1
## 08/26/2019

1. [](#improved)
    * MultiCourse course or coursegroup items are automatically excluded from Navbar

# v2.7.0
## 08/25/2019

1. [](#improved)
    * Better handling of MultiCourse course items on Navbar
    * Removed deprecated theme 'multi_course_hub.enabled' option
    * Removed deprecated theme 'course_name_term_separator' option
    * Use system config of home page instead of fixed name of 'home'
1. [](#bugfix)
    * Fixed 'dropdown.enabled' setting for active theme (and not just parent bootstrap4 theme)

# v2.6.9
## 08/12/2019

1. [](#improved)
    * Restored support for dropdown (i.e. child page) menu items with current page highlight
1. [](#bugfix)
    * Removed ShortCode Core Plugin 4.1.2 as a dependency (not needed after Shortcode Core 4.14 update)

# v2.6.8
## 08/11/2019

1. [](#bugfix)
    * Set ShortCode Core Plugin 4.1.2 as a dependency (changed blueprint syntax)

# v2.6.7
## 08/11/2019

1. [](#bugfix)
    * Set ShortCode Core Plugin 4.1.2 as a dependency to avoid issues with 4.1.3 updated

# v2.6.6
## 08/10/2019

1. [](#improved)
    * Added support to hide Git Sync Link for each embedded Presentation
    * Updated Presentation blueprint Git Sync options

# v2.6.5
## 08/09/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.6.4
## 08/08/2019

1. [](#improved)
    * Fine tuning of automatic Git Sync Link for embedded Presentations
    * Improved support for custom Git Sync Link text for pages and presentations

# v2.6.3
## 08/08/2019

1. [](#bugfix)
    * Fixed automatic Git Sync Link for Presentations in a Presentation List page
1. [](#improved)
    * Updated custom sidebars to support multiple courses and presentation lists
    * Updated demo pages in theme '_demo' folder

# v2.6.2
## 08/07/2019

1. [](#improved)
    * Updated custom sidebars to support multiple courses and presentation lists
    * Updated demo pages in theme '_demo' folder

# v2.6.1
## 08/05/2019

1. [](#new)
    * Added example Presentation Hub site pages in theme '_demo' folder
1. [](#improved)
    * Adjusted display of Git Sync Link display with embedded Presentations

# v2.6.0
## 08/01/2019

1. [](#bugfix)
    * Restored missing square brackets on example Schedule pages

# v2.5.9
## 07/31/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.5.8
## 07/28/2019

1. [](#new)
    * Added Link template and blueprint

# v2.5.7
## 07/24/2019

1. [](#bugfix)
    * Support option to hide Git Sync Link for embedded Presentations

# v2.5.6
## 07/24/2019

1. [](#improved)
    * Improved Git Sync Link appearance for embedded Presentations

# v2.5.5
## 07/05/2019

1. [](#bugfix)
    * Updated Taxonomy List template to support only including child page taxonomy items

# v2.5.4
## 07/02/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.5.3
## 06/29/2019

1. [](#bugfix)
    * Sidebar Taxonomy List only includes child page taxonomy items

# v2.5.2
## 06/21/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.5.1
## 06/15/2019

1. [](#improved)
    * Updated theme blueprints YAML for Grav 1.6.10 Admin Panel YAML Linter
    * Updated demo pages in theme '_demo' folder

# v2.5.0
## 06/13/2019

1. [](#improved)
    * Support for direct link to Presentation Markdown file when Presentation images are stored in a child folder
    * Added custom Git Sync Link Text specific to embedded Presentations

# v2.4.9
## 06/12/2019

1. [](#improved)
    * Removed Markdown Font Awesome Plugin dependency
    * Updated demo pages in theme '_demo' folder

# v2.4.8
## 06/12/2019

1. [](#new)
    * Course page `published:false` frontmatter option automatically sets all subsequent course child pages to be unavailable (thanks @ricardo118)

# v2.4.7
## 06/10/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.4.6
## 06/08/2019

1. [](#improved)
    * Fixed template for display of latest content item

# v2.4.5
## 06/08/2019

1. [](#new)
    * MultiCourse Hubs that support grouped (i.e. by term) courses
1. [](#improved)
    * Sections pages are now supported within a parent folder
    * Improved path to theme Admin Editor Buttons
    * Updated demo pages in theme '_demo' folder

# v2.4.4
## 06/05/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.4.3
## 06/05/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.4.2
## 06/04/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.4.1
## 06/04/2019

1. [](#bugfix)
    * Restored missing open bracket for Git Sync Link with Presentations

# v2.4.0
## 06/03/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.3.9
## 06/03/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.3.8
## 06/03/2019

1. [](#new)
    * Added option to hide Presentation title
1. [](#improved)
    * Restored default for new Presentations to not automatically display Git Sync link when embedded
    * Updated demo pages in theme '_demo' folder

# v2.3.7
## 06/01/2019

1. [](#improved)
    * Changed default for new Presentations to not automatically display Git Sync link when embedded
    * Updated demo pages in theme '_demo' folder

# v2.3.6
## 05/31/2019

1. [](#improved)
    * Improved display of iFrame template items with associated text labels

# v2.3.5
## 05/31/2019

1. [](#improved)
    * Made iFrame Shortcode more compatible with Markdown Extra

# v2.3.4
## 05/31/2019

1. [](#bugfix)
    * Corrected path to theme Shortcodes
1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.3.3
## 05/18/2019

1. [](#improved)
    * Additional support for Alt tag on blog post header images (no longer requires image credit link)

# v2.3.2
## 05/16/2019

1. [](#bugfix)
    * Display of custom git sync text fixed to work with "View Git Repository" functionality

# v2.3.1
## 05/16/2019

1. [](#improved)
    * Updated page blueprints with custom Git Sync URLs

# v2.3.0
## 05/15/2019

1. [](#bugfix)
    * Fixed the handling of custom Git Sync URLs on pages

# v2.2.9
## 05/15/2019

1. [](#new)
    * Added additional Presentation templates to only display title or title + link of Presentation
    * Added automatic Git Sync Link support for embedded Presentations
1. [](#improved)
    * Links of embedded background images in Presentations are automatically opened in a new Browser window
    * Updated demo pages in theme '_demo' folder

# v2.2.8
## 05/14/2019

1. [](#improved)
    * Improved presentation of a single iFrame template link

# v2.2.7
## 05/10/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.2.6
## 05/09/2019

1. [](#improved)
    * Additional support of the alias 'embedded' for 'chromeless'
    * Updated demo pages in theme '_demo' folder

# v2.2.5
## 05/08/2019

1. [](#improved)
    * Renamed Custom Content List template and blueprint to Custom Page Types
    * Updated demo pages in theme '_demo' folder

# v2.2.4
## 05/07/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.2.3
## 05/05/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.2.2
## 05/04/2019

1. [](#improved)
    * Added default page collection frontmatter for new Sections and Presentations pages
    * Added sort options and order for Sections pages

# v2.2.1
## 05/04/2019

1. [](#improved)
    * Improved support for custom Git Sync Link text on individual pages

# v2.2.0
## 05/04/2019

1. [](#bugfix)
    * Fixed an incorrect references to site config setting (which should have been theme config)

# v2.1.9
## 05/03/2019

1. [](#new)
    * Improved layout of Presentation list pages

# v2.1.8
## 05/03/2019

1. [](#new)
    * Initial support for Presentation list pages
1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.1.7
## 05/02/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.1.6
## 05/01/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.1.5
## 04/27/2019

1. [](#improved)
    * Adjust display of course list items for better display on smaller screens

# v2.1.4
## 04/26/2019

1. [](#improved)
    * Further improvements to the display of course list page with larger number of courses

# v2.1.3
## 04/26/2019

1. [](#improved)
    * Improvements to the display of course list page with larger number of courses

# v2.1.2
## 04/25/2019

1. [](#improved)
    * Updated demo pages in theme '_demo' folder

# v2.1.1
## 04/24/2019

1. [](#improved)
    * Add support for taxonomy tags on Section child pages

# v2.1.0
## 04/24/2019

1. [](#improved)
    * Further improved taxonomy support for section-type pages

# v2.0.9
## 04/23/2019

1. [](#new)
    * Initial taxonomy support for section-type pages

# v2.0.8
## 04/23/2019

1. [](#improved)
    * Improved handling of Section Page Next/Prev buttons for previous Section with children pages

# v2.0.7
## 04/18/2019

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v2.0.6
## 04/17/2019

1. [](#improved)
    * Added paragraph wrapper to embedly, h5p, iframe, pdf, speakerdeck and swipedeck templates
    * Updated example pages in theme '_demo' folder

# v2.0.5
## 04/17/2019

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v2.0.4
## 04/16/2019

1. [](#improved)
    * Removed unneeded Atom and RSS feed Twig templates (thanks @rhuk for the new Page Inject Plugin release)

# v2.0.3
## 04/15/2019

1. [](#improved)
    * Added option to show/hide custom content item links
    * Updated example pages in theme '_demo' folder

# v2.0.2
## 04/14/2019

1. [](#improved)
    * Improved compatibility of custom content list pages with previous theme releases
    * Updated example pages in theme '_demo' folder

# v2.0.1
## 04/14/2019

1. [](#improved)
    * Added support for optional direct link on iFrame page and content titles
    * Updated example pages in theme '_demo' folder

# v2.0.0
## 04/12/2019

1. [](#new)
    * Set Grav dependency to 1.6+
    * Added Presentation Plugin as dependency
    * Added insert Presentation Shortcode button into Editor toolbar
    * Added example pages in theme '_demo' folder to include use of the Presentation Plugin
    * Implement assets rendering using **Deferred Block** Twig extension
1. [](#improved)
    * Added 'hideheaderimage' as a URL parameter to hide the header image for blog posts
    * Added option to include link for iFrame content title
    * Support for dynamic height footer content (thanks @OleVik)
    * Removed unneeded 'fullwidthpage' and 'sidebarpage' templates and blueprints
    * Added paragraph wrapper to Bootstrap button, H5P, and Swipe Shortcodes

# v1.9.7
## 03/22/2019

1. [](#new)
    * Set Dependency of Grav 1.5.10+ which has support for new **Deferred Block** Twig extension
    * Implement assets rendering using **Deferred Block** Twig extension

# v1.9.6
## 03/21/2019

1. [](#bugfix)
    * Fixed course list page layout with dynamic height footer

# v1.9.5
## 03/21/2019

1. [](#improved)
    * Support for dynamic height footer content (thanks @OleVik)

# v1.9.4
## 03/20/2019

1. [](#bugfix)
    * Removed 'Presentation' folder in theme '_demo' folder intended for 2.0 release

# v1.9.3
## 02/24/2019

1. [](#improved)
    * Added 'Gill Sans MT' to default font family for Presentation pages

# v1.9.2
## 02/24/2019

1. [](#improved)
    * Added defaults for sample content, textscale and fonts with blueprint for Presentation Plugin

# v1.9.1
## 02/15/2019

1. [](#improved)
    * Added more robust support for MultiCourse feature using the Presentation Plugin
    * Added support for default aspect ratio when using the Presentation Plugin

# v1.9.0
## 02/13/2019

1. [](#improved)
    * For improved support of the Presentation Plugin, Markdown links with "=_target" are now handled better

# v1.8.9
## 02/09/2019

1. [](#improved)
    * Better support for flat lists of Section-type pages

# v1.8.8
## 02/08/2019

1. [](#bugfix)
    * Fixed RSS and Atom feeds for pages with embedded iFrame or Topics
1. [](#improved)
    * Additional templates for RSS and Atom feeds no longer contains duplicated Twig code (embed is used instead)

# v1.8.7
## 02/08/2019

1. [](#improved)
    * iFrame link and title only templates now support both complete URLs and local Grav site page paths

# v1.8.6
## 02/07/2019

1. [](#improved)
    * iFrame template and blueprint now supports both complete URLs and local Grav site page paths

# v1.8.5
## 02/06/2019

1. [](#new)
    * Added support for H5P content to be hosted on H5P.com (in addition to H5P.org and your own local server)

# v1.8.4
## 02/05/2019

1. [](#new)
    * Added options to show or hide Section Page Sidebar and change Section Navbar alignment (left or right)

# v1.8.3
## 02/04/2019

1. [](#new)
    * Added option to show or hide Section Page Next/Prev buttons

# v1.8.2
## 02/03/2019

1. [](#new)
    * Added support for 'visible' option setting in Section-type pages. For existing Section-type pages, ensure that any current 'visible: false' values are removed for those pages to be included.

# v1.8.1
## 01/29/2019

1. [](#improved)
    * Improved handling of embedded item summary pages

# v1.8.0
## 01/28/2019

1. [](#improved)
    * Added 'onlysummary' alias for the URL parameter 'summaryonly'

# v1.7.9
## 01/28/2019

1. [](#improved)
    * When displaying pages in 'chromeless' mode, a Creative Commons License is no longer displayed (it is assumed that this would be included in the parent system i.e. LMS)
1. [](#bugfix)
    * Fixed display of additional text for a Creative Commons License

# v1.7.8
## 01/27/2019

1. [](#improved)
    * Adjusted display of optional link items for embedded iFrames

# v1.7.7
## 01/27/2019

1. [](#improved)
    * Added optional link items for each iFrame displayed
1. [](#bugfix)
    * Fixed check for site-wide 'chromeless' option for custom content lists

# v1.7.6
## 01/25/2019

1. [](#bugfix)
    * Removed default custom menubar entry

# v1.7.5
## 01/21/2019

1. [](#bugfix)
    * Fixed check for theme 'chromeless' option and display of Next/Prev Post buttons

# v1.7.4
## 01/14/2019

1. [](#new)
    * Added iFrame template, blueprint, and shortcode (with responsive support for 4by3 and 16by9 aspect ratios)
1. [](#improved)
    * Added option for custom Git Sync link text in page headers
1. [](#bugfix)
    * Fixed display of Git Sync link on custom content list and page rss feeds pages

# v1.7.3
## 01/08/2019

1. [](#bugfix)
    * Custom menu items without icons are now presented correctly

# v1.7.2
## 01/07/2019

1. [](#bugfix)
    * Removed experimental support for multiple blog compatibility for Featured Posts and Popular Tags

# v1.7.1
## 01/05/2019

1. [](#improved)
    * Added optional course list title for courses
    * Updated example pages in theme '_demo' folder

# v1.7.0
## 01/04/2019

1. [](#improved)
    * Updated example pages in theme '_demo' folder
1. [](#bugfix)
    * Fixed malformed link for MultiCourse home page

# v1.6.9
## 01/03/2019

1. [](#improved)
    * Course list cards can now display course page content
    * Added check for page header 'published' for modular home page items

# v1.6.8
## 12/28/2018

1. [](#improved)
    * Removed unneeded theme option for MultiCourse feature (automatic detection is now fully supported)

# v1.6.7
## 12/27/2018

1. [](#new)
    * Added the ability to hide courses from a course list page and set custom course home page
1. [](#improved)
    * Revised MultiCourse feature to be more robust and automatic detection is now supported (manual theme option will be soon removed once further testing is complete)
    * Removed theme option to hide homepage in menubar (set the 'visible' option to 'false' on homepage for same functionality)
    * Updated example pages in theme '_demo' folder

# v1.6.6
## 12/22/2018

1. [](#new)
    * Added menubar item template and blueprint for easier editing of course-specific menubar items (replaced 'menu_classes' with more specific 'menu_target' option)

# v1.6.5
## 12/22/2018

1. [](#improved)
    * Updated 'menu_class' page header option to 'menu_classes' to better match existing option names

# v1.6.4
## 12/21/2018

1. [](#improved)
    * Added 'menu_icon' and 'menu_class' to support menu icon and class for redirect-type pages

# v1.6.3
## 12/21/2018

1. [](#improved)
    * Updated CSS style of MultiCourse list cards

# v1.6.2
## 12/19/2018

1. [](#improved)
    * Added two column display of courses (using Bootstrap 4 Cards) on course list page

# v1.6.1
## 12/19/2018

1. [](#new)
    * Added courselist/course templates and blueprints to provide an auto-generated index of all courses within a MultiCourse Hub
1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.6.0
## 12/16/2018

1. [](#improved)
    * Experimental support of multiple blog compatibility for Featured Posts and Popular Tags. Note: use `- '@self'` for the filter in the Archives Plugin for use of multiple blogs. (Thanks to @pamtbaau for pointing me in the right direction)

# v1.5.9
## 12/12/2018

1. [](#improved)
    * Section-type pages now have the Folder Numeric Prefix option enabled by default (so Section pages can be manually sorted)

# v1.5.8
## 12/12/2018

1. [](#improved)
    * Updated H5P and SpeakerDeck templates
1. [](#bugfix)
    * Removed deprecated Twitter feed template and blueprint

# v1.5.7
## 12/11/2018

1. [](#bugfix)
    * Fixed incorrect H5P references
    * Updated example pages in theme '_demo' folder

# v1.5.6
## 12/11/2018

1. [](#improved)
    * Added option to hide or show content titles for custom content type templates and blueprints
    * Updated example pages in theme '_demo' folder

# v1.5.5
## 12/09/2018

1. [](#bugfix)
    * Fixed display of expected site name for top-level site pages

# v1.5.4
## 12/08/2018

1. [](#improved)
    * Added help and descriptive text to 'MultiCourse' setting in theme blueprint

# v1.5.3
## 12/06/2018

1. [](#improved)
    * Revised theme blueprints and templates to use the term 'MultiCourse'
    * Updated example pages in theme '_demo' folder

# v1.5.2
## 12/05/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.5.1
## 12/03/2018

1. [](#improved)
    * Improved experimental support for multiple courses within one hub
    * Improved compatibility when using the Page Inject Plugin for several page templates

# v1.5.0
## 11/19/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.9
## 11/18/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.8
## 11/18/2018

1. [](#improved)
    * Improved course title handling within one course hub
    * Updated example pages in theme '_demo' folder

# v1.4.7
## 11/17/2018

1. [](#improved)
    * Title of each course hub is now set by the title of the top-level course hub page (i.e. `default.md`) instead of an additional `site_title` frontmatter variable in the homepage of the course (i.e. `home.md`)
    * Improved course navigation handling within one course hub
    * Updated example pages in theme '_demo' folder

# v1.4.6
## 11/16/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.5
## 11/16/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.4
## 11/16/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.3
## 11/15/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.4.2
## 11/15/2018

1. [](#new)
    * Added support for global image header, sidebar, and footer
1. [](#improved)
    * Adjusted space between custom menu item icons and text labels
    * Updated example pages in theme '_demo' folder

# v1.4.1
## 11/15/2018

1. [](#improved)
    * Revised page titles to better indicate current course
1. [](#bugfix)
    * Fixed ChangeLog format

# v1.4.0
## 11/15/2018

1. [](#new)
    * Added experimental support for multiple courses within one hub (i.e. MultiCourse Hub) with each course having it's own image header, site menu, sidebar and footer (enabled with theme option `multi_course_hub` to `true`)
    * Added new 'multicourse-hub' example site in theme '_demo' folder

# v1.3.0
## 11/07/2018

1. [](#improved)
    * Twig 2.0 compatibility

# v1.2.5
## 10/30/2018

1. [](#improved)
    * Added check for page visibility in Custom Content List page collections (to support creating archive folders within page folders)
    * Updated item blueprints to set default page visibility to true
    * Updated example pages in theme '_demo' folder

# v1.2.4
## 10/22/2018

1. [](#improved)
    * Updated included CSS examples for use with Canvas LMS

# v1.2.3
## 10/21/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.2.2
## 10/19/2018

1. [](#improved)
    * Improved accessibility when displaying blog items in 'chromeless' mode and hiding page title

# v1.2.1
## 10/17/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder
1. [](#bugfix)
    * Fixed blueprint site theme files Git Sync link option

# v1.2.0
## 10/17/2018

1. [](#improved)
    * Updated display of site theme files Git Sync link

# v1.1.9
## 10/16/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.1.8
## 10/16/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.1.7
## 10/15/2018

1. [](#bugfix)
    * Corrected Header level for RSS Page item titles

# v1.1.6
## 10/15/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.1.5
## 10/14/2018

1. [](#bugfix)
    * Corrected filename for Grava11y (Accessibility for Grav) Plugin

# v1.1.4
## 10/14/2018

1. [](#new)
    * Added Grava11y (Accessibility for Grav) Plugin as dependency
1. [](#improved)
    * Adjusted Font Awesome icon spacing
    * Updated example pages in theme '_demo' folder

# v1.1.3
## 10/14/2018

1. [](#improved)
    * Various accessibility improvements related to headings, contrast, and link text (update may require changing header levels used in pages, i.e. h5 to h2 etc.)
    * Updated example pages in theme '_demo' folder

# v1.1.2
## 10/13/2018

1. [](#improved)
    * Added support for pagination controls when a text string filter for display of RSS items is used

# v1.1.1
## 10/12/2018

1. [](#bugfix)
    * Corrected check to hide or show RSS feed pagination controls

# v1.1.0
## 10/12/2018

1. [](#new)
    * Added support for optional text string filter for display of RSS items
1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.0.9
## 10/09/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder
1. [](#bugfix)
    * Restored check for option to hide Git Sync link in menu

# v1.0.8
## 10/08/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.0.7
## 10/07/2018

1. [](#improved)
    * Removed dashes from all template and blueprint names
    * Updated example pages in theme '_demo' folder

# v1.0.6
## 10/07/2018

1. [](#new)
    * Added blueprints for section-type pages
1. [](#improved)
    * Revised visual styling of active page indicator in sections nav
    * Adjusted page title alignment for section-type pages
    * Updated demo pages in theme '_demo' folder

# v1.0.5
## 10/06/2018

1. [](#new)
    * Added blueprints for section-type pages
1. [](#improved)
    * Revised visual styling of active page indicator in sections nav

# v1.0.4
## 10/06/2018

1. [](#bugfix)
    * Fixed current page check in section nav

# v1.0.3
## 10/05/2018

1. [](#improved)
    * Restored the display of a Creative Commons License and Git Sync links on section-type pages

# v1.0.2
## 10/05/2018

1. [](#new)
    * Added page frontmatter option (`sections_nav_align`) to display sections nav on left or right side of page
    * Updated example pages in theme '_demo' folder

# v1.0.1
## 10/04/2018

1. [](#new)
    * Added new 'section' and 'subsection' page templates
1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v1.0.0
## 09/23/2018

1. [](#new)
    * Added the experimental alias 'embedded' for 'chromeless' as a URL parameter (i.e. https://demo.hibbittsdesign.org/grav-open-matter-course-hub/embedded:true is the same as https://demo.hibbittsdesign.org/grav-open-matter-course-hub/chromeless:true)
1. [](#improved)
    * Revised UI text for the site-wide 'chromeless' setting to better relate to the new\ experimental 'embedded' alias
    * Improved checks for the site-wide 'chromeless' setting
    * Updated example pages in theme '_demo' folder

# v0.9.99
## 09/14/2018

1. [](#improved)
    * Adjusted page margins for smaller screens (and when embedding pages into other systems)

# v0.9.98
## 09/08/2018

1. [](#improved)
    * Updated various Git Sync-related blueprint text labels

# v0.9.97
## 09/08/2018

1. [](#improved)
    * Revised name of page frontmatter option to hide page summaries to 'hide_post_summary'
    * Updated example pages in theme '_demo' folder

# v0.9.96
## 09/07/2018

1. [](#improved)
    * Added support for display of either blog item summary or content when hiding "View all of..." links

# v0.9.95
## 09/07/2018

1. [](#improved)
    * Revised page Blueprints to improve wording of various options
    * Updated example pages in theme '_demo' folder
    * Restored option to display "View all of..." links as Buttons

# v0.9.94
## 09/06/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v0.9.93
## 09/06/2018

1. [](#improved)
    * Decreased file size of open course hub example images in theme '_demo' folder

# v0.9.92
## 09/05/2018

1. [](#new)
    * Added new open course hub examples in theme '_demo' folder
1. [](#improved)
    * Added 'topic' as default child type to newly created 'category' pages
    * Added 'embedlycard' as default child type to newly created 'customcontentlist' pages
    * Revised several page blueprint section names

# v0.9.91
## 09/04/2018

1. [](#new)
    * Added experimental Bootstrap button Shortcode ([button url="" label="" target="" type="" size="" classes=""])
1. [](#improved)
    * Updated example pages in theme '_demo' folder
    * Added placeholder 'category' and 'topic' page templates

# v0.9.90
## 09/02/2018

1. [](#bugfix)
    * Renamed blueprint for revised custom content list template name

# v0.9.89
## 09/01/2018

1. [](#improved)
    * Revised custom content type-related template names
    * Updated example pages in theme '_demo' folder

# v0.9.88
## 09/01/2018

1. [](#improved)
    * Updated 'latest' page template to work with more page types

# v0.9.87
## 08/31/2018

1. [](#improved)
    * Added additional templates to handle possible Atom/RSS feed issues

# v0.9.86
## 08/31/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder
    * Added templates to handle possible Atom/RSS feed issues
    * Display Atom/RSS feed buttons only on Blog pages
    * Added new page template to show only latest custom content item

# v0.9.85
## 08/29/2018

1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v0.9.84
## 08/29/2018

1. [](#new)
    * Added Twitter Shortcode ([twitter url="" text="" theme="" height=""]), where theme can be 'light' or 'dark'
    * Added PDF Shortcode ([pdf url="")
    * Added new page template and blueprint ('Page') with optional display of sidebar (replaces previous 'fullwidthpage' and 'sidebarpage' templates and blueprints)
    * Added new H5P page templates
1. [](#improved)
    * Added default favicon folder and file
    * Added insert PDF Shortcode button into Editor toolbar
    * Updated H5P template and blueprint files
    * Updated Twitter feed template and blueprint files
    * Updated example pages in theme '_demo' folder

# v0.9.83
## 08/27/2018

1. [](#bugfix)
    * Removed unavailable Bootswatch theme style options

# v0.9.82
## 08/27/2018

1. [](#new)
    * Added experimental support for Bootswatch theme styles (thanks to Ralf Geschke for the Tikva theme example)

# v0.9.81
## 08/23/2018

1. [](#bugfix)
    * Restored missing Error and Problems Plugin dependencies

# v0.9.80
## 08/23/2018

1. [](#new)
    * Updated example pages in theme '_demo' folder

# v0.9.79
## 08/22/2018

1. [](#improved)
    * Moved option for Sidebar Markdown area location to Sidebar page frontmatter

# v0.9.78
## 08/22/2018

1. [](#new)
    * Added location option for Sidebar Markdown area

# v0.9.77
## 08/18/2018

1. [](#improved)
    * Updated theme screenshots

# v0.9.76
## 08/09/2018

1. [](#new)
    * Added multi-language support
1. [](#improved)
    * Updated example pages in theme '_demo' folder

# v0.9.75
## 08/06/2018

1. [](#improved)
    * Updated theme screenshots

# v0.9.74
## 08/05/2018

1. [](#improved)
    * Updated default NavBar (Bootstrap4 Menubar) colour

# v0.9.73
## 08/03/2018

1. [](#bugfix)
    * Restored theme filenames from 'bootstrap4openmatter' to 'bootstrap4-open-matter'

# v0.9.72
## 08/03/2018

1. [](#improved)
    * Updated theme screenshots and blueprint
1. [](#bugfix)
    * Experimental change of theme filenames from 'bootstrap4-open-matter' to 'bootstrap4openmatter' to support PHP class inheritance properly

# v0.9.71
## 07/31/2018

1. [](#improved)
    * Updated Alert modular template
    * Updated example pages in theme '_demo' folder

# v0.9.7
## 07/30/2018

1. [](#new)
    * ChangeLog started...
