<?php
/**
 * Navbar Cart Icons -- admin language strings (English).
 *
 * BOX_CONFIGURATION_NAVBAR_CART_ICONS is the `language_key` the
 * ScriptedInstaller writes into the `admin_pages` table, so it must exist
 * before the menus are drawn -- hence `extra_definitions`.
 *
 * @package  NavbarCartIcons
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License v3.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$define = [
    'BOX_CONFIGURATION_NAVBAR_CART_ICONS' => 'Navbar Cart Icons',
];

return $define;
