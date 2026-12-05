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
 * Language strings.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['advisory'] = 'Advisory';
$string['banner'] = 'You are using {$a->product}, release <strong>{$a->release}</strong> ({$a->date}): {$a->backported} security fixes backported to Moodle {$a->base}. <a href="{$a->url}">View the release report</a>.';
$string['issue'] = 'Issue';
$string['notaffected'] = 'Advisories that do not affect Moodle {$a}';
$string['notbackported'] = 'Not backported';
$string['otherfixes'] = 'Other fixes backported';
$string['pluginname'] = 'MDL Shield ELS';
$string['preview'] = 'preview (not a published release)';
$string['previewreport'] = 'This site\'s code is not a published MDL Shield ELS release, so there is no release report.';
$string['privacy:metadata'] = 'The MDL Shield ELS tool only shows release information. It does not store any personal data.';
$string['product'] = 'MDL Shield Extended Lifecycle Support';
$string['reason'] = 'Reason';
$string['releaseline'] = 'Release <strong>{$a->release}</strong>, published {$a->date}, based on Moodle {$a->base}.';
$string['securityfixes'] = 'Security fixes backported';
$string['severity'] = 'Severity';
$string['title'] = 'Title';
$string['type'] = 'Type';
$string['typebug'] = 'Bug';
$string['typeperformance'] = 'Performance';
