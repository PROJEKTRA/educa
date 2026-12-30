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
        const head = pane.querySelector('.educa-liveedit__head');
        const tabs = pane.querySelector('.educa-liveedit__tabs');
        // The workspace has colours of its own, darker than the page, so that it reads as a tool and not as the site.
        form.setAttribute('data-bs-theme', 'dark');
        pane.querySelector('.educa-liveedit__bar').setAttribute('data-bs-theme', 'dark');
        let current = 'content';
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
            current = name;
            if (search && search.value) {
                search.value = '';
                rows().forEach((row) => {
                    row.hidden = false;
                });
            }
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
        // The search goes through the settings of all three parts by the name of the field.
        const search = head.querySelector('.educa-liveedit__search');
        const rows = () => Array.from(form.querySelectorAll('fieldset .fitem.row:not([data-groupname="buttonar"])'));
        const find = () => {
            const wanted = search.value.trim().toLowerCase();
            if (!wanted) {
                // The rows the search has hidden come back before the part is shown again.
                rows().forEach((row) => {
                    row.hidden = false;
                });
                show(current);
                return;
            }
            rows().forEach((row) => {
                const label = row.querySelector('label, .col-form-label, legend');
                row.hidden = !(label && label.textContent.toLowerCase().includes(wanted));
            });
            sections.forEach((section) => {
                section.hidden = !section.querySelector('.fitem.row:not([hidden])');
                if (!section.hidden) {
                    open(section);
                }
            });
        };
        // A field that is emptied in one go, as by its clear button, may report a change only.
        ['input', 'change', 'search'].forEach((type) => search.addEventListener(type, find));
        // Enter in the search must not send the form.
        search.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
        if (tabs && sections.length) {
            form.prepend(head);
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
                if (event.target.isContentEditable) {
                    field.scrollIntoView({block: 'center'});
                } else {
                    field.focus();
                    field.select();
                }
            }, 350);
        };
        // A text of the block that reads as a field does can be typed on the canvas itself; the field follows.
        const editable = () => {
            const doc = frame.contentDocument;
            const fields = Array.from(form.querySelectorAll('input[type="text"][name^="config_"], textarea[name^="config_"]'))
                .filter((field) => field.value.trim() && !field.closest('[data-fieldtype="editor"]'));
            if (!fields.length) {
                return;
            }
            const css = doc.createElement('style');
            css.textContent = '[data-educa-field]{outline:1px dashed transparent;outline-offset:4px;cursor:text}'
                + '[data-educa-field]:hover{outline-color:currentColor}'
                + '[data-educa-field]:focus{outline:2px solid currentColor}';
            doc.head.append(css);
            const walker = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT);
            while (walker.nextNode()) {
                const node = walker.currentNode;
                const owner = node.parentNode;
                const field = fields.find((candidate) => candidate.value.trim() === node.nodeValue.trim());
                if (!field || owner.childNodes.length !== 1 || owner.closest('script, style, [data-educa-field]')) {
                    continue;
                }
                owner.dataset.educaField = field.name;
                owner.setAttribute('contenteditable', 'true');
                owner.setAttribute('spellcheck', 'false');
                owner.title = head.dataset.educaCanvasHint;
                owner.addEventListener('input', () => {
                    field.value = owner.textContent.replace(/\s+/g, ' ').trim();
                    shown[field.name] = field.value;
                });
                owner.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        owner.blur();
                    }
                });
                // The server draws the block anew only when the typing on the canvas is over: the cursor stays.
                owner.addEventListener('focus', () => {
                    canvas = true;
                });
                owner.addEventListener('blur', () => {
                    canvas = false;
                    check();
                });
                owner.addEventListener('paste', (event) => {
                    event.preventDefault();
                    doc.execCommand('insertText', false, (event.clipboardData || window.clipboardData).getData('text/plain'));
                });
            }
        };
        let canvas = false;
        frame.addEventListener('load', () => {
            try {
                editable();
            } catch (error) {
                return;
            }
        });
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
        // Undo and redo: the fields as they stood before each change. Text editors and pictures are not part of it.
        const plain = () => Array.from(form.elements).filter((field) => (field.name || '').startsWith('config_')
            && !['hidden', 'file', 'submit', 'button'].includes(field.type) && !field.closest('[data-fieldtype="editor"]'));
        const snapshot = () => plain().map((field) => [field, field.type === 'checkbox' ? field.checked : field.value]);
        const undone = [];
        const redone = [];
        let restoring = false;
        let before = snapshot();
        const steps = {};
        pane.querySelectorAll('[data-educa-liveedit-step]').forEach((button) => {
            steps[button.dataset.educaLiveeditStep] = button;
        });
        const differs = (a, b) => a.some(([, value], index) => !b[index] || b[index][1] !== value);
        const step = (from, to) => {
            const state = from.pop();
            if (!state) {
                return;
            }
            to.push(snapshot());
            restoring = true;
            state.forEach(([field, value]) => {
                if (field.type === 'checkbox') {
                    field.checked = value;
                } else {
                    field.value = value;
                }
                field.dispatchEvent(new Event('change', {bubbles: true}));
            });
            restoring = false;
            before = snapshot();
            steps.undo.disabled = !undone.length;
            steps.redo.disabled = !redone.length;
            check(true);
        };
        steps.undo.addEventListener('click', () => step(undone, redone));
        steps.redo.addEventListener('click', () => step(redone, undone));
        document.addEventListener('keydown', (event) => {
            if (!(event.ctrlKey || event.metaKey) || event.altKey) {
                return;
            }
            const key = event.key.toLowerCase();
            const typing = event.target.matches && event.target.matches('input, textarea, select, [contenteditable]');
            if (key === 's') {
                event.preventDefault();
                form.querySelector('[name="submitbutton"]').click();
            } else if (key === 'z' && !typing) {
                event.preventDefault();
                step(event.shiftKey ? redone : undone, event.shiftKey ? undone : redone);
            } else if (key === 'y' && !typing) {
                event.preventDefault();
                step(redone, undone);
            }
        });
        const check = (restored) => {
            if (canvas) {
                return;
            }
            const values = read();
            const now = JSON.stringify([values, files()]);
            if (now === last) {
                return;
            }
            last = now;
            if (restored !== true) {
                const state = snapshot();
                if (differs(before, state)) {
                    undone.push(before);
                    redone.length = 0;
                    steps.undo.disabled = false;
                    steps.redo.disabled = true;
                }
                before = state;
            }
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
        if (frame.contentDocument && frame.contentDocument.readyState === 'complete') {
            try {
                editable();
            } catch (error) {
                canvas = false;
            }
        }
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
            // A colour of the block is a variable on the block: it is set in the preview as it is chosen.
            if (field.matches('input[data-educa-colour]')) {
                const colour = field.value.trim();
                if (/^(#[0-9a-f]{3}|#[0-9a-f]{6}|rgb\([\d\s,]+\))$/i.test(colour)) {
                    const name = '--educa-' + field.name.replace(/^config_/, '').replace(/_/g, '-');
                    try {
                        frame.contentDocument.querySelectorAll('[data-block] .content > *').forEach((element) => {
                            element.style.setProperty(name, colour);
                        });
                    } catch (error) {
                        return;
                    }
                }
                return;
            }
            // A margin of the block is a style on the block: it is set in the preview as it is chosen.
            const margin = field.name.match(/^config_margin_(top|bottom)$/);
            if (margin) {
                try {
                    const doc = frame.contentDocument;
                    let parts = doc.querySelectorAll('[data-block] .content .educa-section');
                    if (!parts.length) {
                        parts = doc.querySelectorAll('[data-block] .content > *');
                    }
                    parts.forEach((element) => {
                        if (field.value === '0') {
                            element.style.removeProperty('margin-' + margin[1]);
                        } else {
                            const size = field.value === 'zero' ? 0 : parseInt(field.value, 10) || 0;
                            element.style.setProperty('margin-' + margin[1], size + 'px');
                        }
                    });
                } catch (error) {
                    return;
                }
                return;
            }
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
            }, 250);
        };
        form.addEventListener('input', soon);
        form.addEventListener('change', (event) => {
            if (restoring) {
                return;
            }
            // A choice or a switch is made in one go: the server is asked at once, without the wait for typing to rest.
            if (event.target.matches && event.target.matches('select, input[type="checkbox"], input[type="radio"]')) {
                if (event.target.name) {
                    mirror(event.target);
                }
                window.clearTimeout(typing);
                typing = 0;
                check();
                return;
            }
            soon(event);
        });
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
        // The other blocks of the page: choosing one opens it in this workspace.
        const blocks = pane.querySelector('[data-educa-liveedit-blocks]');
        if (blocks) {
            blocks.addEventListener('change', () => {
                window.location.href = blocks.value;
            });
        }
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

    // The list of the blocks that can be added becomes a library: a search above it, and every block of Educa is a
    // card with a picture of the block, so that a block is chosen by its look. The links stay those of Moodle.
    const startLibrary = (list) => {
        const links = Array.from(list.querySelectorAll('a[data-blockname]'));
        if (list.dataset.educaLibrary || !links.some((link) => link.dataset.blockname.startsWith('educa_'))) {
            return;
        }
        list.dataset.educaLibrary = '1';
        list.classList.add('educa-blocklib');
        links.forEach((link) => {
            const name = document.createElement('span');
            name.className = 'educa-blocklib__name';
            name.append(...link.childNodes);
            link.append(name);
            link.classList.add('educa-blocklib__item');
            if (!link.dataset.blockname.startsWith('educa_')) {
                return;
            }
            const frame = document.createElement('span');
            frame.className = 'educa-blocklib__picture';
            const picture = document.createElement('img');
            picture.alt = '';
            picture.loading = 'lazy';
            // A block without a picture, as one that shows only what the current user has, keeps the empty frame.
            picture.addEventListener('error', () => picture.remove());
            picture.src = M.util.image_url('preview', 'block_' + link.dataset.blockname);
            frame.append(picture);
            link.prepend(frame);
        });
        const search = document.createElement('input');
        search.type = 'search';
        search.className = 'form-control educa-blocklib__search';
        search.placeholder = M.util.get_string('blocklib_search', 'theme_educa');
        search.setAttribute('aria-label', search.placeholder);
        const none = document.createElement('p');
        none.className = 'educa-blocklib__none';
        none.textContent = M.util.get_string('blocklib_none', 'theme_educa');
        none.hidden = true;
        none.setAttribute('role', 'status');
        list.before(search);
        list.after(none);
        const find = () => {
            const wanted = search.value.trim().toLowerCase();
            let found = 0;
            links.forEach((link) => {
                link.hidden = !(link.dataset.blocktitle || link.textContent).toLowerCase().includes(wanted);
                found += link.hidden ? 0 : 1;
            });
            none.hidden = found > 0;
        };
        ['input', 'change', 'search'].forEach((type) => search.addEventListener(type, find));
    };
    const libraries = () => {
        document.querySelectorAll('.list-group').forEach((list) => {
            if (!list.dataset.educaLibrary && list.querySelector(':scope > a[data-blockname]')) {
                startLibrary(list);
            }
        });
    };

    const start = () => {
        // The list of blocks arrives in a dialog when the editor asks for it.
        if (document.body.classList.contains('editing')) {
            libraries();
            new MutationObserver(libraries).observe(document.body, {childList: true, subtree: true});
        }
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
