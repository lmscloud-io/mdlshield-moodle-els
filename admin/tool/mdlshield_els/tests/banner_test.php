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
 * Tests for the banner.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_mdlshield_els;

/**
 * Tests for the banner.
 *
 * The last two tests check what a published MDL Shield ELS branch adds around
 * this plugin (release data, the call in the admin renderer); on a plain
 * Moodle, with no release, they are skipped.
 *
 * @covers \tool_mdlshield_els\banner
 */
final class banner_test extends \advanced_testcase {
    /**
     * The banner names the product and the release, and links to the report.
     */
    public function test_banner(): void {
        $this->resetAfterTest();

        $text = banner::text();
        $this->assertStringContainsString(get_string('product', 'tool_mdlshield_els'), $text);
        $this->assertStringContainsString('/admin/tool/mdlshield_els/index.php', $text);
        $this->assertStringContainsString((string) release::BACKPORTED, $text);
        if (release::TAG === '') {
            $this->assertStringContainsString(get_string('preview', 'tool_mdlshield_els'), $text);
        } else {
            $this->assertStringContainsString(release::TAG, $text);
        }

        // Rendered as a notification holding that text (under PHPUnit the
        // renderer prints notifications as plain text, not an HTML alert).
        $html = banner::render();
        $this->assertStringContainsString(get_string('product', 'tool_mdlshield_els'), $html);
        $this->assertStringContainsString((string) release::BACKPORTED, $html);
    }

    /**
     * In a released branch, the admin notifications page calls the banner, guarded so the page works without this plugin.
     */
    public function test_notifications_page_calls_banner(): void {
        global $CFG;
        if (release::TAG === '') {
            $this->markTestSkipped('Not a published MDL Shield ELS branch.');
        }
        $renderer = file_get_contents($CFG->dirroot . '/admin/renderer.php');
        $this->assertStringContainsString('class_exists(\\tool_mdlshield_els\\banner::class)', $renderer);
        $this->assertStringContainsString('\\tool_mdlshield_els\\banner::render()', $renderer);
    }

    /**
     * In a released branch, the release data matches the plugin version (the release stamp).
     */
    public function test_release(): void {
        if (release::TAG === '') {
            $this->markTestSkipped('Not a published MDL Shield ELS branch.');
        }
        $plugin = new \stdClass();
        require(__DIR__ . '/../version.php');
        $stamp = (string) $plugin->version;
        $this->assertSame(release::DATE, substr($stamp, 0, 4) . '-' . substr($stamp, 4, 2) . '-' . substr($stamp, 6, 2));
        $this->assertStringContainsString('-els-' . $stamp, release::TAG);
        $this->assertStringStartsWith(release::TAG, $plugin->release);
    }
}
