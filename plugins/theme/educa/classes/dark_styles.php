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

namespace theme_educa;

/**
 * A dark colour mode for the stylesheet of a Moodle that has none, 4.5 to 5.2.
 *
 * Boost and the plugins write several hundred light grounds and dark texts into their rules. Each of these colours becomes a
 * custom property whose fallback is the colour itself: color: #212529 turns into color: var(--educa-dark-fg-212529, #212529).
 * The property is defined in the dark mode only, so the light mode does not change by a single colour, and the order and the
 * weight of the rules stay as they are.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class dark_styles {
    /** @var string The rule in dark.scss behind which the styles of Educa start; they know the dark mode themselves. */
    private const MARK = '.educa-dark-start';

    /** @var int[] The ground of the page in the dark mode, as in design.scss. */
    private const PAGE = [10, 18, 41];

    /** @var string[] Grounds in the dark mode for greys at least this light. */
    private const GROUNDS = ['0.985' => '#18254c', '0.9' => '#121d3e', '0.78' => '#1f2d5a', '0' => '#2a3a6b'];

    /** @var int[][] Colours with a name that the styles of Moodle use. */
    private const NAMES = [
        'white' => [255, 255, 255], 'black' => [0, 0, 0], 'gray' => [128, 128, 128], 'grey' => [128, 128, 128],
        'lightgray' => [211, 211, 211], 'lightgrey' => [211, 211, 211], 'silver' => [192, 192, 192],
        'whitesmoke' => [245, 245, 245], 'darkgray' => [169, 169, 169], 'dimgray' => [105, 105, 105],
    ];

    /** @var string[] The properties in use and their values in the dark mode. */
    private $values = [];

    /**
     * Lets the colours of a stylesheet follow the colour mode.
     *
     * @param string $css The compiled stylesheet.
     * @return string
     */
    public function convert(string $css): string {
        $css = preg_replace('~/\*.*?\*/~s', '', $css);
        $end = strpos($css, self::MARK);
        $end = $end === false ? strlen($css) : $end;
        $moodle = preg_replace_callback('/([^{}]+)\{([^{}]*)\}/', function (array $rule): string {
            // Blocks of Educa bring their own dark colours, what is defined for the whole page is set in dark.scss, and a
            // coloured ground keeps its colour.
            if (preg_match('/educa|data-bs-theme|:root|^\s*@|\.bg-(?!white|light)/', $rule[1])) {
                return $rule[0];
            }
            return $rule[1] . '{' . $this->declarations($rule[2]) . '}';
        }, substr($css, 0, $end));
        $dark = $light = '';
        foreach ($this->values as $name => $value) {
            $dark .= "{$name}:{$value};";
            $light .= "{$name}:initial;";
        }
        // A light block inside a dark page gets the colours of the light mode back. So does the band with the title: its ground
        // is the second colour of the settings in both modes.
        return $moodle . substr($css, $end)
            . "\n[data-bs-theme=\"dark\"]{{$dark}}\n"
            . "[data-bs-theme=\"dark\"] :is([data-bs-theme=\"light\"],.educa-band #page-header){{$light}}\n";
    }

    /**
     * The declarations of one rule.
     *
     * @param string $text The declarations as they are.
     * @return string
     */
    private function declarations(string $text): string {
        $parts = explode(';', $text);
        $found = $kept = [];
        foreach ($parts as $i => $part) {
            [$kind, $group] = $this->kind(trim(strstr($part, ':', true) ?: ''));
            if ($kind === 'fg' && preg_match('/:\s*var\(--(bs-)?primary\)/', $part)) {
                // The main colour as a text gets the colour of the links.
                $name = '--educa-dark-fg-primary';
                $this->values[$name] = 'var(--bs-link-color)';
                $found[] = [$i, $kind, $group, preg_replace('/var\(--(bs-)?primary\)/', "var({$name}, $0)", $part)];
                continue;
            }
            if ($kind === '' || strpos($part, 'var(') !== false) {
                continue;
            }
            $colours = '/(?<![\w#-])(?:#[0-9a-f]{3,8}|rgba?\([^()]*\)|' . implode('|', array_keys(self::NAMES)) . ')(?![\w-])/i';
            // A picture stays, and so do the colours inside of it.
            [$plain, $picture] = preg_split('/(?=url\(|[a-z-]*gradient\()/i', $part, 2) + [1 => ''];
            $new = strstr($plain, ':', true) . preg_replace_callback($colours, function (array $colour) use ($kind): string {
                return $this->property($kind, $colour[0]);
            }, strstr($plain, ':')) . $picture;
            $found[] = [$i, $kind, $group, $new];
            if ($kind === 'bg' && $new === $part && preg_match($colours, $part)) {
                $kept[$group] = true;
            }
        }
        foreach ($found as [$i, $kind, $group, $new]) {
            // The text on a ground that stays, such as a yellow button, stays as well.
            if ($kind !== 'fg' || !isset($kept[$group])) {
                $parts[$i] = $new;
            }
        }
        return implode(';', $parts);
    }

    /**
     * What a property colours: a ground, a text or a line; and which other properties it belongs together with.
     *
     * @param string $name Name of the property.
     * @return string[] Kind and group, both empty for a property without colour.
     */
    private function kind(string $name): array {
        if (preg_match('/^--bs-(.+-)?bg$/', $name, $match)) {
            return ['bg', $match[1] ?? ''];
        }
        if (preg_match('/^--bs-(.+-)?border-color$/', $name)) {
            return ['line', ''];
        }
        if (preg_match('/^--bs-(.+-)?color$/', $name, $match)) {
            return ['fg', $match[1] ?? ''];
        }
        if (preg_match('/^(background|background-color)$/', $name)) {
            return ['bg', ''];
        }
        if (preg_match('/^(color|fill)$/', $name)) {
            return ['fg', ''];
        }
        return preg_match('/^border(-(top|right|bottom|left))?(-color)?$/', $name) ? ['line', ''] : ['', ''];
    }

    /**
     * The custom property for a colour, or the colour itself when it suits both modes.
     *
     * @param string $kind One of bg, fg and line.
     * @param string $colour The colour as it is written.
     * @return string
     */
    private function property(string $kind, string $colour): string {
        $rgb = $this->parse($colour);
        $dark = $rgb ? $this->$kind($rgb) : '';
        if ($dark === '') {
            return $colour;
        }
        $name = "--educa-dark-{$kind}-" . trim(preg_replace('/[^0-9a-z]+/', '-', strtolower($colour)), '-');
        $this->values[$name] = $dark;
        return "var({$name}, {$colour})";
    }

    /**
     * Red, green, blue and opacity of a colour.
     *
     * @param string $colour The colour as it is written.
     * @return float[] Empty when it is not understood.
     */
    private function parse(string $colour): array {
        $colour = strtolower($colour);
        if (isset(self::NAMES[$colour])) {
            return array_merge(self::NAMES[$colour], [1]);
        }
        if ($colour[0] === '#') {
            $hex = substr($colour, 1);
            $hex = strlen($hex) < 5 ? preg_replace('/./', '$0$0', $hex) : $hex;
            $rgb = array_map('hexdec', str_split($hex, 2));
            return array_merge(array_slice($rgb, 0, 3), [isset($rgb[3]) ? $rgb[3] / 255 : 1]);
        }
        if (!preg_match('/^rgba?\(\s*(\d+)[\s,]+(\d+)[\s,]+(\d+)(?:[\s,\/]+([\d.]+)(%?))?\s*\)$/', $colour, $match)) {
            return [];
        }
        $opacity = isset($match[4]) ? $match[4] / ($match[5] === '%' ? 100 : 1) : 1;
        return [(int) $match[1], (int) $match[2], (int) $match[3], $opacity];
    }

    /**
     * A light ground in the dark mode.
     *
     * @param float[] $rgb The colour.
     * @return string Empty when the ground stays.
     */
    private function bg(array $rgb): string {
        [$red, $green, $blue, $opacity] = $rgb;
        $light = $this->luminance($rgb);
        if ($opacity < 1) {
            if ($light < 0.05 && $opacity > 0 && $opacity <= 0.3) {
                return 'rgba(255, 255, 255, ' . round($opacity * 1.5, 3) . ')';
            }
            return $light > 0.9 && $opacity >= 0.5 ? "rgba(24, 37, 76, {$opacity})" : '';
        }
        $strength = max($red, $green, $blue) - min($red, $green, $blue);
        if ($light < 0.5 || $strength > 100) {
            return '';
        }
        if ($this->is_grey($rgb)) {
            foreach (self::GROUNDS as $from => $ground) {
                if ($light >= (float) $from) {
                    return $ground;
                }
            }
        }
        // A tint carries a meaning, so its tone stays.
        $least = min($red, $green, $blue);
        $tone = array_map(fn($part) => ($part - $least) / $strength * 255, [$red, $green, $blue]);
        return $this->mix($tone, self::PAGE, 0.18);
    }

    /**
     * A dark text in the dark mode.
     *
     * @param float[] $rgb The colour.
     * @return string Empty when the text stays.
     */
    private function fg(array $rgb): string {
        $dark = $this->luminance($rgb);
        if ($dark > 0.4) {
            return '';
        }
        if ($rgb[3] < 1) {
            return $dark < 0.05 && $rgb[3] > 0 ? 'rgba(255, 255, 255, ' . max(0.7, $rgb[3]) . ')' : '';
        }
        if ($this->is_grey($rgb) || $dark < 0.02) {
            return $dark < 0.1 ? '#dee2e6' : '#a9b5c9';
        }
        // As light as needed on the lighter surfaces.
        $ground = $this->luminance([42, 58, 107]);
        for ($share = 1.0; $share > 0; $share -= 0.05) {
            $mixed = array_map(fn($part) => $part * $share + 255 * (1 - $share), array_slice($rgb, 0, 3));
            if (($this->luminance($mixed) + 0.05) / ($ground + 0.05) >= 4.8) {
                return $this->mix($rgb, [255, 255, 255], $share);
            }
        }
        return '#fff';
    }

    /**
     * A line in the dark mode.
     *
     * @param float[] $rgb The colour.
     * @return string Empty when the line stays.
     */
    private function line(array $rgb): string {
        if ($rgb[3] < 1) {
            $visible = $rgb[3] > 0 && $this->luminance($rgb) < 0.05;
            return $visible ? 'rgba(255, 255, 255, ' . max(0.17, $rgb[3]) . ')' : '';
        }
        if ($this->is_grey($rgb)) {
            return $this->luminance($rgb) > 0.5 ? 'rgba(255, 255, 255, 0.17)' : 'rgba(255, 255, 255, 0.45)';
        }
        return $this->luminance($rgb) > 0.5 && $this->bg($rgb) !== '' ? $this->mix($rgb, self::PAGE, 0.45) : '';
    }

    /**
     * Whether a colour is a grey; those of Moodle lean towards blue.
     *
     * @param float[] $rgb The colour.
     * @return bool
     */
    private function is_grey(array $rgb): bool {
        [$red, $green, $blue] = $rgb;
        $strength = max($red, $green, $blue) - min($red, $green, $blue);
        return $strength <= 12 || ($blue >= $green && $green >= $red && $strength <= ($blue < 180 ? 40 : 20));
    }

    /**
     * A mixture of two colours.
     *
     * @param float[] $one First colour.
     * @param float[] $two Second colour.
     * @param float $share Share of the first one.
     * @return string
     */
    private function mix(array $one, array $two, float $share): string {
        $parts = array_map(fn($i) => (int) round($one[$i] * $share + $two[$i] * (1 - $share)), [0, 1, 2]);
        return vsprintf('#%02x%02x%02x', $parts);
    }

    /**
     * The luminance of a colour as the contrast is computed from it.
     *
     * @param float[] $rgb The colour.
     * @return float Between 0 and 1.
     */
    private function luminance(array $rgb): float {
        return theme_educa_luminance(vsprintf('#%02x%02x%02x', array_map('intval', array_slice($rgb, 0, 3))));
    }
}
