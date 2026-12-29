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
 * The check "are you a person" of an outside service, chosen by the administrator. Without a choice, or without both
 * keys, nothing of it is drawn and nothing is asked: the forms keep their hidden trap field and their hourly limit.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class captcha {
    /** @var array The services: script of the widget, class of its box, field of its answer, address of the check. */
    const SERVICES = [
        'recaptcha' => [
            'script' => 'https://www.google.com/recaptcha/api.js',
            'class' => 'g-recaptcha',
            'field' => 'g-recaptcha-response',
            'verify' => 'https://www.google.com/recaptcha/api/siteverify',
        ],
        'hcaptcha' => [
            'script' => 'https://js.hcaptcha.com/1/api.js',
            'class' => 'h-captcha',
            'field' => 'h-captcha-response',
            'verify' => 'https://api.hcaptcha.com/siteverify',
        ],
        'turnstile' => [
            'script' => 'https://challenges.cloudflare.com/turnstile/v0/api.js',
            'class' => 'cf-turnstile',
            'field' => 'cf-turnstile-response',
            'verify' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        ],
    ];

    /**
     * The chosen service with its keys, or null when none is chosen or a key is missing. Google reCAPTCHA falls back
     * to the keys of Moodle's own reCAPTCHA setting.
     *
     * @return array|null Name, the values of SERVICES, "sitekey" and "secret".
     */
    public static function service(): ?array {
        global $CFG;

        $name = (string) get_config('local_projektra_formbuilder', 'captcha');
        if (!isset(self::SERVICES[$name])) {
            return null;
        }
        $sitekey = trim((string) get_config('local_projektra_formbuilder', 'captchasitekey'));
        $secret = trim((string) get_config('local_projektra_formbuilder', 'captchasecret'));
        if ($name === 'recaptcha' && ($sitekey === '' || $secret === '')) {
            $sitekey = trim((string) ($CFG->recaptchapublickey ?? ''));
            $secret = trim((string) ($CFG->recaptchaprivatekey ?? ''));
        }
        if ($sitekey === '' || $secret === '') {
            return null;
        }
        return ['name' => $name, 'sitekey' => $sitekey, 'secret' => $secret] + self::SERVICES[$name];
    }

    /**
     * Whether the person of this request is asked. A logged-in user is known to the site and is not.
     *
     * @return bool
     */
    public static function asked(): bool {
        return self::service() !== null && !(isloggedin() && !isguestuser());
    }

    /**
     * The box of the widget for a form. The script of the service is fetched only when the visitor starts to use the
     * form, so that a page with a form calls no outside server by itself.
     *
     * @return string Markup; empty when nobody is asked.
     */
    public static function widget(): string {
        global $PAGE;

        if (!self::asked()) {
            return '';
        }
        $service = self::service();
        $script = json_encode($service['script'], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
        $PAGE->requires->js_amd_inline("(function() {
            var loaded = false;
            var load = function() {
                if (loaded) {
                    return;
                }
                loaded = true;
                var script = document.createElement('script');
                script.src = {$script};
                script.async = true;
                document.head.appendChild(script);
            };
            document.querySelectorAll('[data-projektra-captcha]').forEach(function(box) {
                var form = box.closest('form');
                if (form) {
                    form.addEventListener('focusin', load, {once: true});
                    form.addEventListener('pointerdown', load, {once: true});
                }
            });
        })();");
        $box = \html_writer::div('', $service['class'], ['data-sitekey' => $service['sitekey']]);
        return \html_writer::div($box, 'projektra-captcha', ['data-projektra-captcha' => $service['name']]);
    }

    /**
     * Whether the request carries an answer that the service accepts. True when nobody is asked.
     *
     * @return bool
     */
    public static function request_passes(): bool {
        if (!self::asked()) {
            return true;
        }
        $service = self::service();
        return self::verify($service, optional_param($service['field'], '', PARAM_RAW_TRIMMED), getremoteaddr());
    }

    /**
     * Asks the service whether an answer is good. Anything but a clear yes is a no, also when the service cannot be
     * reached.
     *
     * @param array $service The service, as service() gives it.
     * @param string $answer The answer of the widget.
     * @param string|null $address Address of the visitor.
     * @param callable|null $post For tests: takes the address of the check and the fields, returns the reply.
     * @return bool
     */
    public static function verify(array $service, string $answer, ?string $address = null, ?callable $post = null): bool {
        global $CFG;

        if ($answer === '' || strlen($answer) > 4096) {
            return false;
        }
        $fields = ['secret' => $service['secret'], 'response' => $answer];
        if ($address) {
            $fields['remoteip'] = $address;
        }
        if ($post === null) {
            require_once($CFG->libdir . '/filelib.php');
            $post = function (string $url, array $fields): string {
                $curl = new \curl();
                $options = ['CURLOPT_TIMEOUT' => 10, 'CURLOPT_CONNECTTIMEOUT' => 5];
                return (string) $curl->post($url, http_build_query($fields, '', '&'), $options);
            };
        }
        $reply = json_decode((string) $post($service['verify'], $fields), true);
        return is_array($reply) && ($reply['success'] ?? false) === true;
    }
}
