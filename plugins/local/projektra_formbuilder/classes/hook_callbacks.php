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

namespace local_projektra_formbuilder;

/**
 * What the chosen check does on every request: it takes the place of Moodle's own reCAPTCHA and guards logging in.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Before Moodle handles the request: a login without a good answer goes back to the login page, so that the
     * password is not even tested.
     *
     * @param \core\hook\after_config $hook The hook.
     */
    public static function after_config(\core\hook\after_config $hook): void {
        global $CFG, $SCRIPT, $SESSION;

        if (CLI_SCRIPT || during_initial_install() || !empty($CFG->upgraderunning)) {
            return;
        }
        captcha::replace_moodle((string) $SCRIPT);
        if ($SCRIPT !== '/login/index.php' || !isset($_POST['username']) || !is_string($_POST['username'])) {
            return;
        }
        if (!captcha::login_passes($_POST['username'])) {
            $SESSION->loginerrormsg = get_string('error_captcha', 'local_projektra_formbuilder');
            redirect(get_login_url());
        }
    }

    /**
     * Gives every page of a visitor the box for its forms of logging in.
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook The hook.
     */
    public static function before_top_of_body(\core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }
        $hook->add_html(captcha::login_template());
    }
}
