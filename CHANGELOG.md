# Changelog

All notable changes to this project are recorded here. This project follows
[Semantic Versioning](https://semver.org/).

## [1.0.5] — 2026-12-20

Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
No other changes.

Upgrading: put the v1.0.5 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## [1.0.4] — 2026-12-09

Plugin Manager only. Nothing changes on the storefront or in the settings.

### Fixed

- **The plugin's name in Plugin Manager follows the setting on v1.5.8, v2.0
  and v2.1.** The name reads "Navbar Cart Icons - Mod Not Turned On" while
  the plugin is installed but *Enable Navbar Cart Icons?* is off, and plain
  "Navbar Cart Icons" once it is on. Before, the name never changed on those
  releases: the check lived in an admin `extra_functions` file, which Zen
  Cart v1.5.8 through v2.3 load before the settings are read, so it never saw
  the setting. It is now an admin observer
  (`admin/includes/classes/observers/auto.navbar_cart_icons_admin.php`), which
  every supported release builds after the settings are read. v2.2 and later
  were not affected, because they refresh the name by themselves.

Upgrading: put the v1.0.4 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## [1.0.3] — 2026-12-02

Plugin Manager and paperwork only. Nothing changes on the storefront or in
the settings.

### Changed

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=navbar_cart_icons_readme`); it is no longer a public file
  under `zc_plugins/`. The same README.md is at the root of the download. On
  v1.5.8, v2.0 and v2.1 the button changes after Upgrade, when the installer
  saves the panel again.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading: put the v1.0.3 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## [1.0.2] — 2026-10-28

Plugin Manager only. Nothing changes on the storefront or in the settings.

### Changed

- **New Forum Thread button in Plugin Manager**, opening this plugin's
  support thread on the Zen Cart forum
  (https://www.zen-cart.com/threads/207454). The row is now
  ReadMe | Settings | Forum Thread | GitHub. On v1.5.8, v2.0 and v2.1 it
  appears after Upgrade, when the installer saves the panel again.

## [1.0.1] — 2026-10-27

Plugin Manager only. Nothing changes on the storefront or in the settings.

### Changed

- **New Settings button in Plugin Manager.** Once the plugin is installed, its
  info panel has a Settings button that opens Configuration > Navbar Cart
  Icons directly. It isn't shown before Install or after Uninstall, and it
  works on every supported release (v1.5.8 through v3.0.0): the installer
  saves the panel again at Install, Upgrade and Uninstall, because v1.5.8,
  v2.0 and v2.1 otherwise keep the panel they saw first.
- **The buttons are one row: ReadMe | Settings | Forum Thread | GitHub.**
  "Read Me" is now "ReadMe", and the forum link, once there's a support
  thread, is a "Forum Thread" button in the same row instead of a text link
  on a line of its own. The buttons are a little narrower (8px side padding,
  4px gaps), so all four fit on one line from a 1366px-wide window up and the
  Author line stays where it was.

## [1.0.0] — 2026-09-11

First release.

Puts a Shopping Cart icon and a Checkout icon beside the hamburger button of
a ZCA Bootstrap navbar, on the screen sizes where the navbar is collapsed,
whenever the cart has something in it. Install it from Plugin Manager and
they're there; nothing in your template is edited, copied or overridden, and
uninstalling puts everything back.

### Added

- One codebase for Zen Cart v1.5.8 through v3.0.0 and PHP 7.4 through 8.5,
  verified against all six release branches.
- Works with ZCA Bootstrap (3.3.0 through 3.8.0) and with clones of it, with
  nothing to configure. The icons follow the navbar's own `navbar-expand-*`
  breakpoint, so a template that expands its navbar at a different size still
  gets them exactly when it shows its hamburger.
- The icons link to the same two pages ZCA Bootstrap's own menu entries do,
  built with the same calls, and carry the same labels, so a store that has
  reworded or translated *Shopping Cart* and *Checkout* is followed.
- Each icon is a 44px touch target with finger room between them and before
  the hamburger; both are settings.
- **Keep Everything On One Line?** A store name, logo or trademark ahead of
  the icons shrinks and clips with an ellipsis rather than pushing the
  hamburger onto a second line on a narrow phone or a large-text setting.
- Settings for which icons show, whether the cart icon shows on an empty cart,
  an optional item-count badge, the Font Awesome classes of both icons, the
  color, hover color, size and spacing.
- The stylesheet can be overridden from your template (a
  `navbar_cart_icons.css` in its `css/` directory is used instead) or switched
  off entirely if you'd rather style `#navbarCartIcons` yourself.
- A page that already carries `id="navbarCartIcons"` — a template holding a
  hand edit of the same thing — is left alone, so you can install first and
  remove the edit when convenient.
- Self-contained `readme.html` shipped with the plugin and linked, with the
  GitHub project page, as buttons in the Plugin Manager info panel.
- Idempotent installer. Settings you've changed are never reset by an upgrade;
  labels and help text are refreshed to the current version.
- While the plugin is switched off, Plugin Manager lists it as *Navbar Cart
  Icons - Mod Not Turned On*, on every supported release.

[1.0.5]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.5
[1.0.4]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.4
[1.0.3]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.3
[1.0.2]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.2
[1.0.1]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.1
[1.0.0]: https://github.com/dbltoe/Navbar_Cart_Icons/releases/tag/v1.0.0
