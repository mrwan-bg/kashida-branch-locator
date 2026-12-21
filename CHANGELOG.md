# Changelog

## 2.9.0

- **New:** Visitor view switcher (Table, Cards, List, Accordion), remembered per page. `view_switcher` / `views` shortcode attributes, a Settings option and a Display Builder option.
- **New:** Tinted small icons in the group color, optional `icon_color` setting and shortcode attribute.
- **New:** "No map location" label and location filter on the Branches screen.
- **Fix:** Single focus ring on search and filter boxes.
- **Fix:** Phone numbers separated by "/" get separate call links.
- **Fix:** Branch name size shows in the Display Builder preview.
- **Maintenance:** Code quality and accessibility fixes merged from GitHub.

## 2.8.0

- **Fix:** Selections made on several admin pages are kept and used in full by Create Display Code.
- **New:** Clear selection button.
- **New:** Text size and branch name size settings, `font_size` / `title_size` shortcode attributes and Display Builder fields.

## 2.7.0

- **Admin interface:** Refined the main navigation, page headers, tables, forms, dialogs, action controls, and responsive spacing across Branches, Groups, Import, Settings, and Help.
- **Branch and group management:** Improved selection workflows, bulk actions, data handling, and CSV/XLSX branch-import reliability.
- **Display Builder:** Expanded the builder container and improved its responsive layout, control distribution, layout selection, live previews, and generated-shortcode area.
- **Frontend layouts:** Refined Table, Cards, List, Accordion, Map, and Map + Table for clearer hierarchy, calmer borders, improved contrast, and more consistent spacing.
- **Group styling:** Group colors are now applied to group-name text rather than large colored badge backgrounds, consistently across display layouts.
- **Mobile presentation:** Improved compact branch cards, card separation, group/branch boundary handling, and small-screen table presentation.
- **Search and filters:** Standardized search-field, select, Search, and Reset control heights; changed Search to a neutral gray style; and reduced the size and visual prominence of result-count text.
- **Theme integration:** Preserved active-theme typography and direction support while refining focus states, action controls, and responsive behavior.
- **Security and compatibility:** Addressed Plugin Check findings involving escaped output and prepared SQL handling.
- **Testing:** Successfully tested in WordPress Playground with WordPress 7.2 and PHP 8.6. Minimum requirements remain WordPress 5.8 and PHP 8.0.

## 2.6.2

- Single branch view is now a card with icons and Call / Directions / Website buttons.
- Theme adaptation of accent color, button text color and radius (theme.json, theme mods, editor palette). Filter: kashida_bl_theme_colors.

## 2.6.1

- Redesigned all six layouts (table, cards, list, accordion, map, map + table) with SVG icons, search toolbar, and details popup.
- Map: group-coloured pins with a store icon, group legend with show/hide, locate-me button, larger theme-relative popup buttons.
- Map and Map + Table layouts show the map on top and the full branch table below.
- All frontend typography now follows the active theme font family and size (em-based).

## 2.5.35

- Extended active-theme font-family inheritance to all frontend descendants, including map popup content and action links.
- Removed reduced fixed font sizes from group badges and frontend action buttons so they follow the theme typography scale.
- Improved map popup action button sizing while preserving the existing colors and behavior.

## 2.5.34

- Fixed group updates so unchanged values are treated as successful saves while database failures are reported accurately.
- Improved synchronization between the WordPress color picker and the HEX field when editing groups.
- Reworked Display Builder previews so visible fields and options are reflected in the selected layout.
- Improved Display Builder sizing, responsive behavior, and overflow handling.
- Updated frontend controls to inherit typography from the active theme.


## 2.5.33

- Added a button on the plugin Help page linking to the Kashida Branch Locator page on the Kashida website.
- Kept the release metadata aligned at version 2.5.33.
- Expanded the Settings page form and footer to use the available WordPress admin content width.
- Removed a hidden SonarCloud configuration file that triggered the Plugin Check hidden-files error.

## 2.5.32

- Added readable JavaScript source files for frontend, admin, and import scripts, with documentation in `readme.txt`.
- Moved the top-level admin menu to a lower-priority position.
- Refined the Import and Settings admin page layouts.

## Previous changes

- Added a Branch Display Mode setting with Pagination and Infinite Scroll options.
- Added cross-page selection persistence for branches and groups in the admin interface.
- Added an option to select all branches matching the current search and filters, across all admin pages.
- Added a configurable default color for new groups and a synchronized HEX color input.
- Fixed frontend phone links so multiple numbers are separate links and the Call button uses the primary number.
- Improved language-aware frontend direction and English text alignment while preserving Arabic RTL behavior.
- Updated plugin and readme descriptions to reflect current branch management, import, filtering, display, and map features.

