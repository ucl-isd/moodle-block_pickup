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

namespace block_pickup\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_single_structure;
use core_external\external_multiple_structure;

/**
 * Class get_courses_progress
 *
 * @package    block_pickup
 * @copyright  2026 UCL {@link https://www.ucl.ac.uk}
 * @author     Mark Sharp <mark.sharp@ucl.ac.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_courses_progress extends external_api {
    /**
     * Parameters for this webservice function.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseids' => new external_multiple_structure(
                new external_value(PARAM_INT, 'the course id'),
                VALUE_REQUIRED
            ),
        ]);
    }

    /**
     * Get the users progress for the course
     *
     * @param int[] $courseids
     * @return array
     */
    public static function execute(array $courseids): array {
        global $USER;
        // Clean params.
        ['courseids' => $courseids] =
            self::validate_parameters(
                self::execute_parameters(),
                ['courseids' => $courseids]
            );

        $results = [];
        foreach ($courseids as $courseid) {
            $course = get_course($courseid);
            $context = \context_course::instance($courseid);
            self::validate_context($context);
            $total = 0;
            $completed = 0;
            if ($progress = self::get_course_progress_data($course, $USER->id)) {
                $total = $progress->count;
                $completed = $progress->totalcompleted;
            }

                $results[] = ['courseid' => $courseid, 'total' => $total, 'completed' => $completed];
        }

        return $results;
    }

    /**
     * Return structure for this webservice function.
     *
     * @return external_multiple_structure
     */
    public static function execute_returns(): external_multiple_structure {
        return new external_multiple_structure(
            new external_single_structure([
                'courseid' => new external_value(PARAM_INT, 'Course ID'),
                'total' => new external_value(PARAM_INT, 'Number of activities with completion'),
                'completed' => new external_value(PARAM_INT, 'Number of completed activities'),
            ])
        );
    }

    /**
     * Function copied from progress::get_course_progress_percentage
     * Edited to return total + completed instead of percentage
     *
     * @param \stdClass $course
     * @param int $userid
     * @return \stdClass|null
     */
    private static function get_course_progress_data(\stdClass $course, int $userid = 0): ?\stdClass {
        global $USER;

        // Make sure we continue with a valid userid.
        if (empty($userid)) {
            $userid = $USER->id;
        }

        $completion = new \completion_info($course);

        // First, let's make sure completion is enabled.
        if (!$completion->is_enabled()) {
            return null;
        }

        if (!$completion->is_tracked_user($userid)) {
            return null;
        }

        // Get the number of modules that support completion.
        $modules = $completion->get_user_activities_with_completion($userid);
        $count = count($modules);
        if (!$count) {
            return null;
        }

        // Get the number of modules that have been completed.
        $totalcompleted = $completion->count_modules_completed($userid, array_keys($modules));

        return (object) ['count' => $count, 'totalcompleted' => $totalcompleted];
    }
}
