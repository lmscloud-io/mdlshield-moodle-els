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
 * Version details.
 *
 * In a published MDL Shield ELS branch, the release process sets
 * $plugin->version to the release stamp (YYYYMMDDNN), so every release is a
 * plugin upgrade and Moodle purges all site caches, and $plugin->release to the
 * release tag followed by this tool's own version.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'tool_mdlshield_els';
$plugin->version   = 2026120500;
$plugin->requires  = 2021051718;
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = 'v3.11.18-els-2026120500 (tool 1.0.0)';
