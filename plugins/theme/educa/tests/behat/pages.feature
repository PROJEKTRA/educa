@theme @theme_educa @javascript @accessibility
Feature: The pages of Moodle in the look of Educa
  In order to work on a site that looks the same everywhere
  As a user
  I need the course, blog, login, profile and overview pages in the design of the theme

  Background:
    Given the following config values are set as admin:
      | theme            | educa |
      | defaulthomepage  | 0     |
      | enablemyhome     | 1     |
      | forcelogin       | 0     |
      | enablecompletion | 1     |
      | bloglevel        | 5     |
    And the following "categories" exist:
      | name        | category | idnumber |
      | Design      | 0        | DES      |
      | Business    | 0        | BUS      |
      | Photography | DES      | PHO      |
    And the following "users" exist:
      | username | firstname | lastname | email            | city     | country | description                                   |
      | teacher1 | Tara      | Lind     | tara@example.com | Sarajevo | BA      | Designer with many years in web projects.     |
      | student1 | Sam       | Berg     | sam@example.com  | Tuzla    | BA      | Learns web design next to a job in an office. |
    And the following "courses" exist:
      | fullname                       | shortname | category | enablecompletion | numsections | summary                                                           |
      | Web design basics              | WEB       | DES      | 1                | 3           | Short lessons and exercises that you can finish in a lunch break. |
      | Photography from frame to edit | PHOTO     | PHO      | 1                | 3           | Learn to see the light, set the camera and finish the picture.    |
      | Data analysis for beginners    | DATA      | BUS      | 1                | 3           | Tables, charts and the questions behind the numbers.              |
      | Project management             | PROJ      | BUS      | 1                | 3           | Plan the work, lead a team and keep the date.                     |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | WEB    | editingteacher |
      | teacher1 | DATA   | editingteacher |
      | student1 | WEB    | student        |
      | student1 | DATA   | student        |
    And the following "activities" exist:
      | activity | name                 | course | section | completion | intro                                   |
      | forum    | Questions and ideas  | WEB    | 0       | 1          | Ask here, everybody helps.              |
      | page     | Colours and contrast | WEB    | 1       | 1          | How to choose colours that can be read. |
      | assign   | Your first page      | WEB    | 1       | 1          | Hand in the draft of a page.            |
      | quiz     | What you know so far | WEB    | 2       | 1          | Ten short questions.                    |
    And the following "core_blog > entries" exist:
      | subject                      | body                                                                       | user     |
      | Five habits of good learners | <p>Small steps every day bring more than one long evening a week.</p>      | teacher1 |
      | How we plan a new course     | <p>Every course starts with one question: what can you do at the end?</p>  | teacher1 |
      | What a certificate is worth  | <p>Employers ask for work samples. A certificate opens the first door.</p> | student1 |
    And the Educa courses have pictures

  Scenario Outline: Pages for everybody
    When I visit "<address>"
    Then I save an Educa screenshot "page_<name>" of "1400" by "1800" pixels
    And I save an Educa screenshot "phone_<name>" of "420" by "1800" pixels
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | name      | address                     |
      | login     | /login/index.php            |
      | catalogue | /course/index.php           |
      | search    | /course/search.php?search=a |

  Scenario Outline: Pages of a person who is logged in
    Given I log in as "student1"
    When I visit "<address>"
    Then I save an Educa screenshot "page_<name>" of "1400" by "1800" pixels
    And I save an Educa screenshot "phone_<name>" of "420" by "1800" pixels
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | name      | address           |
      | dashboard | /my/              |
      | mycourses | /my/courses.php   |
      | profile   | /user/profile.php |
      | blog      | /blog/index.php   |

  Scenario Outline: Pages of a course
    When I am on the "<object>" "<type>" page logged in as "student1"
    Then I save an Educa screenshot "page_<name>" of "1400" by "1800" pixels
    And I save an Educa screenshot "phone_<name>" of "420" by "1800" pixels
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | name     | object               | type            |
      | course   | WEB                  | course          |
      | enrol    | PHOTO                | course          |
      | activity | Colours and contrast | page activity   |
      | forum    | Questions and ideas  | forum activity  |
      | assign   | Your first page      | assign activity |
