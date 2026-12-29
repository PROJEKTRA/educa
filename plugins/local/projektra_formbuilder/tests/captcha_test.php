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
