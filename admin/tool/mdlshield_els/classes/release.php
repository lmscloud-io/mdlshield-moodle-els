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
 * The release this branch is at.
 *
 * In a published MDL Shield ELS branch the release process writes this file;
 * here it holds the values for an unreleased build.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_mdlshield_els;

/**
 * The release this branch is at.
 */
final class release {
    /** @var string Release tag, empty for an unreleased build. */
    public const TAG = 'v5.0.12-els-2026120500';
    /** @var string Release date, YYYY-MM-DD. */
    public const DATE = '2026-12-05';
    /** @var string Moodle branch. */
    public const BRANCH = 'MOODLE_500_STABLE';
    /** @var string Moodle release the branch is based on. */
    public const BASE = '5.0.12';
    /** @var int Security fixes backported. */
    public const BACKPORTED = 18;
    /** @var int Advisories that do not affect this version. */
    public const NOT_AFFECTED = 0;
    /** @var int Advisories not backported. */
    public const NOT_BACKPORTED = 0;

    /** @var array[] Security fixes backported: each with keys msa, mdl, severity, title. */
    public const SECURITY_FIXES = [
        ['msa' => 'MSA-25-0055', 'mdl' => 'MDL-72744', 'severity' => 'serious', 'title' => 'Formula injection risk when exporting data to CSV / Excel'],
        ['msa' => 'MSA-26-0046', 'mdl' => 'MDL-90354', 'severity' => 'minor', 'title' => 'Missing group and enrolment checks in grade feedback web service'],
        ['msa' => 'MSA-26-0047', 'mdl' => 'MDL-88734', 'severity' => 'serious', 'title' => 'Arbitrary file read risk in Blackboard question import'],
        ['msa' => 'MSA-26-0048', 'mdl' => 'MDL-89455', 'severity' => 'minor', 'title' => 'Missing capability check in grade items web service'],
        ['msa' => 'MSA-26-0049', 'mdl' => 'MDL-90353', 'severity' => 'serious', 'title' => 'SQL injection risk in external database enrolment plugin'],
        ['msa' => 'MSA-26-0050', 'mdl' => 'MDL-90039', 'severity' => 'serious', 'title' => 'IDOR in activity editing allows modification of activities in other courses'],
        ['msa' => 'MSA-26-0051', 'mdl' => 'MDL-90063', 'severity' => 'serious', 'title' => 'Stored XSS risk in SCORM objectives report'],
        ['msa' => 'MSA-26-0052', 'mdl' => 'MDL-90040', 'severity' => 'serious', 'title' => 'Missing access checks in quiz question bank fragment callback'],
        ['msa' => 'MSA-26-0053', 'mdl' => 'MDL-89483', 'severity' => 'serious', 'title' => 'IDOR in Feedback activity templates'],
        ['msa' => 'MSA-26-0054', 'mdl' => 'MDL-89482', 'severity' => 'serious', 'title' => 'IDOR in badge alignments'],
        ['msa' => 'MSA-26-0055', 'mdl' => 'MDL-89481', 'severity' => 'minor', 'title' => 'IDOR allows viewing of glossary entries from other courses'],
        ['msa' => 'MSA-26-0056', 'mdl' => 'MDL-89478', 'severity' => 'serious', 'title' => 'IDOR in forum discussion lock and subscription web services'],
        ['msa' => 'MSA-26-0057', 'mdl' => 'MDL-89477', 'severity' => 'serious', 'title' => 'IDOR allows viewing of wiki page versions from other courses'],
        ['msa' => 'MSA-26-0058', 'mdl' => 'MDL-89476', 'severity' => 'serious', 'title' => 'IDOR in Lesson page editing allows moving pages from other courses'],
        ['msa' => 'MSA-26-0059', 'mdl' => 'MDL-89475', 'severity' => 'serious', 'title' => 'IDOR in quiz editing allows modification of other quizzes\' sections'],
        ['msa' => 'MSA-26-0060', 'mdl' => 'MDL-89456', 'severity' => 'minor', 'title' => 'Missing capability check in single view grade report web service'],
        ['msa' => 'MSA-26-0061', 'mdl' => 'MDL-89453', 'severity' => 'serious', 'title' => 'IDOR in quiz overrides web service'],
        ['msa' => 'MSA-26-0062', 'mdl' => 'MDL-89452', 'severity' => 'serious', 'title' => 'IDOR in quiz random question filter web service'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-89594', 'severity' => '', 'title' => 'libraries: Minor fix for PhpSpreadsheet'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-89609', 'severity' => '', 'title' => 'lib: Fix arbitrary code execution in JMESPath compiled runtime'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-90221', 'severity' => '', 'title' => 'tiny_media: Improve image/media label handling'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-90532', 'severity' => '', 'title' => 'core: Improve access check in category selector fragment'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-90533', 'severity' => '', 'title' => 'quiz: Restrict random question form filter categories'],
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-90728', 'severity' => '', 'title' => 'core: Protect cookie-authenticated REST writes'],
    ];
    /** @var array[] Other (bug and performance) fixes backported: each with keys mdl, type (bug or performance), title. */
    public const OTHER_FIXES = [];
    /** @var array[] Advisories that do not affect this version: each with keys msa, mdl, severity, title, reason. */
    public const NOT_AFFECTED_ADVISORIES = [];
    /** @var array[] Advisories not backported: each with keys msa, mdl, title, reason. */
    public const NOT_BACKPORTED_ADVISORIES = [];
}
