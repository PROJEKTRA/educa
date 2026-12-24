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
 * Home page of a school or a faculty.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class school extends page {
    /**
     * Settings of the Educa theme that go with the page.
     *
     * @return array
     */
    public function theme(): array {
        return [
            'headerstyle' => '6',
            'footerstyle' => '3',
            'headerctatext' => $this->t('Apply now', 'Prijavi se'),
            'headerctaurl' => $this->url('/course/index.php'),
            'footercall' => $this->t('Visit us on the open day', 'Posjetite nas na danu otvorenih vrata'),
        ];
    }

    /**
     * The blocks in their order.
     *
     * @return array
     */
    public function blocks(): array {
        $courses = $this->url('/course/index.php');
        $calendar = $this->url('/calendar/view.php');
        $blocks = [];
        $blocks[] = ['hero_4', [
            'title' => $this->t('A place to think, ask and grow', 'Mjesto za razmišljanje, pitanja i rast'),
            'subtitle' => $this->t(
                'Study with teachers who know your name, in small groups and modern classrooms.',
                'Učite s nastavnicima koji vas znaju po imenu, u malim grupama i modernim učionicama.'
            ),
            'button_text' => $this->t('See the study programmes', 'Pogledaj studijske programe'),
            'button_url' => $courses,
            'image' => 'library.jpg',
            'items' => 4,
        ] + $this->items(['title', 'icon'], [
            [$this->t('Lectures by day and evening', 'Predavanja danju i navečer'), 'clock'],
            [$this->t('Groups of up to 20', 'Grupe do 20 osoba'), 'users'],
            [$this->t('Practice with partners', 'Praksa kod partnera'), 'handshake'],
            [$this->t('Library open every day', 'Biblioteka otvorena svaki dan'), 'book'],
        ])];
        $blocks[] = ['boxes', [
            'title' => $this->t('What are you looking for?', 'Šta tražite?'),
            'items' => 4,
        ] + $this->items(['title', 'body', 'link', 'icon'], [
            [
                $this->t('Admission', 'Upis'),
                $this->t('Deadlines, documents and the entrance exam.', 'Rokovi, dokumenti i prijemni ispit.'),
                $courses,
                'clipboard-check',
            ],
            [
                $this->t('Courses online', 'Kursevi na mreži'),
                $this->t('Materials, tasks and results in one place.', 'Materijali, zadaci i rezultati na jednom mjestu.'),
                $courses,
                'laptop',
            ],
            [
                $this->t('Calendar', 'Kalendar'),
                $this->t('Lectures, exams and holidays of this year.', 'Predavanja, ispiti i praznici ove godine.'),
                $calendar,
                'calendar',
            ],
            [
                $this->t('Student life', 'Studentski život'),
                $this->t('Clubs, sport, exchange and events.', 'Klubovi, sport, razmjena i događaji.'),
                $calendar,
                'heart',
            ],
        ])];
        $blocks[] = ['programs', [
            'title' => $this->t('Study programmes', 'Studijski programi'),
            'subtitle' => $this->t(
                'Every programme joins lectures, practice and a project of your own.',
                'Svaki program povezuje predavanja, praksu i vlastiti projekat.'
            ),
            'slidesnumber' => 3,
        ] + $this->items(['slide_title', 'slide_subtitle', 'file_slide'], [
            [
                $this->t('Humanities', 'Humanističke nauke'),
                $this->t('Languages, history and philosophy. Three years.', 'Jezici, historija i filozofija. Tri godine.'),
                'shelves.jpg',
            ],
            [
                $this->t('Architecture', 'Arhitektura'),
                $this->t('Design, structures and the city. Five years.', 'Projektovanje, konstrukcije i grad. Pet godina.'),
                'facade.jpg',
            ],
            [
                $this->t('Computer science', 'Računarstvo'),
                $this->t('Programming, data and networks. Three years.', 'Programiranje, podaci i mreže. Tri godine.'),
                'typing.jpg',
            ],
        ])];
        $blocks[] = ['timeline', [
            'title' => $this->t('Your way to enrolment', 'Vaš put do upisa'),
            'subtitle' => $this->t('The most important dates at a glance.', 'Najvažniji datumi na jednom mjestu.'),
            'items' => 4,
        ] + $this->items(['period', 'title', 'body'], [
            [
                $this->t('March', 'Mart'),
                $this->t('Open day', 'Dan otvorenih vrata'),
                $this->t('Meet the teachers and see the classrooms.', 'Upoznajte nastavnike i pogledajte učionice.'),
            ],
            [
                $this->t('May', 'Maj'),
                $this->t('Application', 'Prijava'),
                $this->t('Send your documents online or bring them.', 'Pošaljite dokumente putem interneta ili ih donesite.'),
            ],
            [
                $this->t('June', 'Juni'),
                $this->t('Entrance exam', 'Prijemni ispit'),
                $this->t('A free course prepares you for it.', 'Za njega vas priprema besplatan kurs.'),
            ],
            [
                $this->t('September', 'Septembar'),
                $this->t('First day', 'Prvi dan'),
                $this->t('A mentor shows you around in the first week.', 'Mentor vas prve sedmice vodi kroz školu.'),
            ],
        ])];
        $blocks[] = ['event_list_2', [
            'title' => $this->t('Coming up', 'Uskoro'),
            'subtitle' => $this->t('Lectures, exams and open days.', 'Predavanja, ispiti i dani otvorenih vrata.'),
            'button_text' => $this->t('Whole calendar', 'Cijeli kalendar'),
        ]];
        $blocks[] = ['parallax', [
            'title' => $this->t('Knowledge needs room', 'Znanju treba prostor'),
            'subtitle' => $this->t(
                'Our library offers quiet places, group rooms and help with every search.',
                'Naša biblioteka nudi mirna mjesta, sobe za grupe i pomoć pri svakoj pretrazi.'
            ),
            'button_text' => $this->t('See all courses', 'Pogledaj sve kurseve'),
            'button_link' => $courses,
            'image' => 'stairs.jpg',
        ]];
        $blocks[] = ['blog_recent', [
            'title' => $this->t('News from the school', 'Novosti iz škole'),
            'button_text' => $this->t('All news', 'Sve novosti'),
            'button_link' => $this->url('/blog/index.php'),
        ]];
        $blocks[] = ['locations', [
            'title' => $this->t('Where to find us', 'Gdje se nalazimo'),
            'items' => 2,
        ] + $this->items(['title', 'address', 'hours', 'phone', 'email', 'image'], [
            [
                $this->t('Main building', 'Glavna zgrada'),
                $this->t("1 Sample Street\n71000 Sarajevo", "Ulica primjera 1\n71000 Sarajevo"),
                $this->t('Monday to Friday, 8 am to 6 pm', 'Ponedjeljak do petak, 8 do 18 sati'),
                '+387 00 000 000',
                'info@example.com',
                'classroom.jpg',
            ],
            [
                $this->t('Library', 'Biblioteka'),
                $this->t("2 Sample Street\n71000 Sarajevo", "Ulica primjera 2\n71000 Sarajevo"),
                $this->t('Every day, 8 am to 9 pm', 'Svaki dan, 8 do 21 sat'),
                '+387 00 000 001',
                'library@example.com',
                'library.jpg',
            ],
        ])];
        return $blocks;
    }
}
