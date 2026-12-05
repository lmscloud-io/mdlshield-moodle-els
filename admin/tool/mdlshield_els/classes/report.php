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
 * The release report page: the issues this release covers, from the release data.
 *
 * @package    tool_mdlshield_els
 * @copyright  2026 MDL Shield <support@mdlshield.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_mdlshield_els;

/**
 * Renders the release report from the release data (classes/release.php).
 */
class report {
    /**
     * The release data the page shows.
     *
     * @return array
     */
    public static function data(): array {
        return [
            'tag' => release::TAG,
            'date' => release::DATE,
            'branch' => release::BRANCH,
            'base' => release::BASE,
            'security' => release::SECURITY_FIXES,
            'other' => release::OTHER_FIXES,
            'notaffected' => release::NOT_AFFECTED_ADVISORIES,
            'notbackported' => release::NOT_BACKPORTED_ADVISORIES,
        ];
    }

    /**
     * The report as HTML.
     *
     * @param array|null $data release data, as data() returns it; null for this site's release
     * @return string
     */
    public static function render(?array $data = null): string {
        global $OUTPUT;
        $data = $data ?? self::data();
        $html = '';
        if ($data['tag'] === '') {
            $html .= $OUTPUT->notification(get_string('previewreport', 'tool_mdlshield_els'), 'info');
        } else {
            $html .= \html_writer::tag('p', get_string('releaseline', 'tool_mdlshield_els', (object) [
                'release' => s($data['tag']),
                'date' => s($data['date']),
                'base' => s($data['base']),
            ]));
        }
        $security = [];
        foreach ($data['security'] as $f) {
            $security[] = [$f['msa'], $f['mdl'], self::severity($f['severity']), $f['title']];
        }
        $other = [];
        foreach ($data['other'] as $f) {
            $other[] = [$f['mdl'], self::str('type' . $f['type']), $f['title']];
        }
        $notaffected = [];
        foreach ($data['notaffected'] as $f) {
            $notaffected[] = [$f['msa'], $f['mdl'], self::severity($f['severity']), $f['title'], $f['reason']];
        }
        $notbackported = [];
        foreach ($data['notbackported'] as $f) {
            $notbackported[] = [$f['msa'], $f['mdl'], $f['title'], $f['reason']];
        }

        $html .= self::section(self::str('securityfixes'), ['advisory', 'issue', 'severity', 'title'], $security);
        $html .= self::section(self::str('otherfixes'), ['issue', 'type', 'title'], $other);
        $notaffectedheading = get_string('notaffected', 'tool_mdlshield_els', s($data['base']));
        $html .= self::section($notaffectedheading, ['advisory', 'issue', 'severity', 'title', 'reason'], $notaffected);
        $html .= self::section(self::str('notbackported'), ['advisory', 'issue', 'title', 'reason'], $notbackported);
        return $html;
    }

    /**
     * One of this tool's strings.
     *
     * @param string $id
     * @return string
     */
    private static function str(string $id): string {
        return get_string($id, 'tool_mdlshield_els');
    }

    /**
     * A heading and a table, or nothing when there are no rows.
     *
     * @param string $heading
     * @param string[] $columns string ids of the column headings
     * @param array[] $rows plain text cells
     * @return string
     */
    private static function section(string $heading, array $columns, array $rows): string {
        if (!$rows) {
            return '';
        }
        $table = new \html_table();
        $table->attributes['class'] = 'generaltable';
        $table->head = array_map([self::class, 'str'], $columns);
        $table->data = array_map(function (array $row): array {
            return array_map('s', $row);
        }, $rows);
        return \html_writer::tag('h3', s($heading)) . \html_writer::table($table);
    }

    /**
     * "Serious" or "Minor", as the advisory has it.
     *
     * @param string|null $severity
     * @return string
     */
    private static function severity(?string $severity): string {
        return $severity ? ucfirst($severity) : '';
    }
}
