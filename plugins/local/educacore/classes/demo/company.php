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

namespace local_educacore\demo;

/**
 * Home page of the learning site of a company.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class company extends page {
    /**
     * Settings of the Educa theme that go with the page.
     *
     * @return array
     */
    public function theme(): array {
        return [
            'headerstyle' => '12',
            'footerstyle' => '5',
            'headerctatext' => $this->t('My courses', 'Moji kursevi'),
            'headerctaurl' => $this->url('/my/courses.php'),
            'footercall' => '',
        ];
    }

    /**
     * The blocks in their order.
     *
     * @return array
     */
    public function blocks(): array {
        $courses = $this->url('/course/index.php');
        $dashboard = $this->url('/my/');
        $support = $this->url('/user/contactsitesupport.php');
        $blocks = [];
        $blocks[] = ['hero_1', [
            'title' => $this->t('Training that fits into the working day', 'Obuka koja stane u radni dan'),
            'subtitle' => $this->t(
                'Everything your team needs to know, from the first day to the next promotion.',
                'Sve što vaš tim treba znati, od prvog dana do sljedećeg unapređenja.'
            ),
            'button_text' => $this->t('Go to my training', 'Idi na moju obuku'),
            'button_link' => $dashboard,
            'image' => 'meeting.jpg',
        ]];
        $blocks[] = ['services', [
            'title' => $this->t('One place for all training', 'Jedno mjesto za svu obuku'),
            'subtitle' => $this->t(
                'No lists in spreadsheets and no lost certificates.',
                'Bez spiskova u tabelama i bez izgubljenih certifikata.'
            ),
            'slidesnumber' => 3,
        ] + $this->items(['title', 'body', 'icon'], [
            [
                $this->t('First days', 'Prvi dani'),
                $this->t(
                    'New colleagues get a clear plan and know whom to ask.',
                    'Nove kolege dobijaju jasan plan i znaju koga pitati.'
                ),
                'rocket',
            ],
            [
                $this->t('Required training', 'Obavezna obuka'),
                $this->t(
                    'Safety and data protection with reminders and proof of completion.',
                    'Zaštita na radu i zaštita podataka, s podsjetnicima i dokazom o završetku.'
                ),
                'shield',
            ],
            [
                $this->t('Growth', 'Razvoj'),
                $this->t(
                    'Courses for the next role, chosen together with the manager.',
                    'Kursevi za sljedeću ulogu, odabrani zajedno s rukovodiocem.'
                ),
                'chart-line',
            ],
        ])];
        $blocks[] = ['mosaic', [
            'title' => $this->t('Learning belongs to the job', 'Učenje pripada poslu'),
            'items' => 5,
        ] + $this->items(['title', 'body', 'image', 'size', 'tone', 'icon'], [
            [
                $this->t('Together in the room', 'Zajedno u prostoriji'),
                $this->t('Workshops for the topics that need a talk.', 'Radionice za teme koje traže razgovor.'),
                'group.jpg',
                'large',
                'accent',
                '',
            ],
            [
                $this->t('Ten minutes are enough', 'Deset minuta je dovoljno'),
                $this->t('Short lessons between two meetings.', 'Kratke lekcije između dva sastanka.'),
                '',
                'normal',
                'accent',
                'clock',
            ],
            [$this->t('At your own desk', 'Za vlastitim stolom'), '', 'typing.jpg', 'normal', 'accent', ''],
            [
                $this->t('A certificate for every topic', 'Certifikat za svaku temu'),
                $this->t('Ready for the next audit.', 'Spremno za sljedeću provjeru.'),
                '',
                'normal',
                'brand',
                'certificate',
            ],
            [$this->t('Notes that stay', 'Bilješke koje ostaju'), '', 'pencil.jpg', 'normal', 'accent', ''],
        ])];
        $blocks[] = ['continue_learning', ['title' => $this->t('Continue where you stopped', 'Nastavite gdje ste stali')]];
        $blocks[] = ['course_starts', [
            'title' => $this->t('Starting soon', 'Uskoro počinje'),
            'subtitle' => $this->t(
                'Places are limited, so book in time.',
                'Broj mjesta je ograničen, prijavite se na vrijeme.'
            ),
            'button_text' => $this->t('All courses', 'Svi kursevi'),
            'button_link' => $courses,
        ]];
        $blocks[] = ['learning_path', [
            'title' => $this->t('The path of a new colleague', 'Put nove kolegice ili kolege'),
            'subtitle' => $this->t(
                'Four steps from the first morning to the first review.',
                'Četiri koraka od prvog jutra do prvog razgovora o radu.'
            ),
            'items' => 4,
        ] + $this->items(['title', 'body'], [
            [
                $this->t('Welcome', 'Dobrodošlica'),
                $this->t('Company, people and tools in one hour.', 'Firma, ljudi i alati za jedan sat.'),
            ],
            [
                $this->t('Safe work', 'Siguran rad'),
                $this->t('The rules that protect everyone.', 'Pravila koja štite sve.'),
            ],
            [
                $this->t('Your role', 'Vaša uloga'),
                $this->t('The knowledge you need for your own tasks.', 'Znanje koje vam treba za vlastite zadatke.'),
            ],
            [
                $this->t('After 90 days', 'Nakon 90 dana'),
                $this->t('A talk about what works and what comes next.', 'Razgovor o tome šta ide dobro i šta slijedi.'),
            ],
        ])];
        $blocks[] = ['compare', [
            'title' => $this->t('How do we learn best?', 'Kako najbolje učimo?'),
            'subtitle' => $this->t(
                'Three ways, one goal. Choose what suits the topic.',
                'Tri načina, jedan cilj. Odaberite šta odgovara temi.'
            ),
            'column_1' => $this->t('Online', 'Na mreži'),
            'column_2' => $this->t('Mixed', 'Kombinovano'),
            'column_3' => $this->t('In the classroom', 'U učionici'),
            'highlight' => '2',
            'items' => 4,
        ] + $this->items(['title', 'value_1', 'value_2', 'value_3'], [
            [
                $this->t('Time of your choice', 'Vrijeme po izboru'),
                '+',
                $this->t('partly', 'djelimično'),
                '-',
            ],
            [
                $this->t('Talk with the trainer', 'Razgovor s trenerom'),
                $this->t('in the forum', 'na forumu'),
                '+',
                '+',
            ],
            [
                $this->t('Group size', 'Veličina grupe'),
                $this->t('any', 'bilo koja'),
                $this->t('up to 30', 'do 30'),
                $this->t('up to 15', 'do 15'),
            ],
            [
                $this->t('Best for', 'Najbolje za'),
                $this->t('rules and basics', 'pravila i osnove'),
                $this->t('new tools', 'nove alate'),
                $this->t('teamwork', 'timski rad'),
            ],
        ])];
        $blocks[] = ['action_panels', [
            'panel_1_title' => $this->t('For managers', 'Za rukovodioce'),
            'panel_1_text' => $this->t(
                'See who has finished which training and what is still open.',
                'Pogledajte ko je završio koju obuku i šta je još otvoreno.'
            ),
            'panel_1_button_text' => $this->t('Open the dashboard', 'Otvori kontrolnu ploču'),
            'panel_1_button_url' => $dashboard,
            'panel_2_title' => $this->t('For trainers', 'Za trenere'),
            'panel_2_text' => $this->t(
                'Share your knowledge. We help you turn it into a course.',
                'Podijelite svoje znanje. Pomažemo vam da ga pretvorite u kurs.'
            ),
            'panel_2_button_text' => $this->t('Suggest a course', 'Predloži kurs'),
            'panel_2_button_url' => $support,
        ]];
        $blocks[] = ['faqs', [
            'title' => $this->t('Questions and answers', 'Pitanja i odgovori'),
            'slidesnumber' => 3,
        ] + $this->items(['faq_title', 'faq_html'], [
            [
                $this->t('May I learn during working hours?', 'Smijem li učiti u radno vrijeme?'),
                $this->html($this->t(
                    'Yes. Agree on the time with your manager and enter it in the calendar.',
                    'Da. Dogovorite vrijeme s rukovodiocem i upišite ga u kalendar.'
                )),
            ],
            [
                $this->t('Where are my certificates?', 'Gdje su moji certifikati?'),
                $this->html($this->t(
                    'In the course you have finished. You can download them there at any time.',
                    'U kursu koji ste završili. Tamo ih možete preuzeti u svakom trenutku.'
                )),
            ],
            [
                $this->t('Who helps me with problems?', 'Ko mi pomaže ako nešto ne radi?'),
                $this->html($this->t(
                    'Write to support. You get an answer on the same working day.',
                    'Pišite podršci. Odgovor dobijate istog radnog dana.'
                )),
            ],
        ])];
        return $blocks;
    }

    /**
     * Value of a field with an editor.
     *
     * @param string $text Plain text.
     * @return array
     */
    private function html(string $text): array {
        return ['text' => \html_writer::tag('p', s($text)), 'format' => FORMAT_HTML];
    }
}
