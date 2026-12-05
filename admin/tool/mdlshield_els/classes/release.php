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
    public const TAG = 'v3.11.18-els-2026120500';
    /** @var string Release date, YYYY-MM-DD. */
    public const DATE = '2026-12-05';
    /** @var string Moodle branch. */
    public const BRANCH = 'MOODLE_311_STABLE';
    /** @var string Moodle release the branch is based on. */
    public const BASE = '3.11.18';
    /** @var int Security fixes backported. */
    public const BACKPORTED = 128;
    /** @var int Advisories that do not affect this version. */
    public const NOT_AFFECTED = 28;
    /** @var int Advisories not backported. */
    public const NOT_BACKPORTED = 0;

    /** @var array[] Security fixes backported: each with keys msa, mdl, severity, title. */
    public const SECURITY_FIXES = [
        ['msa' => 'MSA-21-0024', 'mdl' => 'MDL-71916', 'severity' => 'serious', 'title' => 'Blind SSRF possible against cURL blocked hosts via redirect'],
        ['msa' => 'MSA-23-0019', 'mdl' => 'MDL-74289', 'severity' => 'serious', 'title' => 'Proxy bypass risk due to insufficient validation'],
        ['msa' => 'MSA-23-0040', 'mdl' => 'MDL-77846', 'severity' => 'minor', 'title' => 'Make file serving endpoints revision control stricter'],
        ['msa' => 'MSA-23-0047', 'mdl' => 'MDL-41465', 'severity' => 'minor', 'title' => 'Logs and Live logs course reports did not respect activity group settings'],
        ['msa' => 'MSA-23-0052', 'mdl' => 'MDL-80309', 'severity' => 'minor', 'title' => 'XSS risk when manually running a task in the admin UI'],
        ['msa' => 'MSA-24-0001', 'mdl' => 'MDL-74641', 'severity' => 'serious', 'title' => 'Denial of service risk in file picker unzip functionality'],
        ['msa' => 'MSA-24-0002', 'mdl' => 'MDL-69774', 'severity' => 'minor', 'title' => 'Forum search accepted random parameters in its URL'],
        ['msa' => 'MSA-24-0003', 'mdl' => 'MDL-80501', 'severity' => 'minor', 'title' => 'H5P attempts report did not respect activity group settings'],
        ['msa' => 'MSA-24-0004', 'mdl' => 'MDL-80504', 'severity' => 'minor', 'title' => 'Forum export did not respect activity group settings'],
        ['msa' => 'MSA-24-0005', 'mdl' => 'MDL-54749', 'severity' => 'minor', 'title' => 'CSRF risk in Language import utility'],
        ['msa' => 'MSA-24-0006', 'mdl' => 'MDL-78300', 'severity' => 'minor', 'title' => 'IDOR on dashboard comments block'],
        ['msa' => 'MSA-24-0007', 'mdl' => 'MDL-81247', 'severity' => 'serious', 'title' => 'Broken access control when setting calendar event type'],
        ['msa' => 'MSA-24-0008', 'mdl' => 'MDL-81352', 'severity' => 'minor', 'title' => 'Stored XSS risk when editing another user\'s equation in equation editor'],
        ['msa' => 'MSA-24-0009', 'mdl' => 'MDL-81354', 'severity' => 'minor', 'title' => 'Stored XSS via user\'s name on participants page when opening some options'],
        ['msa' => 'MSA-24-0011', 'mdl' => 'MDL-81062', 'severity' => 'minor', 'title' => 'Stored XSS in lesson overview report via user ID number'],
        ['msa' => 'MSA-24-0013', 'mdl' => 'MDL-81135', 'severity' => 'serious', 'title' => 'Authenticated LFI risk in some misconfigured shared hosting environments via modified mod_feedback backup'],
        ['msa' => 'MSA-24-0014', 'mdl' => 'MDL-80712', 'severity' => 'serious', 'title' => 'Authenticated LFI risk in some misconfigured shared hosting environments via modified mod_workshop backup'],
        ['msa' => 'MSA-24-0015', 'mdl' => 'MDL-81284', 'severity' => 'serious', 'title' => 'Authenticated LFI risk in some misconfigured shared hosting environments via modified mod_wiki backup'],
        ['msa' => 'MSA-24-0016', 'mdl' => 'MDL-81267', 'severity' => 'serious', 'title' => 'Authenticated LFI risk in some misconfigured shared hosting environments via modified mod_data backup'],
        ['msa' => 'MSA-24-0017', 'mdl' => 'MDL-80585', 'severity' => 'minor', 'title' => 'Unsanitized HTML in site log for config_log_created'],
        ['msa' => 'MSA-24-0019', 'mdl' => 'MDL-81059', 'severity' => 'minor', 'title' => 'CSRF risk in analytics management of models'],
        ['msa' => 'MSA-24-0022', 'mdl' => 'MDL-81412', 'severity' => 'minor', 'title' => 'Stored XSS via calendar\'s event title when deleting the event'],
        ['msa' => 'MSA-24-0024', 'mdl' => 'MDL-81890', 'severity' => 'serious', 'title' => 'CSRF risks due to misuse of confirm_sesskey'],
        ['msa' => 'MSA-24-0025', 'mdl' => 'MDL-80959', 'severity' => 'minor', 'title' => 'QR login key and auto-login key for the Moodle mobile app should be generated as separate keys'],
        ['msa' => 'MSA-24-0026', 'mdl' => 'MDL-82576', 'severity' => 'serious', 'title' => 'Remote code execution via calculated question types'],
        ['msa' => 'MSA-24-0027', 'mdl' => 'MDL-82745', 'severity' => 'serious', 'title' => 'Arbitrary file read risk through pdfTeX'],
        ['msa' => 'MSA-24-0029', 'mdl' => 'MDL-81718', 'severity' => 'serious', 'title' => 'Cache poisoning via injection into storage'],
        ['msa' => 'MSA-24-0032', 'mdl' => 'MDL-82390', 'severity' => 'serious', 'title' => 'IDOR in badges allows deletion of arbitrary badges'],
        ['msa' => 'MSA-24-0033', 'mdl' => 'MDL-82136', 'severity' => 'minor', 'title' => 'Authorization headers preserved between "emulated redirects"'],
        ['msa' => 'MSA-24-0035', 'mdl' => 'MDL-82262', 'severity' => 'serious', 'title' => 'CSRF risk in Feedback non-respondents report'],
        ['msa' => 'MSA-24-0036', 'mdl' => 'MDL-64984', 'severity' => 'minor', 'title' => 'Can create global glossary without being admin'],
        ['msa' => 'MSA-24-0037', 'mdl' => 'MDL-82395', 'severity' => 'serious', 'title' => 'Site administration SQL injection via XMLDB editor'],
        ['msa' => 'MSA-24-0038', 'mdl' => 'MDL-81394', 'severity' => 'minor', 'title' => 'XSS risk when restoring malicious course backup file'],
        ['msa' => 'MSA-24-0039', 'mdl' => 'MDL-82261', 'severity' => 'minor', 'title' => 'IDOR in Feedback non-respondents report allows messaging arbitrary site users'],
        ['msa' => 'MSA-24-0040', 'mdl' => 'MDL-82558', 'severity' => 'serious', 'title' => 'Reflected XSS via H5P error message'],
        ['msa' => 'MSA-24-0041', 'mdl' => 'MDL-82392', 'severity' => 'serious', 'title' => 'LFI vulnerability when restoring malformed block backups'],
        ['msa' => 'MSA-24-0042', 'mdl' => 'MDL-82567', 'severity' => 'serious', 'title' => 'Unprotected access to sensitive information via dynamic tables'],
        ['msa' => 'MSA-24-0043', 'mdl' => 'MDL-76962', 'severity' => 'minor', 'title' => 'IDOR when deleting OAuth2 linked accounts'],
        ['msa' => 'MSA-24-0044', 'mdl' => 'MDL-82365', 'severity' => 'minor', 'title' => 'Lesson activity password bypass through PHP loose comparison'],
        ['msa' => 'MSA-24-0045', 'mdl' => 'MDL-83352', 'severity' => 'minor', 'title' => 'Users\' names returned in messaging error message'],
        ['msa' => 'MSA-24-0046', 'mdl' => 'MDL-82386', 'severity' => 'minor', 'title' => 'IDOR in edit/delete RSS feed'],
        ['msa' => 'MSA-24-0051', 'mdl' => 'MDL-83921', 'severity' => 'serious', 'title' => 'Unprotected access to sensitive information via learning plan web service'],
        ['msa' => 'MSA-24-0052', 'mdl' => 'MDL-82963', 'severity' => 'minor', 'title' => 'Tag index page displays other users tagged with the selected tag'],
        ['msa' => 'MSA-24-0053', 'mdl' => 'MDL-82379', 'severity' => 'minor', 'title' => 'Email change confirmation token available via preference'],
        ['msa' => 'MSA-24-0054', 'mdl' => 'MDL-82757', 'severity' => 'minor', 'title' => 'Database activity issue in separate groups mode, for users not in a group'],
        ['msa' => 'MSA-24-0056', 'mdl' => 'MDL-61316', 'severity' => 'serious', 'title' => 'Potential denial of service risk due to guest sessions\' longer timeout period'],
        ['msa' => 'MSA-25-0001', 'mdl' => 'MDL-84136', 'severity' => 'serious', 'title' => 'Arbitrary file read risk through pdfTeX'],
        ['msa' => 'MSA-25-0002', 'mdl' => 'MDL-79976', 'severity' => 'minor', 'title' => 'Feedback response viewing and deletions did not respect Separate Groups mode'],
        ['msa' => 'MSA-25-0003', 'mdl' => 'MDL-83941', 'severity' => 'minor', 'title' => 'Non-searchable tags can still be discovered on the tag search page and in the tags block'],
        ['msa' => 'MSA-25-0004', 'mdl' => 'MDL-82896', 'severity' => 'minor', 'title' => 'Stored XSS in ddimageortext question type'],
        ['msa' => 'MSA-25-0005', 'mdl' => 'MDL-84145', 'severity' => 'serious', 'title' => 'Stored XSS risk in admin live log'],
        ['msa' => 'MSA-25-0007', 'mdl' => 'MDL-84023', 'severity' => 'minor', 'title' => 'Upgrade RequireJS including security fix (upstream)'],
        ['msa' => 'MSA-25-0008', 'mdl' => 'MDL-84239', 'severity' => 'minor', 'title' => 'IDOR in badges allows disabling of arbitrary badges'],
        ['msa' => 'MSA-25-0009', 'mdl' => 'MDL-84003', 'severity' => 'minor', 'title' => 'Teachers can evade trusttext config when restoring glossary entries'],
        ['msa' => 'MSA-25-0010', 'mdl' => 'MDL-84271', 'severity' => 'serious', 'title' => 'SQL injection risk in course search module list filter'],
        ['msa' => 'MSA-25-0012', 'mdl' => 'MDL-81945', 'severity' => 'minor', 'title' => 'Hidden grades are shown to users without permission on some grade reports'],
        ['msa' => 'MSA-25-0013', 'mdl' => 'MDL-85152', 'severity' => 'serious', 'title' => 'Remote code execution risk via MimeTeX command (upstream)'],
        ['msa' => 'MSA-25-0018', 'mdl' => 'MDL-84479', 'severity' => 'minor', 'title' => 'CSRF risk in user tours manager allows tour duplication'],
        ['msa' => 'MSA-25-0019', 'mdl' => 'MDL-84499', 'severity' => 'minor', 'title' => 'IDOR in RSS block allows access to additional RSS feeds'],
        ['msa' => 'MSA-25-0020', 'mdl' => 'MDL-65356', 'severity' => 'minor', 'title' => 'mod_data edit/delete pages pass CSRF token in GET parameter'],
        ['msa' => 'MSA-25-0021', 'mdl' => 'MDL-84478', 'severity' => 'minor', 'title' => 'CSRF risk in Brickfield tool\'s analysis request action'],
        ['msa' => 'MSA-25-0022', 'mdl' => 'MDL-84750', 'severity' => 'minor', 'title' => 'IDOR in web service allows users enrolled in a course to access some details of other users'],
        ['msa' => 'MSA-25-0023', 'mdl' => 'MDL-84475', 'severity' => 'serious', 'title' => 'Authenticated remote code execution risk in the Moodle LMS Dropbox repository'],
        ['msa' => 'MSA-25-0024', 'mdl' => 'MDL-84473', 'severity' => 'serious', 'title' => 'Authenticated remote code execution risk in the Moodle LMS EQUELLA repository'],
        ['msa' => 'MSA-25-0025', 'mdl' => 'MDL-85104', 'severity' => 'serious', 'title' => 'Reflected XSS risk in policy tool'],
        ['msa' => 'MSA-25-0027', 'mdl' => 'MDL-72704', 'severity' => 'minor', 'title' => 'IDOR in messaging web service allows access to some user details'],
        ['msa' => 'MSA-25-0030', 'mdl' => 'MDL-85323', 'severity' => 'minor', 'title' => 'Password can be revealed in login page after log out due to caching'],
        ['msa' => 'MSA-25-0031', 'mdl' => 'MDL-85375', 'severity' => 'serious', 'title' => 'Upgrade ADOdb including security fix (upstream)'],
        ['msa' => 'MSA-25-0032', 'mdl' => 'MDL-83762', 'severity' => 'serious', 'title' => 'SSRF risk via DNS rebind'],
        ['msa' => 'MSA-25-0033', 'mdl' => 'MDL-84518', 'severity' => 'serious', 'title' => 'Course visibility not honoured consistently'],
        ['msa' => 'MSA-25-0034', 'mdl' => 'MDL-84497', 'severity' => 'minor', 'title' => 'CSRF risk in badges backpack management'],
        ['msa' => 'MSA-25-0036', 'mdl' => 'MDL-79993', 'severity' => 'minor', 'title' => 'IDOR allows fetching of recently accessed courses for other users via web service'],
        ['msa' => 'MSA-25-0038', 'mdl' => 'MDL-84464', 'severity' => 'minor', 'title' => 'Course Logs report did not respect Separate Groups mode'],
        ['msa' => 'MSA-25-0039', 'mdl' => 'MDL-84463', 'severity' => 'minor', 'title' => 'Feedback activity results did not always respect Separate Groups mode'],
        ['msa' => 'MSA-25-0040', 'mdl' => 'MDL-63395', 'severity' => 'minor', 'title' => 'Capabilities and callback that control access to profiles not working in some web services'],
        ['msa' => 'MSA-25-0042', 'mdl' => 'MDL-86353', 'severity' => 'serious', 'title' => 'Upgrade FPDI including security fix (upstream)'],
        ['msa' => 'MSA-25-0044', 'mdl' => 'MDL-85421', 'severity' => 'minor', 'title' => 'External cohort search service method leaks system cohort data'],
        ['msa' => 'MSA-25-0048', 'mdl' => 'MDL-86327', 'severity' => 'minor', 'title' => 'Password brute force risk when mobile/web services enabled'],
        ['msa' => 'MSA-25-0049', 'mdl' => 'MDL-86261', 'severity' => 'minor', 'title' => 'Names of hidden groups are visible to users with access to create group calendar events'],
        ['msa' => 'MSA-25-0051', 'mdl' => 'MDL-87353', 'severity' => 'serious', 'title' => 'Remote code execution risk via file restore'],
        ['msa' => 'MSA-25-0052', 'mdl' => 'MDL-87286', 'severity' => 'serious', 'title' => 'Authentication via LTI Provider available to suspended users'],
        ['msa' => 'MSA-25-0054', 'mdl' => 'MDL-85557', 'severity' => 'serious', 'title' => 'XSS risk in formula editor'],
        ['msa' => 'MSA-25-0055', 'mdl' => 'MDL-72744', 'severity' => 'serious', 'title' => 'Formula injection risk when exporting data to CSV / Excel'],
        ['msa' => 'MSA-25-0056', 'mdl' => 'MDL-80317', 'severity' => 'minor', 'title' => 'Open redirect in OAuth login'],
        ['msa' => 'MSA-25-0057', 'mdl' => 'MDL-86326', 'severity' => 'minor', 'title' => 'Password brute force risk from confirmation email web service'],
        ['msa' => 'MSA-25-0058', 'mdl' => 'MDL-86960', 'severity' => 'minor', 'title' => 'Participants can access forum ratings without permission'],
        ['msa' => 'MSA-25-0059', 'mdl' => 'MDL-86544', 'severity' => 'serious', 'title' => 'Reflected XSS risk in policy tool'],
        ['msa' => 'MSA-25-0060', 'mdl' => 'MDL-86507', 'severity' => 'minor', 'title' => 'Badges with a role criterion could be awarded to users who do not hold the role'],
        ['msa' => 'MSA-25-0061', 'mdl' => 'MDL-82808', 'severity' => 'minor', 'title' => 'User IDs exposed in URLs when using anonymous submissions in assignment'],
        ['msa' => 'MSA-26-0001', 'mdl' => 'MDL-87612', 'severity' => 'serious', 'title' => 'Remote code execution risk via file restore'],
        ['msa' => 'MSA-26-0002', 'mdl' => 'MDL-87843', 'severity' => 'serious', 'title' => 'Remote code execution risk in TeX filter admin setting'],
        ['msa' => 'MSA-26-0003', 'mdl' => 'MDL-86785', 'severity' => 'serious', 'title' => 'Denial of service risk in TeX formula editor'],
        ['msa' => 'MSA-26-0005', 'mdl' => 'MDL-88138', 'severity' => 'serious', 'title' => 'SQL injection risk in external database authentication plugin'],
        ['msa' => 'MSA-26-0006', 'mdl' => 'MDL-88423', 'severity' => 'serious', 'title' => 'RCE risk via Moodle\'s Google Drive repository plugin'],
        ['msa' => 'MSA-26-0007', 'mdl' => 'MDL-87760', 'severity' => 'minor', 'title' => 'Message panel breaks with messages from deleted users (messaging DoS risk)'],
        ['msa' => 'MSA-26-0011', 'mdl' => 'MDL-84495', 'severity' => 'minor', 'title' => 'CSRF and missing capability check in admin/mnet/peers.php'],
        ['msa' => 'MSA-26-0014', 'mdl' => 'MDL-88736', 'severity' => 'serious', 'title' => 'Arbitrary file read risk in backup restore'],
        ['msa' => 'MSA-26-0015', 'mdl' => 'MDL-88735', 'severity' => 'serious', 'title' => 'RCE risk via admin presets import'],
        ['msa' => 'MSA-26-0016', 'mdl' => 'MDL-88667', 'severity' => 'minor', 'title' => 'Missing group access checks in grade web services'],
        ['msa' => 'MSA-26-0017', 'mdl' => 'MDL-88619', 'severity' => 'serious', 'title' => 'IDOR allows arbitrary comment deletion'],
        ['msa' => 'MSA-26-0018', 'mdl' => 'MDL-88609', 'severity' => 'minor', 'title' => 'CSRF risk in user homepage preference setting'],
        ['msa' => 'MSA-26-0019', 'mdl' => 'MDL-88545', 'severity' => 'minor', 'title' => 'CSRF risk in user profile page reset'],
        ['msa' => 'MSA-26-0020', 'mdl' => 'MDL-88543', 'severity' => 'minor', 'title' => 'Reflected XSS via Feedback import error message'],
        ['msa' => 'MSA-26-0021', 'mdl' => 'MDL-88542', 'severity' => 'serious', 'title' => 'CSRF and XSS in grade item idnumber editing'],
        ['msa' => 'MSA-26-0023', 'mdl' => 'MDL-88540', 'severity' => 'minor', 'title' => 'CSRF risk when adding quiz section headings'],
        ['msa' => 'MSA-26-0026', 'mdl' => 'MDL-88529', 'severity' => 'serious', 'title' => 'Missing capability check in Assignment marker allocation'],
        ['msa' => 'MSA-26-0027', 'mdl' => 'MDL-87911', 'severity' => 'minor', 'title' => 'Blind SSRF risk in MNet peers function'],
        ['msa' => 'MSA-26-0028', 'mdl' => 'MDL-87898', 'severity' => 'serious', 'title' => 'DoS risk via user profile description'],
        ['msa' => 'MSA-26-0030', 'mdl' => 'MDL-88779', 'severity' => 'serious', 'title' => 'SSRF risk in URL downloader (bypass some blocked hosts)'],
        ['msa' => 'MSA-26-0034', 'mdl' => 'MDL-88981', 'severity' => 'minor', 'title' => 'XSS risk in forum post templates'],
        ['msa' => 'MSA-26-0035', 'mdl' => 'MDL-88593', 'severity' => 'minor', 'title' => 'Manual enrolment does not correctly observe disabled state of plugin'],
        ['msa' => 'MSA-26-0039', 'mdl' => 'MDL-88335', 'severity' => 'minor', 'title' => 'Minor XSS risk via password reset link'],
        ['msa' => 'MSA-26-0040', 'mdl' => 'MDL-87518', 'severity' => 'minor', 'title' => 'User list filters do not respect user profile field visibility'],
        ['msa' => 'MSA-26-0041', 'mdl' => 'MDL-84545', 'severity' => 'serious', 'title' => 'CSRF risk in XML grade imports'],
        ['msa' => 'MSA-26-0042', 'mdl' => 'MDL-89484', 'severity' => 'serious', 'title' => 'Blind SQL injection risk in profile availability condition check'],
        ['msa' => 'MSA-26-0044', 'mdl' => 'MDL-89547', 'severity' => 'serious', 'title' => 'Missing access checks on H5P content files'],
        ['msa' => 'MSA-26-0047', 'mdl' => 'MDL-88734', 'severity' => 'serious', 'title' => 'Arbitrary file read risk in Blackboard question import'],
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
        ['msa' => 'Not yet announced', 'mdl' => 'MDL-89594', 'severity' => '', 'title' => 'libraries: Minor fix for PhpSpreadsheet'],
    ];
    /** @var array[] Other (bug and performance) fixes backported: each with keys mdl, type (bug or performance), title. */
    public const OTHER_FIXES = [
        ['mdl' => 'MDL-68262', 'type' => 'performance', 'title' => 'Assignment PDF feedback uses a per-request directory instead of the shared temp directory'],
        ['mdl' => 'MDL-84011', 'type' => 'bug', 'title' => 'Wikimedia repository: use JSON instead of PHP serialization from the Wikimedia API'],
    ];
    /** @var array[] Advisories that do not affect this version: each with keys msa, mdl, severity, title, reason. */
    public const NOT_AFFECTED_ADVISORIES = [
        ['msa' => 'MSA-24-0012', 'mdl' => 'MDL-81058', 'severity' => 'minor', 'title' => 'CSRF risk in admin preset tool management of presets', 'reason' => 'The admin presets tool came into Moodle core in 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-24-0021', 'mdl' => 'MDL-81778', 'severity' => 'minor', 'title' => 'BigBlueButton web service leaks meeting joining information to users who should not have access', 'reason' => 'BigBlueButton came into Moodle core in 4.0; Moodle 3.11 does not include it. If you run the separate BigBlueButton plugin, check with its maintainers.'],
        ['msa' => 'MSA-24-0023', 'mdl' => 'MDL-81774', 'severity' => 'minor', 'title' => 'HTTP authorization header is preserved between "emulated redirects"', 'reason' => 'Already fixed in this version\'s final release.'],
        ['msa' => 'MSA-24-0028', 'mdl' => 'MDL-79373', 'severity' => 'minor', 'title' => 'Admin presets export tool includes some secrets that should not be exported', 'reason' => 'Moodle 3.11 has neither the admin presets tool nor BigBlueButton in core (both came in 4.0).'],
        ['msa' => 'MSA-24-0030', 'mdl' => 'MDL-79541', 'severity' => 'minor', 'title' => 'User information visibility control issues in gradebook reports', 'reason' => 'The affected gradebook user search came in Moodle 4.1; Moodle 3.11\'s grade reports show user names only.'],
        ['msa' => 'MSA-24-0047', 'mdl' => 'MDL-83181', 'severity' => 'minor', 'title' => 'Some users can delete audiences of other reports', 'reason' => 'Report builder came in Moodle 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-24-0050', 'mdl' => 'MDL-83180', 'severity' => 'minor', 'title' => 'IDOR when fetching report schedules', 'reason' => 'Report builder came in Moodle 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-25-0026', 'mdl' => 'MDL-83994', 'severity' => 'minor', 'title' => 'AJAX section delete does not respect course_can_delete_section()', 'reason' => 'The affected course editor action came in Moodle 4.0; Moodle 3.11 deletes sections only through a page that already checks permission.'],
        ['msa' => 'MSA-25-0028', 'mdl' => 'MDL-84865', 'severity' => 'minor', 'title' => 'IDOR when accessing the cohorts report', 'reason' => 'Moodle 3.11\'s cohorts page builds its list on the server and does not use the affected report.'],
        ['msa' => 'MSA-25-0035', 'mdl' => 'MDL-84706', 'severity' => 'serious', 'title' => 'Missing authorisation checks in BigBlueButton view page', 'reason' => 'BigBlueButton came into Moodle core in 4.0; Moodle 3.11 does not include it. If you run the separate BigBlueButton plugin, check with its maintainers.'],
        ['msa' => 'MSA-25-0050', 'mdl' => 'MDL-75087', 'severity' => 'minor', 'title' => 'Possible to bypass timer in timed assignments', 'reason' => 'Assignment time limits came in Moodle 4.0; Moodle 3.11 assignments have no time limit.'],
        ['msa' => 'MSA-26-0010', 'mdl' => 'MDL-87598', 'severity' => 'minor', 'title' => 'Upgrade AWS SDK for PHP including security fix (upstream)', 'reason' => 'Moodle 3.11 does not include the AWS SDK for PHP.'],
        ['msa' => 'MSA-26-0012', 'mdl' => 'MDL-88595', 'severity' => 'serious', 'title' => 'Arbitrary file read risk in Database activity module', 'reason' => 'Moodle 3.11 imports Database activity entries from CSV files only, never from ZIP archives.'],
        ['msa' => 'MSA-26-0013', 'mdl' => 'MDL-88767', 'severity' => 'serious', 'title' => 'Email-based MFA bypass', 'reason' => 'Multi-factor authentication came into Moodle core in 4.3; Moodle 3.11 does not include it. If you run a separate MFA plugin, check with its maintainers.'],
        ['msa' => 'MSA-26-0022', 'mdl' => 'MDL-88541', 'severity' => 'minor', 'title' => 'CSRF risk in group messaging state toggle', 'reason' => 'The affected bulk group messaging actions came in a later version; Moodle 3.11 does not have them.'],
        ['msa' => 'MSA-26-0024', 'mdl' => 'MDL-88533', 'severity' => 'minor', 'title' => 'Missing capability checks in AI placement web services', 'reason' => 'The AI subsystem came in Moodle 4.5; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0025', 'mdl' => 'MDL-88531', 'severity' => 'serious', 'title' => 'CSRF risk in quiz attempt regrading', 'reason' => 'The affected regrade dialog came in a later version; Moodle 3.11\'s quiz regrade actions already check the session key.'],
        ['msa' => 'MSA-26-0029', 'mdl' => 'MDL-84535', 'severity' => 'minor', 'title' => 'Missing capability checks in report builder fragment callbacks', 'reason' => 'Report builder came in Moodle 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0031', 'mdl' => 'MDL-89383', 'severity' => 'serious', 'title' => 'SQL injection risk in question bank web service', 'reason' => 'The question history view came in Moodle 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0032', 'mdl' => 'MDL-89381', 'severity' => 'serious', 'title' => 'User profile information disclosure via grade web service', 'reason' => 'The affected gradebook web service came in Moodle 4.1; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0033', 'mdl' => 'MDL-89078', 'severity' => 'minor', 'title' => 'Arbitrary class instantiation via audience classname in core_reportbuilder', 'reason' => 'Report builder came in Moodle 4.0; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0036', 'mdl' => 'MDL-88587', 'severity' => 'minor', 'title' => 'Incorrect capability check in AI editor placement "generate image" service', 'reason' => 'The AI subsystem came in Moodle 4.5; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0043', 'mdl' => 'MDL-87817', 'severity' => 'minor', 'title' => 'Possible to bypass the login notification mechanism', 'reason' => 'New-login notifications came in Moodle 4.0; Moodle 3.11 does not send them.'],
        ['msa' => 'MSA-26-0046', 'mdl' => 'MDL-90354', 'severity' => 'minor', 'title' => 'Missing group and enrolment checks in grade feedback web service', 'reason' => 'The grade feedback web service came in Moodle 4.2; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0048', 'mdl' => 'MDL-89455', 'severity' => 'minor', 'title' => 'Missing capability check in grade items web service', 'reason' => 'The grade items web service came in Moodle 4.2; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0060', 'mdl' => 'MDL-89456', 'severity' => 'minor', 'title' => 'Missing capability check in single view grade report web service', 'reason' => 'The single view grade report\'s search web service came in Moodle 4.1; Moodle 3.11 does not have it.'],
        ['msa' => 'MSA-26-0061', 'mdl' => 'MDL-89453', 'severity' => 'serious', 'title' => 'IDOR in quiz overrides web service', 'reason' => 'The quiz overrides web service came in Moodle 4.4; Moodle 3.11 does not have it, and its override page takes the quiz from the override itself.'],
        ['msa' => 'MSA-26-0062', 'mdl' => 'MDL-89452', 'severity' => 'serious', 'title' => 'IDOR in quiz random question filter web service', 'reason' => 'The web service that changes a random question\'s filter came in Moodle 4.3; Moodle 3.11 does not have it.'],
    ];
    /** @var array[] Advisories not backported: each with keys msa, mdl, title, reason. */
    public const NOT_BACKPORTED_ADVISORIES = [];
}
