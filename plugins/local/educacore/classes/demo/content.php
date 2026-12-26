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

namespace local_educacore\demo;

/**
 * Sample content for a site that is shown to somebody: categories, courses with pictures, teachers and learners.
 *
 * Everything is remembered and can be taken away again. The people cannot log in.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class content {
    /** @var string Start of the id number of everything that is created here. */
    public const MARK = 'educa-demo-';

    /**
     * Whether the sample content is on the site.
     *
     * @return bool
     */
    public static function exists(): bool {
        return (bool) self::state();
    }

    /**
     * Creates the sample content. Does nothing when it is already there.
     *
     * @param string $lang Language of the texts, en or bs; every other language gets the English texts.
     * @return int[] Numbers of what is there: categories, courses, teachers and learners.
     */
    public static function install(string $lang): array {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/user/lib.php');
        require_once($CFG->libdir . '/enrollib.php');

        $state = self::state();
        if ($state) {
            return self::numbers($state);
        }
        $bosnian = $lang === 'bs';
        $t = fn(array $pair): string => $pair[$bosnian ? 1 : 0];
        $state = ['categories' => [], 'courses' => [], 'teachers' => [], 'learners' => []];

        foreach (self::people() as $i => [$first, $last, $teacher, $about]) {
            $user = (object) [
                'username' => 'demo.' . ($teacher ? 'teacher' : 'learner') . ($i + 1),
                // Nobody can log in as one of these people.
                'auth' => 'nologin',
                'password' => AUTH_PASSWORD_NOT_CACHED,
                'confirmed' => 1,
                'mnethostid' => $CFG->mnet_localhost_id,
                'firstname' => $first,
                'lastname' => $last,
                'email' => 'demo' . ($i + 1) . '@example.com',
                'idnumber' => self::MARK . 'u' . ($i + 1),
                'lang' => $bosnian && get_string_manager()->translation_exists('bs', false) ? 'bs' : $CFG->lang,
                'description' => $t($about),
                'descriptionformat' => FORMAT_HTML,
            ];
            $state[$teacher ? 'teachers' : 'learners'][] = (int) user_create_user($user, false, false);
        }

        $manual = enrol_get_plugin('manual');
        $roles = [
            'teachers' => (int) $DB->get_field('role', 'id', ['shortname' => 'editingteacher']),
            'learners' => (int) $DB->get_field('role', 'id', ['shortname' => 'student']),
        ];
        $sections = self::sections();
        $number = 0;
        foreach (self::catalogue() as $c => [$name, $description, $courses]) {
            // A category that stayed after an earlier removal, because it had got other courses, is used again.
            $kept = $DB->get_field('course_categories', 'id', ['idnumber' => self::MARK . 'cat' . ($c + 1)]);
            $category = $kept ? \core_course_category::get($kept, MUST_EXIST, true) : \core_course_category::create([
                'name' => $t($name),
                'idnumber' => self::MARK . 'cat' . ($c + 1),
                'description' => $t($description),
                'descriptionformat' => FORMAT_HTML,
            ]);
            $state['categories'][] = (int) $category->id;
            foreach ($courses as [$title, $summary, $picture]) {
                $number++;
                $course = create_course((object) [
                    'fullname' => $t($title),
                    'shortname' => 'DEMO-' . sprintf('%02d', $number),
                    'idnumber' => self::MARK . 'c' . sprintf('%02d', $number),
                    'category' => $category->id,
                    'summary' => '<p>' . $t($summary) . '</p>',
                    'summaryformat' => FORMAT_HTML,
                    'format' => 'topics',
                    'numsections' => count($sections),
                    'startdate' => usergetmidnight(time()),
                ]);
                $state['courses'][] = (int) $course->id;
                get_file_storage()->create_file_from_pathname([
                    'contextid' => \context_course::instance($course->id)->id,
                    'component' => 'course',
                    'filearea' => 'overviewfiles',
                    'itemid' => 0,
                    'filepath' => '/',
                    'filename' => $picture,
                ], __DIR__ . '/../../demo/' . $picture);
                foreach ($sections as $s => [$sectionname, $sectiontext]) {
                    $DB->set_field('course_sections', 'name', $t($sectionname), ['course' => $course->id, 'section' => $s + 1]);
                    $DB->set_field(
                        'course_sections',
                        'summary',
                        '<p>' . $t($sectiontext) . '</p>',
                        ['course' => $course->id, 'section' => $s + 1]
                    );
                }
                rebuild_course_cache($course->id, true);

                $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual'], '*', IGNORE_MULTIPLE);
                if ($manual && $instance) {
                    $teacher = $state['teachers'][$number % count($state['teachers'])];
                    $manual->enrol_user($instance, $teacher, $roles['teachers']);
                    foreach ($state['learners'] as $l => $learner) {
                        // Not everybody is in every course: the numbers on the cards differ.
                        if (($l + $number) % 3 !== 0) {
                            $manual->enrol_user($instance, $learner, $roles['learners']);
                        }
                    }
                }
            }
        }
        set_config('democontent', json_encode($state), 'local_educacore');
        return self::numbers($state);
    }

    /**
     * Takes the sample content away. A category that has got other courses or categories since stays.
     */
    public static function remove(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->dirroot . '/user/lib.php');

        $state = self::state();
        if (!$state) {
            return;
        }
        foreach ($state['courses'] as $id) {
            if ($DB->record_exists('course', ['id' => $id])) {
                delete_course($id, false);
            }
        }
        foreach ($state['categories'] as $id) {
            $category = \core_course_category::get($id, IGNORE_MISSING, true);
            if ($category && !$category->has_courses() && !$category->has_children()) {
                $category->delete_full(false);
            }
        }
        foreach (array_merge($state['teachers'], $state['learners']) as $id) {
            $user = $DB->get_record('user', ['id' => $id, 'deleted' => 0]);
            if ($user && strpos((string) $user->idnumber, self::MARK) === 0) {
                delete_user($user);
            }
        }
        unset_config('democontent', 'local_educacore');
    }

    /**
     * What was created: ids of the categories, courses, teachers and learners.
     *
     * @return array Empty when there is no sample content.
     */
    private static function state(): array {
        $state = json_decode((string) get_config('local_educacore', 'democontent'), true);
        return is_array($state) ? $state : [];
    }

    /**
     * How many there are of each kind.
     *
     * @param array $state Ids by kind.
     * @return int[]
     */
    private static function numbers(array $state): array {
        return array_map('count', $state);
    }

    /**
     * The people: first name, last name, whether a teacher, and some words about them in English and Bosnian.
     *
     * The names are made up.
     *
     * @return array
     */
    private static function people(): array {
        $learner = ['Learner of the sample courses.', 'Polaznik oglednih kurseva.'];
        return [
            ['Amra', 'Kovač', true, [
                'Teaches management and has led teams in retail and logistics for twelve years.',
                'Predaje menadžment i dvanaest godina je vodila timove u trgovini i logistici.',
            ]],
            ['Daniel', 'Meier', true, [
                'Teaches digital skills and builds reports for small companies.',
                'Predaje digitalne vještine i pravi izvještaje za male firme.',
            ]],
            ['Lejla', 'Marić', true, [
                'Teaches languages and communication, with a focus on speaking at work.',
                'Predaje jezike i komunikaciju, s težištem na govoru na poslu.',
            ]],
            ['Emir', 'Begić', false, $learner],
            ['Sara', 'Novak', false, $learner],
            ['Tarik', 'Hasić', false, $learner],
            ['Maja', 'Jurić', false, $learner],
            ['Adnan', 'Delić', false, $learner],
            ['Nina', 'Weber', false, $learner],
        ];
    }

    /**
     * The sections of every course: name and text, each in English and Bosnian.
     *
     * @return array
     */
    private static function sections(): array {
        return [
            [['Start here', 'Počnite ovdje'], [
                'What you will be able to do at the end, how the course runs and where to ask.',
                'Šta ćete znati na kraju, kako kurs teče i gdje možete pitati.',
            ]],
            [['The basics', 'Osnove'], [
                'The ideas the rest of the course builds on, each with a short example.',
                'Pojmovi na kojima počiva ostatak kursa, svaki s kratkim primjerom.',
            ]],
            [['Practice', 'Vježba'], [
                'Tasks taken from everyday work. You hand in your answer and get a comment.',
                'Zadaci iz svakodnevnog rada. Predate rješenje i dobijete komentar.',
            ]],
            [['Final task', 'Završni zadatak'], [
                'One larger piece of work that brings the parts together.',
                'Jedan veći rad koji povezuje sve dijelove.',
            ]],
        ];
    }

    /**
     * Categories with their courses: name, description, and for each course title, summary and picture.
     *
     * Texts are pairs of English and Bosnian. A picture is the name of a file in the folder demo.
     *
     * @return array
     */
    private static function catalogue(): array {
        return [
            [
                ['Business and management', 'Poslovanje i menadžment'],
                [
                    'Leading people, planning work and keeping an eye on the numbers.',
                    'Vođenje ljudi, planiranje rada i praćenje brojki.',
                ],
                [
                    [
                        ['Leading a small team', 'Vođenje malog tima'],
                        [
                            'From the first one-to-one talk to a weekly rhythm that the team keeps without being reminded.',
                            'Od prvog razgovora u četiri oka do sedmičnog ritma koji tim drži bez podsjećanja.',
                        ],
                        'meeting.jpg',
                    ],
                    [
                        ['Project planning step by step', 'Planiranje projekta korak po korak'],
                        [
                            'Goals, tasks, dates and risks on one page that everybody understands.',
                            'Ciljevi, zadaci, rokovi i rizici na jednoj stranici koju svako razumije.',
                        ],
                        'desk.jpg',
                    ],
                    [
                        ['Finance for people who are not accountants', 'Finansije za one koji nisu računovođe'],
                        [
                            'Reading a profit and loss statement, a budget and a cash plan without fear.',
                            'Čitanje bilansa uspjeha, budžeta i plana gotovine bez straha.',
                        ],
                        'pencil.jpg',
                    ],
                ],
            ],
            [
                ['Digital skills', 'Digitalne vještine'],
                [
                    'Tools for everyday work with data, texts and the web.',
                    'Alati za svakodnevni rad s podacima, tekstovima i webom.',
                ],
                [
                    [
                        ['Spreadsheets for everyday work', 'Tabele za svakodnevni posao'],
                        [
                            'Formulas, filters and pivot tables on examples from sales and stock.',
                            'Formule, filteri i izvedene tabele na primjerima iz prodaje i skladišta.',
                        ],
                        'typing.jpg',
                    ],
                    [
                        ['Data you can show', 'Podaci koje možete pokazati'],
                        [
                            'Choosing the right chart and telling in one sentence what it says.',
                            'Izbor pravog grafikona i jedna rečenica koja kaže šta on pokazuje.',
                        ],
                        'classroom.jpg',
                    ],
                    [
                        ['Safe on the internet at work', 'Sigurno na internetu na poslu'],
                        [
                            'Passwords, suspicious messages and what to do when something has gone wrong.',
                            'Lozinke, sumnjive poruke i šta uraditi kad nešto krene po zlu.',
                        ],
                        'stairs.jpg',
                    ],
                ],
            ],
            [
                ['Languages and communication', 'Jezici i komunikacija'],
                ['Speaking and writing so that others understand at once.', 'Govor i pisanje koje drugi razumiju iz prve.'],
                [
                    [
                        ['Business English: meetings', 'Poslovni engleski: sastanci'],
                        [
                            'Opening a meeting, disagreeing politely and closing with clear next steps.',
                            'Otvaranje sastanka, uljudno neslaganje i završetak s jasnim sljedećim koracima.',
                        ],
                        'group.jpg',
                    ],
                    [
                        ['Writing that gets read', 'Pisanje koje se čita'],
                        [
                            'Short messages, reports and offers with the main point in the first line.',
                            'Kratke poruke, izvještaji i ponude s glavnom mišlju u prvom redu.',
                        ],
                        'library.jpg',
                    ],
                    [
                        ['Presenting without notes', 'Prezentacija bez bilješki'],
                        [
                            'Building a talk of ten minutes and holding it in front of a camera and a room.',
                            'Priprema izlaganja od deset minuta i nastup pred kamerom i pred publikom.',
                        ],
                        'facade.jpg',
                    ],
                ],
            ],
            [
                ['Health and wellbeing', 'Zdravlje i dobrobit'],
                [
                    'Small habits for the body and the head, at work and at home.',
                    'Male navike za tijelo i glavu, na poslu i kod kuće.',
                ],
                [
                    [
                        ['A healthy back at the desk', 'Zdrava leđa za radnim stolom'],
                        [
                            'Setting up the desk and five exercises that fit into a working day.',
                            'Podešavanje radnog mjesta i pet vježbi koje stanu u radni dan.',
                        ],
                        'shelves.jpg',
                    ],
                    [
                        ['Stress under control', 'Stres pod kontrolom'],
                        [
                            'Noticing the signs early and three methods that work within minutes.',
                            'Rano prepoznavanje znakova i tri metode koje djeluju za nekoliko minuta.',
                        ],
                        'group.jpg',
                    ],
                    [
                        ['First aid basics', 'Osnove prve pomoći'],
                        [
                            'What to do in the first minutes, until help arrives.',
                            'Šta uraditi u prvim minutama, dok pomoć ne stigne.',
                        ],
                        'classroom.jpg',
                    ],
                ],
            ],
        ];
    }
}
