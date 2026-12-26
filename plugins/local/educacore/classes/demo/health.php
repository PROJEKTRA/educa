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
 * Home page of a platform for health and community programmes: an opening with a wave, then one coloured band for every group.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class health extends page {
    /** @var string Colour of the opening and of the buttons. */
    private const PLUM = '#7a3b5d';
    /** @var string Colour of the second buttons and of the grounds of the icons. */
    private const GOLD = '#f6c453';
    /** @var string Ground of the band for children and young people. */
    private const SUN = '#ffe7a8';
    /** @var string Ground of the band for older people. */
    private const SAGE = '#c9dcd3';
    /** @var string Ground of every second card with a picture. */
    private const PINE = '#3d6b62';

    /**
     * Settings of the Educa theme that go with the page.
     *
     * @return array
     */
    public function theme(): array {
        return [
            'headerstyle' => '1',
            'footerstyle' => '1',
            'brandcolor' => self::PLUM,
            'secondarycolor' => self::GOLD,
            'headingfont' => 'lora',
            'headerctatext' => $this->t('All programmes', 'Svi programi'),
            'headerctaurl' => $this->url('/course/index.php'),
            'footercall' => $this->t('Health is made where people live', 'Zdravlje nastaje tamo gdje ljudi žive'),
        ];
    }

    /**
     * The blocks in their order.
     *
     * @return array
     */
    public function blocks(): array {
        $courses = $this->url('/course/index.php');
        $contact = $this->url('/user/contactsitesupport.php');
        $blocks = [];
        $blocks[] = ['hero_wave', [
            'title' => $this->t('Good health in every place of life', 'Dobro zdravlje na svakom mjestu života'),
            'subtitle' => $this->t(
                'Nurseries, schools, neighbourhoods and care homes: we help you make them healthier, '
                    . 'with advice, courses and people who have done it before. Taking part is free.',
                'Vrtići, škole, naselja i domovi za njegu: pomažemo vam da budu zdraviji, '
                    . 'uz savjete, kurseve i ljude koji su to već uradili. Učešće je besplatno.'
            ),
            'button_text' => $this->t('See all programmes', 'Pogledaj sve programe'),
            'button_link' => $courses,
            'image' => 'group.jpg',
            'color_bg' => self::PLUM,
            'color_shape' => self::GOLD,
        ]];
        $blocks[] = ['boxes', [
            'title' => $this->t('What you find here', 'Šta ovdje nalazite'),
            'subtitle' => $this->t(
                'Four kinds of help, alone or together, online or in your house.',
                'Četiri vrste pomoći, pojedinačno ili zajedno, na mreži ili kod vas.'
            ),
            'items' => 4,
        ] + $this->items(['title', 'body', 'icon'], [
            [
                $this->t('Personal advice', 'Lični savjet'),
                $this->t(
                    'An adviser listens first and then plans the next steps with you.',
                    'Savjetnik prvo sasluša, a zatim s vama planira sljedeće korake.'
                ),
                'comments',
            ],
            [
                $this->t('Courses at your pace', 'Kursevi vašim tempom'),
                $this->t(
                    'Short lessons for teams that have little time between two shifts.',
                    'Kratke lekcije za timove koji između dvije smjene imaju malo vremena.'
                ),
                'laptop',
            ],
            [
                $this->t('A network of houses', 'Mreža ustanova'),
                $this->t(
                    'Meet others who work on the same question and share what helped.',
                    'Upoznajte druge koji rade na istom pitanju i podijelite šta je pomoglo.'
                ),
                'handshake',
            ],
            [
                $this->t('Projects without paperwork', 'Projekti bez papirologije'),
                $this->t(
                    'Goals, tasks and dates of your project stay in one clear list.',
                    'Ciljevi, zadaci i rokovi vašeg projekta ostaju na jednom jasnom spisku.'
                ),
                'list-check',
            ],
        ])];
        $blocks[] = ['shape_cards', [
            'title' => $this->t('Growing up well', 'Zdravo odrastanje'),
            'subtitle' => $this->t(
                'For nurseries, schools and clubs: the earlier a place is healthy and safe, the longer it lasts.',
                'Za vrtiće, škole i klubove: što je mjesto ranije zdravo i sigurno, to duže traje.'
            ),
            'color_bg' => self::SUN,
            'wave' => 'both',
            'items' => 3,
        ] + $this->cards([
            [
                $this->t('The moving school', 'Škola u pokretu'),
                $this->t(
                    'Ten minutes of movement in every school day, planned with the teachers.',
                    'Deset minuta kretanja u svakom školskom danu, planirano s nastavnicima.'
                ),
                'classroom.jpg',
            ],
            [
                $this->t('Strong against addiction', 'Jaki protiv ovisnosti'),
                $this->t(
                    'Prevention for towns and schools, with materials for parents.',
                    'Prevencija za gradove i škole, s materijalima za roditelje.'
                ),
                'pencil.jpg',
            ],
            [
                $this->t('A good breakfast', 'Dobar doručak'),
                $this->t(
                    'How a nursery kitchen cooks fresh food for the same money.',
                    'Kako kuhinja vrtića za isti novac kuha svježu hranu.'
                ),
                'library.jpg',
            ],
        ], $courses)];
        $blocks[] = ['shape_cards', [
            'title' => $this->t('Living well', 'Zdrav život'),
            'subtitle' => $this->t(
                'For neighbourhoods, associations and workplaces: health grows where people meet.',
                'Za naselja, udruženja i radna mjesta: zdravlje raste tamo gdje se ljudi sreću.'
            ),
            'items' => 3,
        ] + $this->cards([
            [
                $this->t('The open neighbourhood', 'Otvoreno naselje'),
                $this->t(
                    'Walking groups, shared gardens and a room for everyone.',
                    'Grupe za šetnju, zajednički vrtovi i prostorija za sve.'
                ),
                'meeting.jpg',
            ],
            [
                $this->t('A calm mind at work', 'Miran um na poslu'),
                $this->t(
                    'What teams can do about stress before somebody falls ill.',
                    'Šta timovi mogu učiniti protiv stresa prije nego što se neko razboli.'
                ),
                'desk.jpg',
            ],
            [
                $this->t('Talking about health', 'Razgovor o zdravlju'),
                $this->t(
                    'Evenings with doctors who explain without foreign words.',
                    'Večeri s ljekarima koji objašnjavaju bez stranih riječi.'
                ),
                'typing.jpg',
            ],
        ], $courses)];
        $blocks[] = ['shape_cards', [
            'title' => $this->t('Ageing well', 'Zdravo starenje'),
            'subtitle' => $this->t(
                'For care homes and day centres: good care also looks after those who give it.',
                'Za domove i dnevne centre: dobra njega brine i o onima koji je pružaju.'
            ),
            'color_bg' => self::SAGE,
            'wave' => 'both',
            'items' => 3,
        ] + $this->cards([
            [
                $this->t('Care with respect', 'Njega s poštovanjem'),
                $this->t(
                    'Every resident is different. A course on habits, faith and family.',
                    'Svaki stanar je drugačiji. Kurs o navikama, vjeri i porodici.'
                ),
                'stairs.jpg',
            ],
            [
                $this->t('Strength for carers', 'Snaga za njegovatelje'),
                $this->t(
                    'Lifting, breaks and sleep: how a team stays healthy for years.',
                    'Podizanje, pauze i san: kako tim godinama ostaje zdrav.'
                ),
                'shelves.jpg',
            ],
            [
                $this->t('Moving every day', 'Kretanje svaki dan'),
                $this->t(
                    'Simple exercises in a chair that keep people on their feet.',
                    'Jednostavne vježbe na stolici koje ljude drže na nogama.'
                ),
                'facade.jpg',
            ],
        ], $courses)];
        $blocks[] = ['features', [
            'title' => $this->t('Why houses work with us', 'Zašto ustanove rade s nama'),
            'items' => 3,
        ] + $this->items(['title', 'icon'], [
            [$this->t('Everything in one place', 'Sve na jednom mjestu'), 'puzzle-piece'],
            [$this->t('Advisers with experience', 'Savjetnici s iskustvom'), 'award'],
            [$this->t('Free for your house', 'Besplatno za vašu ustanovu'), 'gift'],
        ])];
        $blocks[] = ['blog_recent', [
            'title' => $this->t('News from the houses', 'Novosti iz ustanova'),
            'button_text' => $this->t('All news', 'Sve novosti'),
            'button_link' => $this->url('/blog/index.php'),
        ]];
        $blocks[] = ['action_panels', [
            'panel_1_title' => $this->t('Not sure where to begin?', 'Niste sigurni odakle početi?'),
            'panel_1_text' => $this->t(
                'Tell us about your house in a few sentences. An adviser answers within three working days.',
                'Opišite nam svoju ustanovu u nekoliko rečenica. Savjetnik odgovara u roku od tri radna dana.'
            ),
            'panel_1_button_text' => $this->t('Ask for advice', 'Zatraži savjet'),
            'panel_1_button_url' => $contact,
            'panel_1_color_bg' => self::PLUM,
            'panel_2_title' => $this->t('Do you offer a programme?', 'Nudite li program?'),
            'panel_2_text' => $this->t(
                'Show it here to the houses that are looking for it.',
                'Pokažite ga ovdje ustanovama koje ga traže.'
            ),
            'panel_2_button_text' => $this->t('Present a programme', 'Predstavi program'),
            'panel_2_button_url' => $contact,
            'panel_2_color_bg' => self::SUN,
        ]];
        return $blocks;
    }

    /**
     * The cards of a band, all with the same link; their grounds take turns.
     *
     * @param array $cards List of [title, text, picture].
     * @param string $link Address the cards lead to.
     * @return array
     */
    private function cards(array $cards, string $link): array {
        $grounds = [[self::PLUM, self::GOLD], [self::PINE, self::SUN], [self::PLUM, self::GOLD]];
        $rows = [];
        foreach ($cards as $i => [$title, $body, $image]) {
            $rows[] = [$title, $body, $link, $image, $grounds[$i % 3][0], $grounds[$i % 3][1]];
        }
        return $this->items(['title', 'body', 'link', 'image', 'color', 'color_shape'], $rows);
    }
}
