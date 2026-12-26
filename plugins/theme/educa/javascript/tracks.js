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

/**
 * Arrows and automatic movement for the rows of the blocks that scroll sideways.
 *
 * Without this script the rows still scroll with a finger, the wheel and the arrow keys.
 *
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
(function() {
    'use strict';

    const DELAY = 6000;
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)');

    const createButton = (icon, label, action) => {
        const button = document.createElement('button');
        const glyph = document.createElement('span');
        button.type = 'button';
        button.className = 'educa-arrows__button';
        glyph.className = 'fa ' + icon;
        glyph.setAttribute('aria-hidden', 'true');
        button.append(glyph);
        button.setAttribute('aria-label', label);
        button.title = label;
        button.addEventListener('click', action);
        return button;
    };

    const setup = (track) => {
        const text = (key) => window.M.util.get_string(key, 'theme_educa');
        const end = () => track.scrollWidth - track.clientWidth;
        const forward = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
        let timer = null;
        // The editor of the block chooses how long an entry stays and whether the row starts again at its end.
        const seconds = parseInt(track.getAttribute('data-educa-speed'), 10);
        const delay = seconds >= 2 && seconds <= 30 ? seconds * 1000 : DELAY;
        const loop = !track.hasAttribute('data-educa-noloop');
        let stopped = !track.hasAttribute('data-educa-autoplay') || calm.matches;

        const pause = () => {
            window.clearInterval(timer);
            timer = null;
        };

        const move = (step) => {
            const place = Math.abs(track.scrollLeft);
            let target = place + step * track.clientWidth;
            // Past the last entry the row starts again, before the first one it goes to the end.
            if (step > 0 && place >= end() - 4) {
                if (!loop) {
                    // At the end a row that does not start again stays where it is.
                    pause();
                    return;
                }
                target = 0;
            } else if (step < 0 && place <= 4) {
                if (!loop) {
                    return;
                }
                target = end();
            }
            track.scrollTo({left: forward * target, behavior: calm.matches ? 'auto' : 'smooth'});
        };

        const play = () => {
            pause();
            if (!stopped && !document.hidden) {
                timer = window.setInterval(() => move(1), delay);
            }
        };

        const arrows = document.createElement('div');
        arrows.className = 'educa-arrows';
        arrows.append(createButton('fa-chevron-left', track.getAttribute('data-educa-prev') || text('trackprevious'), () => {
            move(-1);
            play();
        }));
        if (!stopped) {
            const toggle = createButton('fa-pause', text('trackpause'), () => {
                stopped = !stopped;
                toggle.firstChild.className = 'fa ' + (stopped ? 'fa-play' : 'fa-pause');
                toggle.setAttribute('aria-label', text(stopped ? 'trackplay' : 'trackpause'));
                play();
            });
            arrows.append(toggle);
        }
        arrows.append(createButton('fa-chevron-right', track.getAttribute('data-educa-next') || text('tracknext'), () => {
            move(1);
            play();
        }));
        track.after(arrows);

        // Nobody loses the entry they are reading or working in.
        [track, arrows].forEach((part) => {
            part.addEventListener('pointerenter', pause);
            part.addEventListener('pointerleave', play);
            part.addEventListener('focusin', pause);
            part.addEventListener('focusout', play);
        });
        document.addEventListener('visibilitychange', play);

        // Arrows are only useful when there is more than fits.
        const fit = () => {
            arrows.hidden = end() <= 4;
        };
        new ResizeObserver(fit).observe(track);
        fit();
        play();
    };

    const start = () => document.querySelectorAll('[class*="__track"][tabindex="0"]').forEach(setup);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
