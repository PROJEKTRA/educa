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
 * The check "are you a person", chosen by the administrator: the site's own calculation or an outside service. Without
 * a choice, or without both keys of a service, nothing of it is drawn and nothing is asked: the forms keep their hidden
 * trap field and their hourly limit.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class captcha {
    /**
     * @var array The services: script of the widget, class of its box, field of its answer, address of the check.
     * Where a service differs from the others: "module" for a script that is a module, "header" for the header that
     * carries the secret key instead of a field, "address" for the name of the field with the address of the visitor
     * (empty: the service takes none), "sendkey" when the public key is sent along.
     */
    const SERVICES = [
        // The site's own check: the browser of the visitor does a calculation. No outside server, no keys.
        'builtin' => [
            'script' => '',
            'class' => 'projektra-captcha-work',
            'field' => 'projektra-captcha-response',
            'verify' => '',
        ],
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
        'friendlycaptcha' => [
            'script' => 'https://cdn.jsdelivr.net/npm/@friendlycaptcha/sdk@1.1.5/site.min.js',
            'module' => true,
            'class' => 'frc-captcha',
            'field' => 'frc-captcha-response',
            'verify' => 'https://global.frcapi.com/api/v2/captcha/siteverify',
            'header' => 'X-API-Key',
            'address' => '',
            'sendkey' => true,
        ],
        'captchafox' => [
            'script' => 'https://cdn.captchafox.com/api.js',
            'class' => 'captchafox',
            'field' => 'cf-captcha-response',
            'verify' => 'https://api.captchafox.com/siteverify',
            'address' => 'remoteIp',
        ],
    ];

    /** @var int The site's own check: how many bits of the hash must be zero. Every bit doubles the work. */
    const BITS = 17;

    /** @var int The site's own check: for how many seconds a task stays good. */
    const LIFETIME = 3600;

    /** @var array|null The keys of Moodle's own reCAPTCHA, kept when they are hidden from Moodle for a request. */
    protected static $moodlekeys = null;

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
        if ($name === 'builtin') {
            return ['name' => $name, 'sitekey' => '', 'secret' => ''] + self::SERVICES[$name];
        }
        $sitekey = trim((string) get_config('local_projektra_formbuilder', 'captchasitekey'));
        $secret = trim((string) get_config('local_projektra_formbuilder', 'captchasecret'));
        if ($name === 'recaptcha' && ($sitekey === '' || $secret === '')) {
            $hidden = self::$moodlekeys ?? ['', ''];
            $sitekey = trim((string) (($CFG->recaptchapublickey ?? '') ?: $hidden[0]));
            $secret = trim((string) (($CFG->recaptchaprivatekey ?? '') ?: $hidden[1]));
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
        self::script($service);
        return self::box($service);
    }

    /**
     * The box for the forms of logging in. The script places it in every such form of the page: the login page of
     * any theme, the login window of the Educa theme and the login block.
     *
     * @return string Markup; empty when logging in is not guarded or nobody is asked.
     */
    public static function login_template(): string {
        if (!self::guards_login() || !self::asked()) {
            return '';
        }
        $service = self::service();
        self::script($service);
        $box = \html_writer::div(self::box($service), 'mb-3');
        return \html_writer::tag('template', $box, ['data-projektra-captcha-login' => 1]);
    }

    /**
     * Whether logging in is guarded: a complete choice and the setting of the administrator.
     *
     * @return bool
     */
    public static function guards_login(): bool {
        return self::service() !== null && !empty(get_config('local_projektra_formbuilder', 'captchalogin'));
    }

    /**
     * Whether the request of a login passes. The guest account has no secret and is not asked.
     *
     * @param string $username The name that was sent.
     * @return bool
     */
    public static function login_passes(string $username): bool {
        if (!self::guards_login() || \core_text::strtolower(trim($username)) === 'guest') {
            return true;
        }
        return self::request_passes();
    }

    /**
     * Hides Moodle's own reCAPTCHA from Moodle for this request where the chosen check takes its place, so that
     * nobody is asked twice. Nothing is stored: the settings of Moodle stay as the administrator has set them.
     *
     * @param string $script The script of the request, as "/login/signup.php".
     */
    public static function replace_moodle(string $script): void {
        global $CFG;

        if (self::service() === null) {
            return;
        }
        if (self::guards_login()) {
            $CFG->enableloginrecaptcha = false;
        }
        if (!empty(get_config('local_projektra_formbuilder', 'captchasite'))) {
            $CFG->enableforgotpasswordrecaptcha = false;
            if ($script === '/login/signup.php' && !empty($CFG->recaptchapublickey)) {
                // Signing up asks the way of logging in, not a setting: without the keys Moodle draws no reCAPTCHA.
                self::$moodlekeys = [$CFG->recaptchapublickey ?? '', $CFG->recaptchaprivatekey ?? ''];
                $CFG->recaptchapublickey = '';
                $CFG->recaptchaprivatekey = '';
            }
        }
    }

    /**
     * The box of the widget.
     *
     * @param array $service The service, as service() gives it.
     * @return string Markup.
     */
    protected static function box(array $service): string {
        if ($service['name'] === 'builtin') {
            $s = fn(string $key) => get_string($key, 'local_projektra_formbuilder');
            $box = \html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $service['field'], 'value' => '']);
            $box .= \html_writer::span('', 'projektra-captcha-work__state', ['role' => 'status']);
            $attributes = [
                'data-task' => self::task(),
                'data-bits' => self::BITS,
                'data-working' => $s('captcha_working'),
                'data-done' => $s('captcha_done'),
            ];
            $box = \html_writer::div($box, $service['class'], $attributes);
        } else {
            $box = \html_writer::div('', $service['class'], ['data-sitekey' => $service['sitekey']]);
        }
        return \html_writer::div($box, 'projektra-captcha', ['data-projektra-captcha' => $service['name']]);
    }

    /**
     * The script of the widgets, once per page. The script of an outside service is fetched, and the calculation of
     * the site's own check is started, only when the visitor starts to use the form, so that a page with a form calls
     * no outside server and does no work by itself.
     *
     * @param array $service The service, as service() gives it.
     */
    protected static function script(array $service): void {
        global $PAGE;

        $script = json_encode($service['script'], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
        $type = empty($service['module']) ? 'text/javascript' : 'module';
        $PAGE->requires->js_amd_inline("(function() {
            if (window.projektraCaptcha) {
                return;
            }
            window.projektraCaptcha = true;
            var src = {$script};
            var loaded = false;
            var load = function() {
                if (loaded || !src) {
                    return;
                }
                loaded = true;
                var script = document.createElement('script');
                script.type = '{$type}';
                script.src = src;
                script.async = true;
                document.head.appendChild(script);
            };
            var K = [
                0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
                0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
                0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
                0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
                0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
                0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
                0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
                0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
            ];
            // The first 32 bits of the SHA-256 hash of a text of plain letters.
            var first = function(text) {
                var l = text.length, n = ((l + 8) >> 6) + 1, w = new Int32Array(n * 16), m = new Int32Array(64), i, j;
                for (i = 0; i < l; i++) {
                    w[i >> 2] |= text.charCodeAt(i) << (24 - (i % 4) * 8);
                }
                w[l >> 2] |= 0x80 << (24 - (l % 4) * 8);
                w[n * 16 - 1] = l * 8;
                var h = [0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19];
                for (j = 0; j < n; j++) {
                    var a = h[0], b = h[1], c = h[2], d = h[3], e = h[4], f = h[5], g = h[6], k = h[7], x, y, s, t;
                    for (i = 0; i < 64; i++) {
                        if (i < 16) {
                            m[i] = w[j * 16 + i];
                        } else {
                            x = m[i - 15];
                            y = m[i - 2];
                            m[i] = m[i - 16] + ((x >>> 7 | x << 25) ^ (x >>> 18 | x << 14) ^ (x >>> 3)) + m[i - 7] +
                                ((y >>> 17 | y << 15) ^ (y >>> 19 | y << 13) ^ (y >>> 10));
                        }
                        s = (k + ((e >>> 6 | e << 26) ^ (e >>> 11 | e << 21) ^ (e >>> 25 | e << 7)) +
                            ((e & f) ^ (~e & g)) + K[i] + m[i]) | 0;
                        t = (((a >>> 2 | a << 30) ^ (a >>> 13 | a << 19) ^ (a >>> 22 | a << 10)) +
                            ((a & b) ^ (a & c) ^ (b & c))) | 0;
                        k = g;
                        g = f;
                        f = e;
                        e = (d + s) | 0;
                        d = c;
                        c = b;
                        b = a;
                        a = (s + t) | 0;
                    }
                    h[0] = (h[0] + a) | 0;
                    h[1] = (h[1] + b) | 0;
                    h[2] = (h[2] + c) | 0;
                    h[3] = (h[3] + d) | 0;
                    h[4] = (h[4] + e) | 0;
                    h[5] = (h[5] + f) | 0;
                    h[6] = (h[6] + g) | 0;
                    h[7] = (h[7] + k) | 0;
                }
                return h[0] >>> 0;
            };
            // The site's own check: looks for the number that gives the task a hash with enough zero bits.
            var work = function(box, form) {
                var input = box.querySelector('input'), state = box.querySelector('[role=status]');
                var task = box.dataset.task, shift = 32 - parseInt(box.dataset.bits, 10), n = 0, waiting = null;
                var started = false;
                var step = function() {
                    var until = Date.now() + 20;
                    while (Date.now() < until) {
                        for (var i = 0; i < 500; i++, n++) {
                            if (first(task + '.' + n) >>> shift === 0) {
                                input.value = task + '.' + n;
                                state.textContent = box.dataset.done;
                                if (waiting) {
                                    waiting();
                                }
                                return;
                            }
                        }
                    }
                    setTimeout(step, 0);
                };
                var start = function() {
                    if (!started) {
                        started = true;
                        state.textContent = box.dataset.working;
                        step();
                    }
                };
                form.addEventListener('focusin', start, {once: true});
                form.addEventListener('pointerdown', start, {once: true});
                // A form that is sent before the number is found waits for it.
                form.addEventListener('submit', function(event) {
                    if (input.value !== '') {
                        return;
                    }
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    var button = event.submitter;
                    waiting = function() {
                        if (form.requestSubmit) {
                            form.requestSubmit(button && !button.disabled ? button : undefined);
                        } else {
                            form.submit();
                        }
                    };
                    start();
                }, true);
            };
            document.querySelectorAll('template[data-projektra-captcha-login]').forEach(function(template) {
                document.querySelectorAll('form[action*=\"/login/index.php\"]').forEach(function(form) {
                    var button = form.querySelector('[type=password]') && form.querySelector('[type=submit]');
                    if (button) {
                        (button.closest('.login-form-submit') || button).before(template.content.cloneNode(true));
                    }
                });
            });
            document.querySelectorAll('[data-projektra-captcha]').forEach(function(box) {
                var form = box.closest('form');
                if (!form) {
                    return;
                }
                if (box.firstElementChild.dataset.task) {
                    work(box.firstElementChild, form);
                } else {
                    form.addEventListener('focusin', load, {once: true});
                    form.addEventListener('pointerdown', load, {once: true});
                }
            });
        })();");
    }

    /**
     * A task of the site's own check: a random text and the time until which it is good, signed with a key that only
     * this site knows.
     *
     * @param int|null $until For tests: the time until which the task is good.
     * @return string
     */
    public static function task(?int $until = null): string {
        $text = random_string(16) . '.' . ($until ?? time() + self::LIFETIME);
        return $text . '.' . self::signature($text);
    }

    /**
     * The signature of a task.
     *
     * @param string $text The random text and the time.
     * @return string
     */
    protected static function signature(string $text): string {
        $key = (string) get_config('local_projektra_formbuilder', 'captchakey');
        if ($key === '') {
            $key = random_string(40);
            set_config('captchakey', $key, 'local_projektra_formbuilder');
        }
        return substr(hash_hmac('sha256', $text, $key), 0, 32);
    }

    /**
     * Whether an answer of the site's own check is good: a task of this site that is still good and was not used
     * before, with a number that gives it a hash with enough zero bits.
     *
     * @param string $answer The task and the number, as the script of the widget sends them.
     * @return bool
     */
    public static function solved(string $answer): bool {
        if (!preg_match('/^([A-Za-z0-9]{16})\.(\d{1,12})\.([0-9a-f]{32})\.\d{1,12}$/', $answer, $parts)) {
            return false;
        }
        if (!hash_equals(self::signature($parts[1] . '.' . $parts[2]), $parts[3]) || (int) $parts[2] < time()) {
            return false;
        }
        $zero = intdiv(self::BITS, 4);
        $hash = hash('sha256', $answer);
        if (strspn($hash, '0') < $zero || (hexdec($hash[$zero]) >> (4 - self::BITS % 4)) !== 0) {
            return false;
        }
        $used = \cache::make('local_projektra_formbuilder', 'captchaused');
        if ($used->get($parts[1]) !== false) {
            return false;
        }
        $used->set($parts[1], 1);
        return true;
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
        $answer = optional_param($service['field'], '', PARAM_RAW_TRIMMED);
        if ($service['name'] === 'builtin') {
            return self::solved($answer);
        }
        return self::verify($service, $answer, getremoteaddr());
    }

    /**
     * Asks the service whether an answer is good. Anything but a clear yes is a no, also when the service cannot be
     * reached.
     *
     * @param array $service The service, as service() gives it.
     * @param string $answer The answer of the widget.
     * @param string|null $address Address of the visitor.
     * @param callable|null $post For tests: takes the address of the check, the fields and the headers, returns the reply.
     * @return bool
     */
    public static function verify(array $service, string $answer, ?string $address = null, ?callable $post = null): bool {
        global $CFG;

        if ($answer === '' || strlen($answer) > 4096) {
            return false;
        }
        $fields = ['response' => $answer];
        $headers = [];
        if (empty($service['header'])) {
            $fields = ['secret' => $service['secret']] + $fields;
        } else {
            $headers[] = $service['header'] . ': ' . $service['secret'];
        }
        if (!empty($service['sendkey'])) {
            $fields['sitekey'] = $service['sitekey'];
        }
        $field = $service['address'] ?? 'remoteip';
        if ($address && $field !== '') {
            $fields[$field] = $address;
        }
        if ($post === null) {
            require_once($CFG->libdir . '/filelib.php');
            $post = function (string $url, array $fields, array $headers): string {
                $curl = new \curl();
                $curl->setHeader($headers);
                $options = ['CURLOPT_TIMEOUT' => 10, 'CURLOPT_CONNECTTIMEOUT' => 5];
                return (string) $curl->post($url, http_build_query($fields, '', '&'), $options);
            };
        }
        $reply = json_decode((string) $post($service['verify'], $fields, $headers), true);
        return is_array($reply) && ($reply['success'] ?? false) === true;
    }
}
