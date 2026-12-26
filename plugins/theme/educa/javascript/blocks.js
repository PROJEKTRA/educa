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
 * The countdown, the notice that can be closed and the course finder.
 *
 * Without this script the countdown shows the days, the notice stays and the finder shows all its courses.
 *
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
(function() {
    'use strict';

    const startCountdown = (list) => {
        const end = Number(list.dataset.educaCountdown);
        const units = [['days', 86400], ['hours', 3600], ['minutes', 60], ['seconds', 1]];
        let timer = null;
        const show = () => {
            let left = Math.max(0, end - Math.floor(Date.now() / 1000));
            if (left === 0) {
                window.clearInterval(timer);
            }
            units.forEach(([name, size]) => {
                const field = list.querySelector('[data-educa-unit="' + name + '"]');
                field.textContent = Math.floor(left / size);
                field.parentNode.hidden = false;
                left %= size;
            });
        };
        timer = window.setInterval(show, 1000);
        show();
    };

    const startNotice = (notice) => {
        const key = notice.dataset.educaNotice;
        const button = notice.querySelector('.educa-notice__close');
        const hide = () => {
            (notice.closest('.block') || notice).hidden = true;
        };
        const editing = document.body.classList.contains('editing');
        try {
            if (window.localStorage.getItem(key) && !editing) {
                hide();
            }
        } catch (error) {
            // A browser may refuse to remember anything: then the notice comes back on the next page.
        }
        button.hidden = editing;
        button.addEventListener('click', () => {
            hide();
            try {
                window.localStorage.setItem(key, '1');
            } catch (error) {
                // See above.
            }
        });
    };

    const startFinder = (finder) => {
        const tools = finder.querySelector('.educa-finder__tools');
        const input = tools.querySelector('input');
        const count = tools.querySelector('.educa-finder__count strong');
        const cards = Array.from(finder.querySelectorAll('.educa-finder__card'));
        const buttons = Array.from(tools.querySelectorAll('button'));
        const chosen = {educaCategory: '', educaPrice: '', educaRating: ''};
        // Letters are found with and without their accents.
        const plain = (text) => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
        const texts = cards.map((card) => plain(card.textContent));

        const filter = () => {
            const words = plain(input.value).split(/\s+/).filter(Boolean);
            let shown = 0;
            cards.forEach((card, index) => {
                const fits = (!chosen.educaCategory || card.dataset.educaCategory === chosen.educaCategory)
                    && (!chosen.educaPrice || card.dataset.educaPrice === chosen.educaPrice)
                    && Number(card.dataset.educaRating) >= Number(chosen.educaRating)
                    && words.every((word) => texts[index].includes(word));
                card.hidden = !fits;
                shown += fits ? 1 : 0;
            });
            count.textContent = shown;
        };

        input.addEventListener('input', filter);
        buttons.forEach((button) => button.addEventListener('click', () => {
            // Every group of buttons is a filter of its own.
            const group = Array.from(button.parentNode.querySelectorAll('button'));
            const name = Object.keys(chosen).find((key) => key in button.dataset);
            chosen[name] = button.dataset[name];
            group.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
            filter();
        }));
        tools.hidden = false;
        filter();
    };

    // The map of the contact block: nothing is loaded from the map service until the visitor presses the button.
    const startMap = (place) => {
        const button = place.querySelector('a.btn');
        button.addEventListener('click', (event) => {
            const address = place.dataset.educaMap;
            if (!address.startsWith('https://www.openstreetmap.org/export/embed.html?')) {
                return;
            }
            event.preventDefault();
            const frame = document.createElement('iframe');
            frame.src = address;
            frame.title = place.dataset.educaMapTitle;
            frame.loading = 'lazy';
            frame.referrerPolicy = 'no-referrer';
            place.replaceChildren(frame);
            place.classList.add('educa-contact__map--open');
        });
    };

    // The login window: the links to the login page open it; without it they lead to the login page as always.
    const startLogin = (dialog) => {
        if (typeof dialog.showModal !== 'function') {
            return;
        }
        const address = dialog.dataset.educaLogin.split('?')[0];
        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || dialog.contains(link) || link.href.split('?')[0] !== address
                    || event.ctrlKey || event.metaKey || event.shiftKey || event.button !== 0) {
                return;
            }
            event.preventDefault();
            dialog.showModal();
            dialog.querySelector('input[name="username"]').focus();
        });
        // A click beside the window closes it, as the Escape key does.
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    };

    // The live editor: the preview stands above the settings form and is drawn again whenever the form has changed.
    const startLiveEdit = (pane) => {
        const field = document.querySelector('form.mform [name^="bui_"]');
        const frame = pane.querySelector('iframe');
        if (!field || !frame) {
            return;
        }
        const form = field.form;
        const state = pane.querySelector('.educa-liveedit__state');
        form.parentNode.insertBefore(pane, form);
        pane.hidden = false;
        // A top bar that stays in place would cover the preview: the preview stops below it.
        const bar = document.querySelector('.navbar.fixed-top');
        if (bar && getComputedStyle(bar).position === 'fixed') {
            pane.style.top = Math.round(bar.getBoundingClientRect().bottom) + 'px';
        }
        // The preview stays in view as well: a field reached with the keyboard stops below it, not behind it.
        const keepClear = () => {
            const covered = (parseFloat(getComputedStyle(pane).top) || 0) + pane.offsetHeight + 16;
            document.documentElement.style.scrollPaddingTop = Math.min(covered, window.innerHeight - 120) + 'px';
        };
        new ResizeObserver(keepClear).observe(pane);
        window.addEventListener('resize', keepClear);

        const sender = document.createElement('form');
        sender.method = 'post';
        sender.action = pane.dataset.educaLiveedit;
        sender.target = frame.name;
        sender.hidden = true;
        document.body.append(sender);

        const read = () => {
            if (window.tinyMCE && typeof window.tinyMCE.triggerSave === 'function') {
                window.tinyMCE.triggerSave();
            }
            const values = [];
            new FormData(form).forEach((value, name) => {
                if (typeof value === 'string' && (name === 'sesskey' || name.startsWith('config_'))) {
                    values.push([name, value]);
                }
            });
            return values;
        };
        // An uploaded or removed picture changes no field of the form, only the list of files shown in it.
        const files = () => Array.from(form.querySelectorAll('.filemanager .fp-filename'), (file) => file.textContent);
        // The frame already shows the stored block: what the form holds now is not sent, only what changes after it.
        let last = JSON.stringify([read(), files()]);
        const check = () => {
            const values = read();
            const now = JSON.stringify([values, files()]);
            if (now === last) {
                return;
            }
            last = now;
            sender.textContent = '';
            values.forEach(([name, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                sender.append(input);
            });
            state.textContent = state.dataset.educaUpdating;
            sender.submit();
        };
        frame.addEventListener('load', () => {
            state.textContent = '';
        });
        window.setTimeout(() => {
            check();
            window.setInterval(check, 800);
        }, 1500);

        pane.querySelectorAll('[data-educa-width]').forEach((button) => {
            button.addEventListener('click', () => {
                frame.style.width = button.dataset.educaWidth ? button.dataset.educaWidth + 'px' : '';
                pane.querySelectorAll('[data-educa-width]').forEach((other) => {
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });
            });
        });
        const toggle = pane.querySelector('[data-educa-liveedit-toggle]');
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            const text = toggle.textContent;
            toggle.textContent = toggle.dataset.educaLiveeditToggle;
            toggle.dataset.educaLiveeditToggle = text;
            toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
            pane.querySelector('.educa-liveedit__stage').hidden = open;
        });
    };

    const start = () => {
        document.querySelectorAll('[data-educa-liveedit]').forEach(startLiveEdit);
        document.querySelectorAll('[data-educa-login]').forEach(startLogin);
        document.querySelectorAll('[data-educa-map]').forEach(startMap);
        document.querySelectorAll('[data-educa-countdown]').forEach(startCountdown);
        document.querySelectorAll('[data-educa-notice]').forEach(startNotice);
        document.querySelectorAll('[data-educa-finder]').forEach(startFinder);
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
