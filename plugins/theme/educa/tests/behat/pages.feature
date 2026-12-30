@theme @theme_educa @javascript @accessibility @educa_s1
Feature: The pages of Moodle in the look of Educa
  In order to work on a site that looks the same everywhere
  As a user
  I need the course, blog, login, profile and overview pages in the design of the theme

  Background:
    Given the following config values are set as admin:
      | theme            | educa |
      | defaulthomepage  | 0     |
      | enablemyhome     | 1     |
      | enablemycourses  | 1     |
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

  Scenario: My courses as a workspace
    Given the following config values are set as admin:
      | workdashboard | 1 | theme_educa |
    And the Educa theme caches are reset
    And I log in as "student1"
    When I visit "/my/courses.php"
    Then the menu of the Educa workspace starts below the title
    And the Educa theme page has no layout or accessibility defects

  Scenario: A course and its activity as a workspace
    Given the following config values are set as admin:
      | workcourse | 1 | theme_educa |
    And the Educa theme caches are reset
    When I am on the "WEB" "course" page logged in as "student1"
    Then the menu of the Educa workspace leaves room for the content
    And I save an Educa screenshot "page_workcourse" of "1400" by "1800" pixels
    And I save an Educa screenshot "phone_workcourse" of "420" by "1800" pixels
    And the Educa theme page has no layout or accessibility defects
    And I am on the "Your first page" "assign activity" page
    And the menu of the Educa workspace leaves room for the content
    And I save an Educa screenshot "page_workactivity" of "1400" by "1800" pixels
    And the Educa theme page has no layout or accessibility defects

  Scenario: The blocks at the side stand open as a column on the public pages of a wide screen
    Given the following config values are set as admin:
      | sidecolumn | 1 | theme_educa |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | calendar_month | System       |           | course-index-*  | 1                 | side-pre      |
      | calendar_month | Course       | WEB       | course-view-*   | 0                 | side-pre      |
    And I log in as "admin"
    And I keep block drawer closed
    And I change window size to "1366x900"
    When I am on course index
    Then ".drawer.drawer-right.show" "css_element" should exist
    And "#page.show-drawer-right" "css_element" should exist
    And the Educa theme page has no layout or accessibility defects
    When I am on "Web design basics" course homepage
    Then ".drawer.drawer-right" "css_element" should exist
    And ".drawer.drawer-right.show" "css_element" should not exist
    When I change window size to "1000x900"
    And I am on course index
    Then ".drawer.drawer-right.show" "css_element" should not exist

  Scenario: The navigation of a quiz stands in the drawer of the blocks
    Given the following "activities" exist:
      | activity | name             | course | idnumber | section |
      | quiz     | Words of the web | WEB    | words    | 2       |
    And the following "question categories" exist:
      | contextlevel    | reference | name  |
      | Activity module | words     | Words |
    And the following "questions" exist:
      | questioncategory | qtype     | name     | questiontext                                 |
      | Words            | truefalse | Contrast | Dark text on a light ground is easy to read. |
    And quiz "Words of the web" contains the following questions:
      | question | page |
      | Contrast | 1    |
    And user "student1" has started an attempt at quiz "Words of the web"
    When I am on the "Words of the web > student1 > Attempt 1 > 1" "mod_quiz > attempt view" page logged in as "student1"
    Then "#mod_quiz_navblock" "css_element" should exist in the ".drawer-right" "css_element"
    And I save an Educa screenshot "page_quizattempt" of "1400" by "1200" pixels
    And I save an Educa screenshot "phone_quizattempt" of "420" by "1200" pixels
    And the Educa theme page has no layout or accessibility defects

  Scenario: The scripts of the theme do not hold up the page
    # Moodle starts its messages before their drawer is in the page when a script in between comes late.
    When I log in as "student1"
    Then "script[src*='/theme/javascript.php']" "css_element" should exist
    And "script[src*='/theme/javascript.php']:not([defer])" "css_element" should not exist

  Scenario Outline: Styles of the footer, the blog, the title band and the course page
    Given the following config values are set as admin:
      | footerstyle     | <footer>                                                   | theme_educa |
      | blogstyle       | <blog>                                                     | theme_educa |
      | titleband       | <band>                                                     | theme_educa |
      | coursestyle     | <course>                                                   | theme_educa |
      | footercall      | Ready to start learning?                                   | theme_educa |
      | headerctatext   | All courses                                                | theme_educa |
      | headerctaurl    | /course/index.php                                          | theme_educa |
      | headeremail     | info@example.com                                           | theme_educa |
      | headerphone     | +387 33 123 456                                            | theme_educa |
      | social_facebook | https://example.com/f                                      | theme_educa |
      | social_youtube  | https://example.com/y                                      | theme_educa |
      | footertitle1    | Courses                                                    | theme_educa |
      | footerbody1     | <p><a href="/course/index.php">Design and business</a></p> | theme_educa |
      | footertitle2    | Help                                                       | theme_educa |
      | footerbody2     | <p><a href="/user/profile.php">Your profile</a></p>        | theme_educa |
      | footermenu      | Catalogue\|/course/index.php                               | theme_educa |
      | footertext      | Educa footer line                                          | theme_educa |
      | backtotop       | 1                                                          | theme_educa |
    And I log in as "student1"
    When I visit "/blog/index.php"
    Then I should see "Ready to start learning?" in the ".educa-footer--<footer>" "css_element"
    And ".educa-blog-<blog>" "css_element" should exist
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "style_<footer>" of "1400" by "2200" pixels
    And the Tab key walks through the whole Educa page
    And I save an Educa screenshot "stylephone_<footer>" of "420" by "3400" pixels
    And I am on "WEB" course homepage
    And ".educa-coursepage-<course>" "css_element" should exist
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "stylecourse_<footer>" of "1400" by "1400" pixels
    And the Tab key walks through the whole Educa page

    Examples:
      | footer | blog | band  | course |
      | 1      | 1    | none  | 1      |
      | 2      | 2    | small | 2      |
      | 3      | 3    | large | 3      |
      | 4      | 4    | none  | 1      |
      | 5      | 5    | small | 2      |
      | 6      | 6    | large | 3      |
      | 7      | 1    | large | 1      |
      | 8      | 2    | large | 2      |
      | 9      | 3    | large | 3      |
      | 10     | 4    | small | 2      |

  Scenario: The top bar of an administrator who is logged in as somebody else
    Given I am on the "student1" "user > profile" page logged in as "admin"
    When I follow "Log in as"
    And I visit "/blog/index.php"
    Then ".navbar .usermenu .realuser" "css_element" should exist
    And the Educa theme page has no layout or accessibility defects

  Scenario: Chosen entries of a search field are readable on a dark second colour
    Given the following config values are set as admin:
      | secondarycolor | #12305c | theme_educa |
    And the Educa theme caches are reset
    When I am on the "WEB" "course editing" page logged in as "admin"
    Then ".form-autocomplete-selection .badge" "css_element" should exist
    # Only the contrast: the field of Moodle has a role of its own that axe does not like.
    And the page should meet "wcag143" accessibility standards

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
