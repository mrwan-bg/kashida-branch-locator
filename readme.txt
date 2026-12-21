=== Kashida Branch Locator ===
Contributors: mrwanbg
Tags: store locator, store finder, branches, locations, maps
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 2.9.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage business branches and store locations in WordPress with searchable listings, interactive maps, six layouts, filters, and CSV/XLSX import.

== Description ==

Kashida Branch Locator is a WordPress store locator and branch management plugin for businesses that need to organize and display multiple locations. Manage company branches, offices, stores, and service centers, then publish searchable branch listings and interactive maps on any page using shortcodes.

Choose from six display layouts: Table, Cards, List, Accordion, Map, or Map + Table. Visitors can search branches, filter results by city or group, view contact details, and open directions. Import branch data from CSV or XLSX files with a preview before importing.

The plugin uses OpenStreetMap for interactive maps, requires no Google Maps API key, and is designed to remain lightweight without requiring a page builder or a separate settings framework.

= Features =

* Branch management from the WordPress dashboard.
* Optional groups with custom colors and a configurable default color for newly created groups.
* Live search, city and group filters, sortable columns, result counts, reset controls, pagination, and configurable infinite-scroll loading.
* Table, cards, list, accordion, map, and map-table layouts, with a unified and refined frontend design across all display modes.
* CSV and XLSX import with preview and optional update of existing branches.
* Responsive frontend output with language-aware RTL/LTR direction and English left-to-right alignment.
* Frontend typography and direction inherited from the active theme.
* Interactive maps using OpenStreetMap tiles without loading third-party JavaScript or CSS libraries. Filtered map markers stay synchronized with table results, and selecting a marker highlights its matching branch.
* Separate clickable links for multiple phone numbers, with the Call button using the primary phone number.
* Google Maps directions link for each branch.
* RTL support and compact, clearly separated mobile table cards with improved spacing, borders, typography, and responsive controls.
* Refined frontend visual styling with softer borders, clearer text contrast, consistent group text colors, and compact action controls.
* Improved search and filter toolbar alignment, consistent control heights, neutral search button styling, and compact result-count text.
* Improved Display Builder layout, preview presentation, and responsive settings organization.
* Updated admin interface styling, including navigation, settings controls, modals, and form layouts.
* Multi-select branches and groups, preserving selected items across admin pages; branches can be selected across all matching search/filter results.
* Nonce and capability checks for administrative AJAX actions.
* Coordinate and group validation.

= شرح الإضافة بالعربية =

إضافة مواقع الفروع من كشيدة (Kashida Branch Locator) تساعدك على إدارة فروع شركتك ومكاتبها ومتاجرها ومراكز خدماتها من لوحة تحكم ووردبريس، ثم عرضها للزوار بطريقة منظمة وسهلة الاستخدام.

يمكنك إضافة الفروع يدوياً أو استيراد بياناتها من ملفات CSV وXLSX، وتنظيمها ضمن مجموعات مع تخصيص لون لكل مجموعة. وتتيح الإضافة للزوار البحث عن الفروع وتصفيتها حسب المدينة أو المجموعة، والوصول إلى بيانات الاتصال والاتجاهات.

= طرق عرض الفروع =

* **الجدول (Table):** عرض بيانات الفروع في جدول منظم.
* **البطاقات (Cards):** عرض كل فرع داخل بطاقة مستقلة.
* **القائمة (List):** عرض الفروع في قائمة رأسية.
* **الأكورديون (Accordion):** تنظيم الفروع في أقسام قابلة للفتح والإغلاق.
* **الخريطة (Map):** عرض مواقع الفروع على خريطة تفاعلية.
* **الخريطة والجدول (Map + Table):** الجمع بين الخريطة وقائمة الفروع مع مزامنة التحديد بينهما.

= أبرز الإمكانات =

* إدارة الفروع ومجموعاتها من لوحة تحكم ووردبريس.
* البحث المباشر والتصفية حسب المدينة أو المجموعة.
* ترتيب النتائج وتقسيمها إلى صفحات، مع دعم التحميل اللانهائي عند تفعيله.
* استيراد بيانات الفروع من CSV وXLSX مع معاينة البيانات قبل الاستيراد.
* عرض أرقام الهاتف وروابط الاتصال والاتجاهات إلى الفرع.
* دعم اتجاهي الكتابة من اليمين إلى اليسار (RTL) ومن اليسار إلى اليمين (LTR).
* إعداد شكل العرض والحقول وأدوات البحث والتصفية من خلال Display Builder، ثم نسخ الرمز القصير وإضافته إلى أي صفحة.
* استخدام خرائط OpenStreetMap دون الحاجة إلى مفتاح API من Google Maps.

= طريقة الاستخدام باختصار =

1. ثبّت الإضافة وفعّلها من لوحة تحكم ووردبريس.
2. أضف مجموعات الفروع، ثم أضف الفروع أو استوردها من ملف CSV أو XLSX.
3. افتح أداة Display Builder واختر طريقة العرض والحقول وخيارات البحث والتصفية.
4. انسخ الرمز القصير الذي تنشئه الأداة، وأضفه إلى الصفحة التي تريد عرض الفروع فيها.

الإضافة لا تفرض نوع خط على الواجهة الأمامية، بل ترث الخط واتجاه النص من القالب النشط. كما أنها لا تتضمن أدوات تحليل أو إعلانات أو تتبع للزوار.

== Shortcodes ==

`[kashida_branch_locator]`

`[kashida_branch_locator layout="table"]`

`[kashida_branch_locator layout="cards"]`

`[kashida_branch_locator layout="accordion"]`

`[kashida_branch_locator layout="list"]`

`[kashida_branch_locator layout="map"]`

`[kashida_branch_locator layout="map-table" search="true" pagination="true"]`

`[kashida_branch_locator group="grp_xxxxxxxx"]`

`[kashida_branch_locator city="Tripoli"]`

`[kashida_branch_locator branch="br_xxxxxxxx"]`

`[kashida_branch_locator groups="grp_xxxxxxxx,grp_yyyyyyyy" layout="cards"]`

`[kashida_branch_locator branches="br_xxxxxxxx,br_yyyyyyyy" layout="map-table"]`

`[kashida_branch_locator layout="map" group="grp_xxxxxxxx" zoom="6" height="600"]`

`[kashida_branch_group_map group="grp_xxxxxxxx" zoom="6" height="600"]`

== Screenshots ==

1. Display Builder with layout options, branch results, interactive map, and shortcode generation.
2. Branch listings with live search, city and group filters, and sortable columns.
3. Synchronized branch table and interactive map.
4. Examples of the Table, Cards, List, Accordion, Map, and Map + Table layouts.

== Import ==

CSV and XLSX files are supported directly.

Required columns:

* Name
* City
* Address
* Phone
* Lat
* Lng
* Group

Latitude and longitude may be provided as separate `Lat` and `Lng` columns. The legacy `Location` value in `latitude,longitude` format is also supported.

Legacy `.xls` files require PhpSpreadsheet to be available on the server. CSV or XLSX is recommended.

The maximum upload size accepted by the plugin is 10 MB.

== JavaScript Source Code ==

Readable JavaScript and CSS source files are included in `assets/src/` for review and modification:

* `assets/src/js/frontend.js` is the readable source corresponding to `assets/js/frontend.js`.
* `assets/src/js/admin.js` is the readable source corresponding to `assets/js/admin.js`.
* `assets/src/js/import.js` is the readable source corresponding to `assets/js/import.js`.
* `assets/src/css/admin.css` is the readable source corresponding to `assets/css/admin.css`.
* `assets/src/css/frontend.css` is the readable source corresponding to `assets/css/frontend.css`.

The files in `assets/js/` and `assets/css/` are the production files loaded by the plugin. The files in `assets/src/` are included for transparency and developer review; WordPress does not load them separately. No build step is required to install or use the plugin. When changing JavaScript or CSS, keep the corresponding source and production files synchronized, and run syntax and functional tests before release.

== External Services ==

This plugin uses the following external services only when the related frontend functionality is used:

= OpenStreetMap =

Map tiles are loaded from OpenStreetMap's tile service to display the interactive map. A visitor's browser connects to the OpenStreetMap tile server and therefore the visitor's IP address and normal HTTP request information may be processed by that service.

Service: https://www.openstreetmap.org/
Tile service: https://tile.openstreetmap.org/
Copyright and tile usage information: https://www.openstreetmap.org/copyright
Privacy information: https://osmfoundation.org/wiki/Privacy_Policy

= Google Maps =

The plugin provides a user-initiated Directions link that opens Google Maps in a new browser tab. The plugin does not send branch data to Google automatically; the browser opens the Google Maps URL only after the visitor selects the link.

Service: https://www.google.com/maps/
Google privacy policy: https://policies.google.com/privacy
Google Maps terms: https://www.google.com/help/terms_maps/

== Privacy ==

Kashida Branch Locator does not include analytics, advertising, telemetry, licensing checks, or automatic tracking. It does not contact the developer's servers for plugin operation.

When maps are displayed, the visitor's browser requests map tiles from OpenStreetMap. When a visitor chooses Directions, the browser opens Google Maps. Site owners should review the privacy policies and terms of those services for their own sites.

== Installation ==

1. Upload the `kashida-branch-locator` folder to `/wp-content/plugins/`, or install the plugin ZIP from the WordPress Plugins screen.
2. Activate Kashida Branch Locator from the Plugins screen.
3. Open Kashida Branch Locator in the WordPress dashboard.
4. Add groups and branches, or import branches from CSV/XLSX.
5. Add one of the Kashida Branch Locator shortcodes to a page.

== Frequently Asked Questions ==

= Can I create a store locator or branch finder for my website? =

Yes. Add your business branches or store locations, then use the Display Builder to create a searchable listing or interactive map. You can choose from six layouts and embed the result on a page with a shortcode.

= Does the plugin require a map API key? =

No. The map uses OpenStreetMap tiles and does not require a Google Maps API key.

= Does the plugin force a font? =

No. The frontend inherits the active theme's typography and text direction.

= Can I use the plugin without a map? =

Yes. Use table, cards, list, or accordion layouts. The map assets and map functionality are only initialized for map layouts.

= Can I import branches from Excel? =

Yes. XLSX is supported directly. Legacy XLS files require PhpSpreadsheet on the server.

= Does the plugin track visitors? =

No. The plugin does not include analytics or tracking. OpenStreetMap and Google Maps are external services and are contacted only for the documented map functionality.

== Changelog ==

= 2.9.0 =
* New: visitors can switch between Table, Cards, List and Accordion views. Turn it on in Settings, in the Display Builder, or with view_switcher="true" (optionally views="table,cards"). The chosen view is remembered.
* New: small city, address and phone icons sit on a light tint in each group's color, with an optional Small icons color in Settings and an icon_color shortcode attribute.
* New: branches without map coordinates show a "No map location" label, and the Branches screen has a location filter to list them.
* Fix: the search and filter boxes now show one focus ring that follows their rounded shape.
* Fix: phone numbers separated by "/" now get separate call links instead of one merged number.
* Fix: the Branch name size now shows in the Display Builder preview.
* Code quality and accessibility improvements merged from the GitHub repository.

= 2.8.0 =
* Fix: branches or groups selected on one admin page are no longer lost when you move to another page. Create Display Code now uses the whole selection across all pages.
* New: Clear selection button next to the selected count.
* New: Text size and Branch name size settings (Settings > Display Container), plus font_size and title_size shortcode attributes and Display Builder fields. Leave them empty or 0 to follow the theme.

= 2.7.0 =
* Refined all six frontend layouts (Table, Cards, List, Accordion, Map, and Map + Table) with a calmer, clearer visual hierarchy while preserving the plugin identity and theme typography inheritance.
* Reduced excessive borders and visual separators, improved surface contrast, spacing, card boundaries, and frontend readability.
* Updated group color presentation to use colored text instead of large filled color badges or highlighted rectangles.
* Improved mobile table presentation with compact, individually separated branch cards and clearer branch names, group labels, and contact actions.
* Improved search and filter toolbars with consistent control heights, a neutral gray Search button, and smaller result-count text.
* Refined Display Builder width, layout, preview clarity, and settings organization.
* Improved settings and admin interface controls, including button color settings and responsive form presentation.
* Improved branch import handling and Display Builder preview consistency.
* Improved prepared database queries, output escaping, and Plugin Check compatibility.
* Tested successfully with WordPress 7.2 and PHP 8.6; passed WordPress Plugin Check.

= 2.5.33 =
* Added a button on the plugin Help page linking to the Kashida Branch Locator page on the Kashida website.
* Expanded the Settings page content and footer to use the available WordPress admin width.
* Refined the readme changelog ordering and removed hidden analysis configuration that failed Plugin Check.

= 2.5.32 =
* Added readable JavaScript source files and documented their locations in this readme.
* Moved the top-level admin menu to a lower-priority position.
* Refined the Import and Settings admin page layouts.

= 2.5.18 =
* Added automatic database schema upgrade checks for plugin updates.
* Improved CSV/XLSX header matching for case, spacing, underscores, and BOM variations.
* Hardened spreadsheet row handling to skip blank rows and safely handle differing row widths.
* Reset import diagnostics for each import run to prevent stale counts or messages.
* Documented intentional direct database access for custom-table operations.

= 2.5.17 =
* Fixed import reporting so failed database writes are no longer counted as successful.
* Added clear errors when plugin database tables are missing or an uploaded workbook contains no data rows.
* Fixed updates being treated as failures when the record exists but values are unchanged.

= 2.5.16 =
* Strengthened plugin-specific namespaces and WordPress identifiers to reduce naming collisions.
* Added migration support for existing branch and group tables and database version option.
* Replaced the legacy unprefixed `[branch_group_map]` shortcode with `[kashida_branch_group_map]` to reduce naming collisions. Update existing pages that use the legacy shortcode.
* Updated contributor metadata and prepared translation assets for WordPress.org translation management.
* Suppress justified Plugin Check warnings for custom-table direct database operations.
* Use WordPress-supported array arguments for prepared branch queries and document the custom-table exception.
* Clarify template-scope variable handling for the archive template.

= 2.5.14 =
* Fix direct file access protection for the single branch template.
* Use WordPress-compatible prepared SQL argument expansion in branch queries.
* Prefix template variables to satisfy global naming checks.

= 2.5.13 =
* Improved WordPress.org Plugin Check compatibility.
* Updated readme tested version format.
* Added direct-access protection to template files.
* Replaced PHP 8-only string helper usage with WordPress 5.8-compatible logic.
* Removed the discouraged manual translation loading call for WordPress.org-hosted translations.
* Improved admin input handling and Plugin Check compatibility for AJAX requests.
* Improved prepared SQL argument handling for branch queries.
* Added required translators comments for all localized strings containing placeholders.
* Improved translation-source compatibility with WordPress Plugin Check.

= 2.5.9 =
* Completed Arabic localization coverage for current admin UI strings, including branch/group headers and import instructions.
* Added missing translatable strings to the POT/PO catalogs and refreshed the Arabic MO catalog.

= 2.5.8 =
* Fixed search control visibility in Map + Table layout.

= 2.5.7 =
* Renamed the Arabic plugin/admin label to "مواقع الفروع كشيدة".
* Replaced the dashboard header logo with the Kashida mark.

= 2.5.6 =
* Added a clear visual gap between Call and Directions action buttons in table layouts.

= 2.5.5 =
* Fixed table action column width and prevented Call/Directions labels from wrapping vertically.
* Reduced table row spacing and improved compact responsive table cards on small screens.

= 2.5.4 =
* Compact table row spacing and safer action-column sizing in RTL/LTR.
* Fixed table content overflow and action buttons clipping.
* Tightened list layout spacing and alignment.

= 2.5.3 =
* Redesigned Map + Table presentation with the map above the table on desktop and mobile.
* Removed horizontal scrolling from Map + Table tables and improved responsive table cards on small screens.
* Refined the plugin admin screens with a unified modern visual system, clearer headers, toolbars, tables, forms, and responsive spacing.

= 2.5.2 =
* Improved Map + Table spacing and mobile stacking.
* Fixed mobile Map + Table table overflow and clipping.
* Improved List layout spacing and mobile responsiveness.
* Removed remaining decorative media spacing from Cards and List layouts.

= 2.5.1 =
* Refined Cards and List layouts by removing decorative image/media placeholder areas and tightening the content layout.

= 2.5.0 =
* Major UI refresh for admin Display Builder and frontend layouts.
* Redesigned Table, Cards, List, Accordion, Map, and Map + Table presentation.
* Map + Table now uses a connected split view with synchronized results and map.
* Improved frontend actions, responsive spacing, controls, and visual hierarchy.

= 2.4.0 =
* Final frontend polish: map/table synchronization, marker-to-row selection, row-to-marker selection, and mobile map touch guidance.
* Refined RTL/LTR behavior and responsive table/card/list presentation.
* Updated Help documentation for visitor controls, search, sorting, map interaction, layouts, mobile behavior, and performance guidance.
* Final pre-release static review and validation pass.

= 2.3.6 =
* Refined Cards and List presentation with neutral containers, improved spacing, and clearer visual hierarchy.
* Removed strong group-color edge accents from Cards and List; group colors remain available through badges.
* Added consistent internal spacing so labels, values, and actions no longer sit against container edges.

= 2.3.4 =
* Added a separate Display Builder option to show or hide the visitor sorting control while keeping sortable table headers available.

= 2.3.3 =
* Enabled desktop mouse map panning and protected mobile map interaction by requiring a two-finger gesture for map movement.
* Added a mobile touch hint and improved map drag feedback.

= 2.3.0 =
* Improved frontend search, filtering, sorting, result counts, reset controls, and pagination feedback.
* Synchronized filtered table results with map markers and marker-to-row selection.
* Improved mobile table presentation and accessibility labels.
* Added Arabic localization for new visitor controls.

= 2.2.4 =
* Restored sortable table headers and improved frontend search/sort controls for a cleaner, clearer visitor experience.

= 2.2.2 =
* Improved visitor sorting UI with clear sort indicators on sortable table headers.
* Added a visible hint explaining that City and Group headers can be clicked to sort.

= 2.2.1 =
* Added a unified Kashida Media Services footer to all plugin admin pages with the Kashida logo and creator links.

= 2.2.0 =
* Added live Display Builder preview.
* Improved import validation, row-level warnings, and downloadable error reports.
* Added privacy-policy guidance for stored branch data and documented external map services.
* Improved map accessibility and handling of branches without valid coordinates.
* Added troubleshooting documentation and refined admin UX.

= 2.0.8 =
* Updated the import template to contain column instructions only; no sample locations.

= 2.0.7 =
* Display group names with their configured group color in frontend badges.
* Added a downloadable XLSX sample import template to Help.

= 2.0.6 =
* Refined admin page branding, tables, selection toolbar, and responsive controls.
* Added official Kashida logo asset to the admin interface.

= 2.0.4 =
* Added bulk selection for branches and groups.
* Added bulk deletion for selected branches and groups.
* Added combined shortcodes using `groups="..."` and `branches="..."`.
* Improved admin table styling and selection controls.
* Expanded Arabic translations and rebuilt the Arabic MO file.
* Updated Help documentation for bulk selection and combined displays.

= 2.0.2 =
* Improved admin Help with a guided Display Builder workflow and cleaner documentation.
* Improved map popup layering so the active location card stays above all markers.
* Added copy buttons to Help shortcode examples.

= 2.0.1 =
* Rebuilt frontend display engine from scratch.
* All display layouts now use one reliable client-side rendering path.
* Map and Map + Table use embedded branch data and visible map markers.
* Display Builder generates the Kashida Branch Locator shortcode.
* Shortcode is `[kashida_branch_locator]`.

= 1.7.7 =
* Improved map markers and marker-to-table selection.
* Added reliable coordinate validation and single-location map centering.

= 1.7.6 =
* Fixed map + table rendering and marker visibility.
* Improved marker positioning and popup handling.
* Improved Display Builder shortcode generation for selected fields.

= 1.7.0 =
* Updated plugin headers and licensing information for WordPress.org distribution.
* Added a WordPress.org-compatible readme with external service and privacy documentation.
* Removed third-party CDN JavaScript and CSS dependencies.
* Replaced the Leaflet/MarkerCluster frontend dependency with a lightweight native map renderer using OpenStreetMap tiles.
* Expanded Arabic translations and updated the POT/PO/MO translation files.
* Localized import-interface messages.
* Removed the remote Kashida logo from the Help page and kept the branding local to the plugin.
* Improved WordPress theme integration and frontend isolation.
* Fixed an administrative branch-save error response.
* Retained nonce, capability, upload, coordinate, and group validation.

= 1.6.0 =
* Cleaner WordPress admin styling.
* Theme typography inheritance on the frontend.
* Improved RTL/LTR behavior and responsive controls.
* Improved Help page and shortcode documentation.
* Fixed admin group filtering.
* Added secure upload validation for CSV/XLSX imports.
* Fixed the import AJAX flow.
* Added coordinate and group validation.
* Limited public map responses to 1,000 branches.
* Safer native XLSX XML parsing.

== Credits ==

Kashida Branch Locator is designed and developed by Kashida Media Services.

https://kashida.ly/
