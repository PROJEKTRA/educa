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
 * Home page of an academy that offers courses.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class academy extends page {
    /**
     * Settings of the Educa theme that go with the page.
     *
     * @return array
     */
    public function theme(): array {
        return [
            'headerstyle' => '1',
            'footerstyle' => '1',
            'headerctatext' => $this->t('Browse courses', 'Pogledaj kurseve'),
            'headerctaurl' => $this->url('/course/index.php'),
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
        $blocks = [];
        $blocks[] = ['slider_1', [
            'slidesnumber' => 2,
            'link_1_title' => $this->t('Learn at your own pace', 'Učite vlastitim tempom'),
            'link_1_icon' => 'clock',
            'link_1_url' => $courses,
            'link_2_title' => $this->t('Teachers from practice', 'Predavači iz prakse'),
            'link_2_icon' => 'chalkboard-user',
            'link_2_url' => $courses,
            'link_3_title' => $this->t('Certificate at the end', 'Certifikat na kraju'),
            'link_3_icon' => 'certificate',
            'link_3_url' => $courses,
            'link_4_title' => $this->t('Answers within a day', 'Odgovor u roku od jednog dana'),
            'link_4_icon' => 'comments',
            'link_4_url' => $courses,
        ] + $this->items(['slide_title', 'slide_subtitle', 'slide_btn_text', 'slide_btn_url', 'file_slide'], [
            [
                $this->t('Learn a skill you can use on Monday', 'Naučite vještinu koju ćete koristiti već u ponedjeljak'),
                $this->t(
                    'Short lessons, real tasks and a teacher who looks at your work.',
                    'Kratke lekcije, stvarni zadaci i predavač koji pregleda vaš rad.'
                ),
                $this->t('Browse courses', 'Pogledaj kurseve'),
                $courses,
                'group.jpg',
            ],
            [
                $this->t('Your lunch break is long enough', 'Pauza za ručak je sasvim dovoljna'),
                $this->t(
                    'Most lessons take less than fifteen minutes and wait for you on every device.',
                    'Većina lekcija traje manje od petnaest minuta i čeka vas na svakom uređaju.'
                ),
                $this->t('See how it works', 'Pogledaj kako radi'),
                $courses,
                'typing.jpg',
            ],
        ])];
        $blocks = array_merge($blocks, $this->category_block('course_categories_3', [
            'title' => $this->t('What do you want to learn?', 'Šta želite naučiti?'),
            'subtitle' => $this->t(
                'Choose a field and see everything it has to offer.',
                'Odaberite oblast i pogledajte sve što nudi.'
            ),
            'button_text' => $this->t('All courses', 'Svi kursevi'),
            // The first four go with the categories of the sample content.
        ], ['briefcase', 'code', 'language', 'heart-pulse', 'palette', 'chart-line', 'camera', 'calculator']));
        $blocks[] = ['course_finder', [
            'title' => $this->t('Find your course', 'Pronađite svoj kurs'),
            'subtitle' => $this->t(
                'Search by a word, a field, the price or the rating of other participants.',
                'Tražite po riječi, oblasti, cijeni ili ocjeni drugih polaznika.'
            ),
        ]];
        $blocks[] = ['steps', [
            'title' => $this->t('From the first click to the certificate', 'Od prvog klika do certifikata'),
            'subtitle' => $this->t('Three steps, no paperwork.', 'Tri koraka, bez papirologije.'),
            'slidesnumber' => 3,
        ] + $this->items(['title', 'body', 'image'], [
            [
                $this->t('Enrol', 'Upišite se'),
                $this->t(
                    'Open an account, choose a course and start on the same day.',
                    'Otvorite račun, odaberite kurs i počnite isti dan.'
                ),
                'desk.jpg',
            ],
            [
                $this->t('Practise', 'Vježbajte'),
                $this->t(
                    'Every topic ends with a task, and your teacher tells you what to improve.',
                    'Svaka tema završava zadatkom, a predavač vam kaže šta da poboljšate.'
                ),
                'pencil.jpg',
            ],
            [
                $this->t('Show it', 'Pokažite'),
                $this->t(
                    'Pass the final test and download a certificate that anyone can check.',
                    'Položite završni test i preuzmite certifikat koji svako može provjeriti.'
                ),
                'library.jpg',
            ],
        ])];
        $blocks[] = ['live_counters', ['title' => $this->t('Our academy today', 'Naša akademija danas')]];
        $blocks[] = ['price_tables', [
            'title' => $this->t('One price, no surprises', 'Jedna cijena, bez iznenađenja'),
            'subtitle' => $this->t(
                'Pay for one course or learn as much as you like.',
                'Platite jedan kurs ili učite koliko god želite.'
            ),
            'slidesnumber' => 3,
        ] + $this->items(['title', 'subtitle', 'featured_text', 'price', 'button_text', 'button_link', 'features'], [
            [
                $this->t('One course', 'Jedan kurs'),
                $this->t('For a single goal', 'Za jedan cilj'),
                '',
                '49 €',
                $this->t('Choose a course', 'Odaberi kurs'),
                $courses,
                $this->t(
                    "Access for one year\nTasks with feedback\nCertificate",
                    "Pristup godinu dana\nZadaci s povratnom informacijom\nCertifikat"
                ),
            ],
            [
                $this->t('All courses', 'Svi kursevi'),
                $this->t('Per month, cancel at any time', 'Mjesečno, otkaz u svako doba'),
                $this->t('Most popular', 'Najčešći izbor'),
                '19 €',
                $this->t('Start now', 'Počni odmah'),
                $courses,
                $this->t(
                    "Every course, every month\nTasks with feedback\nAll certificates",
                    "Svaki kurs, svaki mjesec\nZadaci s povratnom informacijom\nSvi certifikati"
                ),
            ],
            [
                $this->t('Team', 'Tim'),
                $this->t('Per person and month, from five people', 'Po osobi mjesečno, od pet osoba'),
                '',
                '15 €',
                $this->t('Ask for an offer', 'Zatraži ponudu'),
                $courses,
                $this->t(
                    "Everything for each member\nReports for the manager\nOne invoice",
                    "Sve za svakog člana\nIzvještaji za rukovodioca\nJedna faktura"
                ),
            ],
        ])];
        $blocks[] = ['action_panels', [
            'panel_1_title' => $this->t('Teach with us', 'Predajte kod nas'),
            'panel_1_text' => $this->t(
                'You know your field. We take care of the site, the enrolment and the certificates.',
                'Vi poznajete svoju oblast. Mi brinemo o stranici, upisu i certifikatima.'
            ),
            'panel_1_button_text' => $this->t('Apply as a teacher', 'Prijavi se kao predavač'),
            'panel_1_button_url' => $this->url('/user/contactsitesupport.php'),
            'panel_2_title' => $this->t('Training for your team', 'Obuka za vaš tim'),
            'panel_2_text' => $this->t(
                'We put together a plan for your company and report on the progress.',
                'Sastavljamo plan za vašu firmu i izvještavamo o napretku.'
            ),
            'panel_2_button_text' => $this->t('Request an offer', 'Zatraži ponudu'),
            'panel_2_button_url' => $this->url('/user/contactsitesupport.php'),
        ]];
        $blocks[] = ['blog_recent', [
            'title' => $this->t('From our blog', 'S našeg bloga'),
            'button_text' => $this->t('All entries', 'Svi unosi'),
            'button_link' => $this->url('/blog/index.php'),
        ]];
        $blocks[] = ['subscribe', [
            'title' => $this->t('Not sure where to begin?', 'Niste sigurni odakle početi?'),
            'subtitle' => $this->t(
                'Tell us what you want to achieve and we will suggest a course.',
                'Recite nam šta želite postići i predložit ćemo vam kurs.'
            ),
            'button_text' => $this->t('Write to us', 'Pišite nam'),
            'button_url' => $this->url('/user/contactsitesupport.php'),
        ]];
        return $blocks;
    }
}
