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
 * Tests of the check of an outside service. The service itself is never called: its reply is given by the test.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_projektra_formbuilder\captcha
 */
final class captcha_test extends \advanced_testcase {
    /**
     * Without a choice, with an unknown choice or without both keys nobody is asked and every request passes.
     */
    public function test_nothing_is_asked_without_a_complete_choice(): void {
        $this->resetAfterTest();

        $this->assertNull(captcha::service());
        $this->assertSame('', captcha::widget());
        $this->assertTrue(captcha::request_passes());

        set_config('captcha', 'hcaptcha', 'local_projektra_formbuilder');
        set_config('captchasitekey', 'site-key', 'local_projektra_formbuilder');
        $this->assertNull(captcha::service());

        set_config('captchasecret', 'secret-key', 'local_projektra_formbuilder');
        set_config('captcha', 'something', 'local_projektra_formbuilder');
        $this->assertNull(captcha::service());
        $this->assertTrue(captcha::request_passes());
    }

    /**
     * A visitor gets the box of the chosen service with the public key and never the secret; a logged-in user is
     * not asked; a request of a visitor without an answer does not pass.
     *
     * @dataProvider services
     * @param string $name Name of the service.
     * @param string $class Class of its box.
     */
    public function test_visitors_are_asked(string $name, string $class): void {
        $this->resetAfterTest();
        set_config('captcha', $name, 'local_projektra_formbuilder');
        set_config('captchasitekey', 'site"key', 'local_projektra_formbuilder');
        set_config('captchasecret', 'secret-key', 'local_projektra_formbuilder');

        $html = captcha::widget();
        $this->assertStringContainsString('class="' . $class . '"', $html);
        $this->assertStringContainsString('data-sitekey="site&quot;key"', $html);
        $this->assertStringNotContainsString('secret-key', $html);
        $this->assertFalse(captcha::request_passes());

        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', captcha::widget());
        $this->assertTrue(captcha::request_passes());

        $this->setGuestUser();
        $this->assertFalse(captcha::request_passes());
    }

    /**
     * The services.
     *
     * @return array
     */
    public static function services(): array {
        return [
            'reCAPTCHA' => ['recaptcha', 'g-recaptcha'],
            'hCaptcha' => ['hcaptcha', 'h-captcha'],
            'Turnstile' => ['turnstile', 'cf-turnstile'],
            'Friendly Captcha' => ['friendlycaptcha', 'frc-captcha'],
            'CaptchaFox' => ['captchafox', 'captchafox'],
        ];
    }

    /**
     * Google reCAPTCHA without keys of its own takes the keys of Moodle's reCAPTCHA setting; the others do not.
     */
    public function test_recaptcha_falls_back_to_the_keys_of_moodle(): void {
        global $CFG;
        $this->resetAfterTest();
        $CFG->recaptchapublickey = 'moodle-public';
        $CFG->recaptchaprivatekey = 'moodle-private';

        set_config('captcha', 'recaptcha', 'local_projektra_formbuilder');
        $this->assertSame('moodle-public', captcha::service()['sitekey']);
        $this->assertSame('moodle-private', captcha::service()['secret']);

        set_config('captcha', 'turnstile', 'local_projektra_formbuilder');
        $this->assertNull(captcha::service());
    }

    /**
     * Only a clear yes of the service passes: the secret, the answer and the address are sent to the address of the
     * chosen service, and an empty answer, a no, a reply that is no JSON or a service that cannot be reached fail.
     */
    public function test_only_a_clear_yes_passes(): void {
        $this->resetAfterTest();
        set_config('captcha', 'hcaptcha', 'local_projektra_formbuilder');
        set_config('captchasitekey', 'site-key', 'local_projektra_formbuilder');
        set_config('captchasecret', 'secret-key', 'local_projektra_formbuilder');
        $service = captcha::service();

        $sent = [];
        $reply = '{"success": true}';
        $post = function (string $url, array $fields) use (&$sent, &$reply): string {
            $sent[] = [$url, $fields];
            return $reply;
        };
        $this->assertTrue(captcha::verify($service, 'answer', '192.0.2.7', $post));
        $expected = ['secret' => 'secret-key', 'response' => 'answer', 'remoteip' => '192.0.2.7'];
        $this->assertSame([['https://api.hcaptcha.com/siteverify', $expected]], $sent);

        $this->assertFalse(captcha::verify($service, '', '192.0.2.7', $post));
        $this->assertFalse(captcha::verify($service, str_repeat('a', 5000), '192.0.2.7', $post));
        $this->assertCount(1, $sent);

        foreach (['{"success": false}', '{"success": "true"}', '', 'not json', '[]'] as $reply) {
            $this->assertFalse(captcha::verify($service, 'answer', null, $post), $reply);
        }
    }

    /**
     * A service that takes its key in a header gets no secret in the fields, and every service gets the address of
     * the visitor under its own name or not at all.
     */
    public function test_services_are_asked_in_their_own_way(): void {
        $this->resetAfterTest();
        set_config('captchasitekey', 'site-key', 'local_projektra_formbuilder');
        set_config('captchasecret', 'secret-key', 'local_projektra_formbuilder');
        $sent = [];
        $post = function (string $url, array $fields, array $headers) use (&$sent): string {
            $sent = [$url, $fields, $headers];
            return '{"success": true}';
        };

        set_config('captcha', 'friendlycaptcha', 'local_projektra_formbuilder');
        $this->assertTrue(captcha::verify(captcha::service(), 'answer', '192.0.2.7', $post));
        $this->assertSame([
            'https://global.frcapi.com/api/v2/captcha/siteverify',
            ['response' => 'answer', 'sitekey' => 'site-key'],
            ['X-API-Key: secret-key'],
        ], $sent);

        set_config('captcha', 'captchafox', 'local_projektra_formbuilder');
        $this->assertTrue(captcha::verify(captcha::service(), 'answer', '192.0.2.7', $post));
        $expected = ['secret' => 'secret-key', 'response' => 'answer', 'remoteIp' => '192.0.2.7'];
        $this->assertSame(['https://api.captchafox.com/siteverify', $expected, []], $sent);
    }

    /**
     * The site's own check needs no keys. Only a task of this site that is still good, with a number that fits, is
     * an answer, and only once.
     */
    public function test_own_check(): void {
        $this->resetAfterTest();
        set_config('captcha', 'builtin', 'local_projektra_formbuilder');

        $html = captcha::widget();
        $this->assertStringContainsString('name="projektra-captcha-response"', $html);
        $this->assertMatchesRegularExpression('/data-task="[A-Za-z0-9]{16}\.\d+\.[0-9a-f]{32}"/', $html);
        $this->assertFalse(captcha::request_passes());

        $solve = function (string $task): string {
            for ($number = 0;; $number++) {
                if (hexdec(substr(hash('sha256', $task . '.' . $number), 0, 8)) >> (32 - captcha::BITS) === 0) {
                    return $task . '.' . $number;
                }
            }
        };
        $task = captcha::task();
        $answer = $solve($task);
        $this->assertFalse(captcha::solved($task . '.' . ((int) substr(strrchr($answer, '.'), 1) + 1)));
        $this->assertTrue(captcha::solved($answer));
        $this->assertFalse(captcha::solved($answer), 'An answer counts once.');

        $this->assertFalse(captcha::solved($solve(captcha::task(time() - 1))), 'A task that is too old.');
        $forged = 'abcdefghij012345.' . (time() + 60) . '.' . str_repeat('0', 32);
        $this->assertFalse(captcha::solved($solve($forged)), 'A task that this site has not given.');
        $this->assertFalse(captcha::solved(''));
        $this->assertFalse(captcha::solved('something'));

        $_POST['projektra-captcha-response'] = $solve(captcha::task());
        $this->assertTrue(captcha::request_passes());
        unset($_POST['projektra-captcha-response']);
    }

    /**
     * Logging in is guarded only on request. The guest account is not asked, and Moodle's own reCAPTCHA is hidden
     * from Moodle for the request without a change of its settings.
     */
    public function test_logging_in(): void {
        global $CFG;
        $this->resetAfterTest();
        $CFG->recaptchapublickey = 'moodle-public';
        $CFG->recaptchaprivatekey = 'moodle-private';
        $CFG->enableloginrecaptcha = true;
        $CFG->enableforgotpasswordrecaptcha = true;
        set_config('captcha', 'recaptcha', 'local_projektra_formbuilder');

        $this->assertFalse(captcha::guards_login());
        $this->assertTrue(captcha::login_passes('someone'));
        $this->assertSame('', captcha::login_template());
        captcha::replace_moodle('/login/index.php');
        $this->assertTrue($CFG->enableloginrecaptcha);
        $this->assertTrue($CFG->enableforgotpasswordrecaptcha);

        set_config('captchalogin', 1, 'local_projektra_formbuilder');
        $this->assertFalse(captcha::login_passes('someone'));
        $this->assertTrue(captcha::login_passes(' Guest '));
        $this->assertStringContainsString('<template data-projektra-captcha-login', captcha::login_template());
        captcha::replace_moodle('/login/index.php');
        $this->assertFalse($CFG->enableloginrecaptcha);
        $this->assertTrue($CFG->enableforgotpasswordrecaptcha);

        set_config('captchasite', 1, 'local_projektra_formbuilder');
        captcha::replace_moodle('/login/forgot_password.php');
        $this->assertFalse($CFG->enableforgotpasswordrecaptcha);
        $this->assertSame('moodle-public', $CFG->recaptchapublickey);
        captcha::replace_moodle('/login/signup.php');
        $this->assertSame('', $CFG->recaptchapublickey);
        $this->assertSame('moodle-public', captcha::service()['sitekey'], 'The check itself still has the keys.');

        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', captcha::login_template());
    }

    /**
     * The forms of signing up and of a forgotten password are guarded only when the administrator asks for it.
     */
    public function test_forms_of_moodle_are_guarded_on_request(): void {
        global $CFG;
        require_once($CFG->dirroot . '/local/projektra_formbuilder/lib.php');
        $this->resetAfterTest();
        set_config('captcha', 'turnstile', 'local_projektra_formbuilder');
        set_config('captchasitekey', 'site-key', 'local_projektra_formbuilder');
        set_config('captchasecret', 'secret-key', 'local_projektra_formbuilder');

        $this->assertSame([], local_projektra_formbuilder_validate_extend_signup_form([]));
        $this->assertSame([], local_projektra_formbuilder_validate_extend_forgot_password_form([]));

        set_config('captchasite', 1, 'local_projektra_formbuilder');
        $this->assertArrayHasKey('projektracaptcha', local_projektra_formbuilder_validate_extend_signup_form([]));
        $this->assertArrayHasKey('projektracaptcha', local_projektra_formbuilder_validate_extend_forgot_password_form([]));
    }
}
