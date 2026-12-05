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
 * Tests for the release report page.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_mdlshield_els;

/**
 * Tests for the release report page.
 *
 * @covers \tool_mdlshield_els\report
 */
final class report_test extends \advanced_testcase {
    /**
     * Each list becomes a table with its rows; empty lists are left out; text is escaped.
     */
    public function test_render(): void {
        $this->resetAfterTest();
        $html = report::render([
            'tag' => 'v4.4.12-els-2026111000',
            'date' => '2026-11-10',
            'branch' => '4.4',
            'base' => '4.4.12',
            'security' => [
                ['msa' => 'MSA-26-0002', 'mdl' => 'MDL-87843', 'severity' => 'serious', 'title' => 'RCE risk <b>here</b>'],
            ],
            'other' => [
                ['mdl' => 'MDL-84011', 'type' => 'bug', 'title' => 'Wikimedia repository'],
            ],
            'notaffected' => [],
            'notbackported' => [
                ['msa' => 'MSA-26-0010', 'mdl' => 'MDL-87598', 'title' => 'AWS SDK', 'reason' => 'Needs a newer SDK.'],
            ],
        ]);
        $this->assertStringContainsString('v4.4.12-els-2026111000', $html);
        $this->assertStringContainsString(get_string('securityfixes', 'tool_mdlshield_els'), $html);
        $this->assertStringContainsString('MSA-26-0002', $html);
        $this->assertStringContainsString('Serious', $html);
        $this->assertStringContainsString('RCE risk &lt;b&gt;here&lt;/b&gt;', $html);
        $this->assertStringContainsString(get_string('typebug', 'tool_mdlshield_els'), $html);
        $this->assertStringContainsString('Needs a newer SDK.', $html);
        $this->assertStringContainsString('generaltable', $html);
        $this->assertStringNotContainsString(get_string('notaffected', 'tool_mdlshield_els', '4.4.12'), $html);
    }

    /**
     * On a plain Moodle (no release) the page says so instead of showing tables.
     */
    public function test_render_preview(): void {
        $this->resetAfterTest();
        if (release::TAG !== '') {
            $this->markTestSkipped('A published MDL Shield ELS branch.');
        }
        $html = report::render();
        $this->assertStringContainsString(get_string('previewreport', 'tool_mdlshield_els'), $html);
        $this->assertStringNotContainsString('generaltable', $html);
    }
}
