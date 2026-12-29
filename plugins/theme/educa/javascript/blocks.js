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
 * The countdown, the notice that can be closed, the course finder and the counters that count up.
 *
 * Without this script the countdown shows the days, the notice stays, the finder shows all its courses and the
 * counters show their numbers.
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

    // The parts of a counter: text before the number, its digits with the sign between thousands, and text after it.
    // Null for anything that is not a whole number, e.g. "4.5" or "24/7": such a figure is left as it is.
    const readCount = (text) => {
        const match = text.match(/^(\D*)(\d(?:[\d.,'\u00a0\u202f ]*\d)?)(\D*)$/);
        if (!match) {
            return null;
        }
        const groups = match[2].split(/\D/);
        const signs = match[2].replace(/\d/g, '');
        const grouped = groups.length > 1;
        if (grouped && (new Set(signs).size > 1 || groups[0].length > 3 || groups.slice(1).some((group) => group.length !== 3))) {
            return null;
        }
        const end = Number(groups.join(''));
        if (!Number.isSafeInteger(end) || end < 2) {
            return null;
        }
        return {before: match[1], after: match[3], end: end, sign: grouped ? signs[0] : ''};
    };

    // Counts a number up once, when it comes into view. Readers of the screen keep the real number the whole time.
    const startCount = (figure, watcher) => {
        const count = figure.children.length ? null : readCount(figure.textContent.trim());
        if (!count) {
            return;
        }
        const write = (value) => count.before
            + String(value).replace(/\B(?=(\d{3})+$)/g, count.sign) + count.after;
        // A long number can take two lines in a narrow column. The room it needs is kept while it counts, so nothing
        // below it moves.
        figure.style.minHeight = figure.getBoundingClientRect().height + 'px';
        const real = document.createElement('span');
        // Moodle's own class for text only a screen reader gets: it exists in every supported version.
        real.className = 'accesshide';
        real.textContent = figure.textContent;
        const shown = document.createElement('span');
        shown.setAttribute('aria-hidden', 'true');
        shown.textContent = write(0);
        figure.replaceChildren(real, shown);
        figure.educaCount = () => {
            const length = 1600;
            let first = null;
            const step = (now) => {
                first = first === null ? now : first;
                const part = Math.min((now - first) / length, 1);
                // Fast at first, slow at the end.
                shown.textContent = write(Math.round(count.end * (1 - Math.pow(1 - part, 3))));
                if (part < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    figure.style.minHeight = '';
                }
            };
            window.requestAnimationFrame(step);
        };
        watcher.observe(figure);
    };

    // Only when the setting is on, and never for people who ask their device for less motion.
    const startCounts = () => {
        const figures = document.querySelectorAll('body.educa-fx-count [data-educa-count]');
        if (!figures.length || typeof window.IntersectionObserver !== 'function'
                || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        const watcher = new window.IntersectionObserver((entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
                watcher.unobserve(entry.target);
                entry.target.educaCount();
            });
        }, {threshold: 0.4});
        figures.forEach((figure) => startCount(figure, watcher));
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

    // The live editor: a workspace over the whole window. The preview stands beside the settings form and is drawn again
    // whenever the form has changed.
    const startLiveEdit = (pane) => {
        const field = document.querySelector('form.mform [name^="bui_"]');
        const frame = pane.querySelector('iframe');
        if (!field || !frame) {
            return;
        }
        const form = field.form;
        const state = pane.querySelector('.educa-liveedit__state');
        form.parentNode.insertBefore(pane, form);
        form.classList.add('educa-liveedit__form');
        pane.hidden = false;
        document.body.classList.add('educa-liveedit-on');

        // The three parts of the settings. Style holds the appearance and the colours of the block, Advanced what
        // Moodle asks of every block, Content the rest.
        const tabs = pane.querySelector('.educa-liveedit__tabs');
        const sections = Array.from(form.querySelectorAll('fieldset'));
        const style = form.querySelector('fieldset[id^="id_config_appearance"]');
        const part = (section) => {
            if (section === style) {
                return 'style';
            }
            return (section.id || '').startsWith('id_config_') ? 'content' : 'advanced';
        };
        if (style) {
            const target = style.querySelector('.fcontainer') || style;
            const first = form.querySelector('fieldset[id^="id_config_header"]');
            Array.from(first ? first.querySelectorAll('input[data-educa-colour]') : []).reverse().forEach((field) => {
                const row = field.closest('.fitem');
                if (row) {
                    target.prepend(row);
                }
            });
        }
        const open = (section) => {
            const toggle = section.querySelector('[data-bs-toggle="collapse"].collapsed, [data-toggle="collapse"].collapsed');
            if (toggle) {
                toggle.click();
            }
        };
        const show = (name) => {
            sections.forEach((section) => {
                section.hidden = part(section) !== name;
            });
            tabs.querySelectorAll('[data-educa-tab]').forEach((tab) => {
                tab.setAttribute('aria-pressed', tab.dataset.educaTab === name ? 'true' : 'false');
            });
            if (name === 'style' && style) {
                open(style);
            }
            form.scrollTop = 0;
        };
        if (tabs && sections.length) {
            form.prepend(tabs);
            tabs.addEventListener('click', (event) => {
                const tab = event.target.closest('[data-educa-tab]');
                if (tab) {
                    show(tab.dataset.educaTab);
                }
            });
            show('content');
        }
        // A field that cannot be sent, a required one left empty, is shown in its part before the browser names it.
        form.addEventListener('invalid', (event) => {
            const section = event.target.closest('fieldset');
            if (section && section.hidden) {
                show(part(section));
            }
        }, true);
        // A click on a text in the preview leads to the field that holds it. Links of the preview lead nowhere.
        const pick = (event) => {
            const link = event.target.closest('a');
            if (link) {
                event.preventDefault();
            }
            const text = (event.target.textContent || '').trim();
            if (!text) {
                return;
            }
            const field = Array.from(form.querySelectorAll('input[type="text"][name^="config_"], textarea[name^="config_"]'))
                .find((candidate) => candidate.value.trim() === text);
            const section = field && field.closest('fieldset');
            if (!section) {
                return;
            }
            show(part(section));
            open(section);
            window.setTimeout(() => {
                field.focus();
                field.select();
            }, 350);
        };
        frame.addEventListener('load', () => {
            try {
                frame.contentDocument.addEventListener('click', pick);
            } catch (error) {
                return;
            }
        });
        if (frame.contentDocument && frame.contentDocument.readyState === 'complete') {
            frame.contentDocument.addEventListener('click', pick);
        }
        // The settings fold away, for a look at the block alone.
        const fold = pane.querySelector('[data-educa-liveedit-panel]');
        fold.addEventListener('click', () => {
            const folded = document.body.classList.toggle('educa-liveedit-folded');
            const text = fold.textContent;
            fold.textContent = fold.dataset.educaLiveeditPanel;
            fold.dataset.educaLiveeditPanel = text;
            fold.setAttribute('aria-expanded', folded ? 'false' : 'true');
        });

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
            sent = Object.fromEntries(values);
            // The preview is drawn anew: it stays where the editor had scrolled it.
            try {
                scrolled = frame.contentWindow.scrollY;
            } catch (error) {
                scrolled = 0;
            }
            sender.submit();
        };
        let scrolled = 0;
        // What the preview shows of every field: first what is stored, then what was sent last.
        let shown = Object.fromEntries(read());
        let sent = shown;
        frame.addEventListener('load', () => {
            state.textContent = '';
            shown = sent;
            try {
                frame.contentWindow.scrollTo(0, scrolled);
            } catch (error) {
                scrolled = 0;
            }
        });
        // Typing shows at once: a text of the block that reads as the field did is rewritten in the preview with every
        // key, before the server has drawn the block anew.
        const mirror = (field) => {
            const old = String(shown[field.name] || '').trim();
            if (!old || !field.value.trim() || !field.matches('input[type="text"], textarea')) {
                return;
            }
            let found = false;
            try {
                const walker = frame.contentDocument.createTreeWalker(frame.contentDocument.body, NodeFilter.SHOW_TEXT);
                while (walker.nextNode()) {
                    if (walker.currentNode.nodeValue.trim() === old) {
                        walker.currentNode.nodeValue = field.value;
                        found = true;
                    }
                }
            } catch (error) {
                found = false;
            }
            if (found) {
                shown[field.name] = field.value;
            }
        };
        // The server draws the block once the typing rests; the timer is for what sends no event of its own: text
        // editors and uploaded pictures.
        let typing = 0;
        const soon = (event) => {
            if (event.target.name) {
                mirror(event.target);
            }
            window.clearTimeout(typing);
            typing = window.setTimeout(() => {
                typing = 0;
                check();
            }, 400);
        };
        form.addEventListener('input', soon);
        form.addEventListener('change', soon);
        window.setTimeout(() => {
            check();
            window.setInterval(() => {
                if (!typing) {
                    check();
                }
            }, 800);
        }, 1500);

        pane.querySelectorAll('[data-educa-width]').forEach((button) => {
            button.addEventListener('click', () => {
                frame.style.width = button.dataset.educaWidth ? button.dataset.educaWidth + 'px' : '';
                pane.querySelectorAll('[data-educa-width]').forEach((other) => {
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });
            });
        });
        // Closing leaves as the Cancel button of the form does: nothing is stored.
        pane.querySelector('[data-educa-liveedit-close]').addEventListener('click', () => {
            const cancel = form.querySelector('[name="cancel"]');
            if (cancel) {
                cancel.click();
            }
        });
    };

    // Moodle builds a password field anew when it adds the button that shows the password. What was typed until
    // then would be lost, so it is put back from the field that was taken away.
    const typed = {};
    document.addEventListener('input', (event) => {
        const field = event.target;
        if (field.id && field.matches && field.matches('input[type="password"]')) {
            typed[field.id] = field;
        }
    });
    document.addEventListener('core_form/fieldStructureChanged', (event) => {
        const field = event.target;
        const old = field && typed[field.id];
        if (old && old !== field && !old.isConnected && field.value === '' && old.value !== '') {
            field.value = old.value;
            typed[field.id] = field;
            if (document.activeElement === document.body) {
                field.focus();
            }
        }
    });

    const start = () => {
        document.querySelectorAll('[data-educa-liveedit]').forEach(startLiveEdit);
        document.querySelectorAll('[data-educa-login]').forEach(startLogin);
        document.querySelectorAll('[data-educa-map]').forEach(startMap);
        document.querySelectorAll('[data-educa-countdown]').forEach(startCountdown);
        document.querySelectorAll('[data-educa-notice]').forEach(startNotice);
        document.querySelectorAll('[data-educa-finder]').forEach(startFinder);
        startCounts();
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
