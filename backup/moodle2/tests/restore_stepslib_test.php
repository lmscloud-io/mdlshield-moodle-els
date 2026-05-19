<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace core_backup;

use backup;

/**
 * Tests for Moodle 2 restore steplib classes.
 *
 * @package core_backup
 * @copyright 2026 Raquel Ortega <raquel.ortega@moodle.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class restore_stepslib_test extends \advanced_testcase {
    /**
     * Setup to include all libraries.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
        require_once($CFG->dirroot . '/backup/moodle2/restore_stepslib.php');
        parent::setUpBeforeClass();
    }

    /**
     * Data provider for contenthash values - invalid hashes are skipped, valid hashes proceed to processing.
     *
     * @return array
     */
    public static function contenthash_provider(): array {
        return [
            'Invalid - path traversal' => ['../../../../../../../../../../../../etc/passwd', false],
            'Invalid - uppercase hex'  => ['DA39A3EE5E6B4B0D3255BFEF95601890AFD80709', false],
            'Invalid - too short'      => ['da39a3ee5e6b4b0d3255bfef95601890afd807', false],
            'Invalid - non-hex chars'  => ['zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz', false],
            'Valid - lowercase sha1'   => ['da39a3ee5e6b4b0d3255bfef95601890afd80709', true],
            'Empty - directory entry'  => ['', true],
        ];
    }

    /**
     * Test contenthash validation when restoring files.
     *
     * - Invalid contenthash values are rejected with a warning logged and processing stopped.
     * - Valid contenthash values allow processing to continue.
     *
     * @param string $hash The contenthash value to validate.
     * @param bool $isvalid Whether the hash is expected to pass validation.
     * @dataProvider contenthash_provider
     * @covers \restore_load_included_files::process_file
     */
    public function test_process_file_contenthash_validation(string $hash, bool $isvalid): void {
        $step = $this->getMockBuilder(\restore_load_included_files::class)
            ->setConstructorArgs(['test', null])
            ->onlyMethods(['log'])
            ->getMock();

        if ($isvalid) {
            // Valid hash: validation is skipped — no warning log should be emitted.
            // Processing may throw due to the missing restore context; absorb it since
            // only the log() assertion matters here.
            $step->expects($this->never())->method('log');
            try {
                $step->process_file(['contenthash' => $hash]);
            } catch (\Throwable $e) {
                // Absorb any exception caused by missing restore context after validation passes.
            }
        } else {
            // Invalid hash: a LOG_WARNING must be emitted before the early return.
            $step->expects($this->once())
                ->method('log')
                ->with($this->stringContains('Skipping file with invalid contenthash during restore'), backup::LOG_WARNING);
            $step->process_file(['contenthash' => $hash]);
        }
    }
}
