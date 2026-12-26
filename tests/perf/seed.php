<?php
// Only for the load test and the ZAP scan in CI: a front page with the Educa theme, courses and blocks.
// Run from the Moodle folder of a throwaway site: php tests/perf/seed.php

define('CLI_SCRIPT', true);
require(getcwd() . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');

\core\session\manager::set_user(get_admin());
set_config('theme', 'educa');
set_config('defaulthomepage', 0);
set_config('forcelogin', 0);
set_config('enablemyhome', 1);

$courses = [];
for ($i = 1; $i <= 12; $i++) {
    $courses[] = (int) create_course((object) [
        'fullname' => "Load test course {$i}",
        'shortname' => "load{$i}",
        'category' => 1,
        'summary' => 'A course with short lessons, exercises and a final project.',
        'summaryformat' => FORMAT_HTML,
    ])->id;
}

$blocks = ['educa_hero_1', 'educa_course_grid', 'educa_featuredcourses', 'educa_course_categories', 'educa_featured_teacher',
    'educa_accordion', 'educa_blog_recent', 'educa_users', 'educa_features', 'educa_simple_counters', 'educa_form'];
$form = \local_projektra_formbuilder\manager::create_form('Contact', "text|name|Name|1\nemail|email|Email|1");
$config = ['title' => 'Load test', 'courses' => $courses, 'slidesnumber' => 3, 'form' => $form];
for ($i = 1; $i <= 3; $i++) {
    $config["title{$i}"] = "Item {$i}";
    $config["text{$i}"] = ['text' => '<p>Text</p>', 'format' => FORMAT_HTML];
}
$context = context_system::instance();
foreach ($blocks as $weight => $name) {
    $id = $DB->insert_record('block_instances', (object) [
        'blockname' => $name,
        'parentcontextid' => $context->id,
        // The front page is a context below the system, where the blocks are placed.
        'showinsubcontexts' => 1,
        'requiredbytheme' => 0,
        'pagetypepattern' => 'site-index',
        'defaultregion' => 'fullwidth-top',
        'defaultweight' => $weight,
        'configdata' => base64_encode(serialize((object) $config)),
        'timecreated' => time(),
        'timemodified' => time(),
    ]);
    context_block::instance($id);
}
purge_all_caches();
echo count($blocks) . " blocks and " . count($courses) . " courses added\n";
