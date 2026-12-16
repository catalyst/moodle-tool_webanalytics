# Changelog

## [2024101808] - 2026-12-16

### Changed

- Track admin users by default when adding a new tracker.
- Make the Matomo URL fields wider and show an example of the expected format.
- Collapse the Matomo URL overrides section unless it has been customised.
- Confirm deleting a tracker in a pop-up on the manage page, showing the tracker's name, instead of opening a separate page.

### Fixed

- Skip adding tracking code on pages when no trackers have ever been saved.
- Make page titles safe in the Google Universal Analytics tracking code, including titles with quotes or line breaks.

## [2024101807] - 2026-12-16

### Added

- Add a Matomo option to turn off tracking cookies.

## [2024101806] - 2026-12-16

### Fixed

- Privacy information for Google Analytics and Google Tag Manager now says that page views and visitor IP addresses are sent to Google, instead of claiming no data is sent.
- Privacy information for Google Universal Analytics and Matomo now also says that page views and visitor IP addresses are sent.
- Privacy information for Matomo now says the username can be sent to Matomo, not only the user ID.

## [2024101805] - 2026-12-16

### Added

- List each configured tracker under Web Analytics in the site administration menu and admin search.
- Record creating, changing, enabling, disabling and deleting a tracker in the site log.

### Fixed

- Privacy information for Matomo now says the username can be sent to Matomo, not only the user ID.
- Tighten validation of the tracker ID when editing or deleting a tracker.
