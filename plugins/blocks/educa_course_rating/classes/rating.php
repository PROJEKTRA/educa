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

namespace block_educa_course_rating;

/**
 * Ratings of courses.
 *
 * @package    block_educa_course_rating
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rating {
    /** @var string Table of the ratings. */
    const TABLE = 'block_educa_course_rating';

    /**
     * Stores the rating of a user, replacing an earlier one.
     *
     * @param int $courseid Course id.
     * @param int $userid User id.
     * @param int $value Rating from 1 to 5.
     */
    public static function save(int $courseid, int $userid, int $value): void {
        global $DB;

        if ($value < 1 || $value > 5) {
            throw new \invalid_parameter_exception('The rating must be from 1 to 5');
        }
        $now = time();
        $existing = $DB->get_record(self::TABLE, ['courseid' => $courseid, 'userid' => $userid]);
        if ($existing) {
            $existing->rating = $value;
            $existing->timemodified = $now;
            $DB->update_record(self::TABLE, $existing);
            return;
        }
        self::insert($courseid, $userid, $value, $now);
    }

    /**
     * Stores a first rating. When a parallel request of the same user stored one in the meantime, the latest value wins.
     *
     * @param int $courseid Course id.
     * @param int $userid User id.
     * @param int $value Rating from 1 to 5.
     * @param int $now Time of the rating.
     */
    private static function insert(int $courseid, int $userid, int $value, int $now): void {
        global $DB;

        try {
            $DB->insert_record(self::TABLE, (object) [
                'courseid' => $courseid,
                'userid' => $userid,
                'rating' => $value,
                'timecreated' => $now,
                'timemodified' => $now,
            ]);
        } catch (\dml_write_exception $exception) {
            $DB->set_field(self::TABLE, 'rating', $value, ['courseid' => $courseid, 'userid' => $userid]);
            $DB->set_field(self::TABLE, 'timemodified', $now, ['courseid' => $courseid, 'userid' => $userid]);
        }
    }

    /**
     * The rating of a user, or 0.
     *
     * @param int $courseid Course id.
     * @param int $userid User id.
     * @return int
     */
    public static function user_rating(int $courseid, int $userid): int {
        global $DB;

        return (int) $DB->get_field(self::TABLE, 'rating', ['courseid' => $courseid, 'userid' => $userid]);
    }

    /**
     * Average, count and distribution of the ratings of a course.
     *
     * @param int $courseid Course id.
     * @return array With average (one decimal), count and distribution (stars, number, percent), five stars first.
     */
    public static function summary(int $courseid): array {
        global $DB;

        $counts = array_fill(1, 5, 0);
        $records = $DB->get_records_sql(
            'SELECT rating, COUNT(1) AS total FROM {' . self::TABLE . '} WHERE courseid = :courseid GROUP BY rating',
            ['courseid' => $courseid]
        );
        foreach ($records as $record) {
            $counts[(int) $record->rating] = (int) $record->total;
        }
        $count = array_sum($counts);
        $sum = 0;
        foreach ($counts as $stars => $number) {
            $sum += $stars * $number;
        }
        $distribution = [];
        for ($stars = 5; $stars >= 1; $stars--) {
            $percent = $count ? (int) round(100 * $counts[$stars] / $count) : 0;
            $distribution[] = ['stars' => $stars, 'number' => $counts[$stars], 'percent' => $percent];
        }
        return [
            'average' => $count ? number_format($sum / $count, 1) : '0.0',
            'count' => $count,
            'distribution' => $distribution,
        ];
    }
}
