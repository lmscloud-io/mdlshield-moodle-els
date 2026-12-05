<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * The banner on the admin notifications page.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_mdlshield_els;

/**
 * The banner on the admin notifications page.
 *
 * Called only from core_admin_renderer::admin_notifications_page(), which a
 * published MDL Shield ELS branch changes to call it when this plugin is
 * present. Nothing else in Moodle calls it.
 */
class banner {
    /**
     * The banner text.
     *
     * @return string HTML
     */
    public static function text(): string {
        $a = (object) [
            'product' => get_string('product', 'tool_mdlshield_els'),
            'release' => release::TAG !== '' ? release::TAG : get_string('preview', 'tool_mdlshield_els'),
            'date' => release::DATE,
            'backported' => release::BACKPORTED,
            'base' => release::BASE,
            'url' => (new \moodle_url('/admin/tool/mdlshield_els/index.php'))->out(),
        ];
        return get_string('banner', 'tool_mdlshield_els', $a);
    }

    /**
     * The banner as a standard info notification.
     *
     * @return string HTML
     */
    public static function render(): string {
        global $OUTPUT;
        return $OUTPUT->notification(self::text(), \core\output\notification::NOTIFY_INFO);
    }
}
