@theme @theme_educa @javascript @accessibility @educa_s2
Feature: Layout settings of Educa
  In order to shape the site without code
  As an administrator
  I need the settings of the top bar, the login page and the course lists to change what visitors see

  Background:
    Given the following config values are set as admin:
      | theme             | educa |
      | defaulthomepage   | 0     |
      | enablemyhome      | 1     |
      | frontpageloggedin | 6     |
    And the following "courses" exist:
      | fullname      | shortname | summary                      |
      | Web design    | WEB       | Short lessons and exercises. |
      | Data analysis | DATA      | Short lessons and exercises. |
      | Marketing     | MARK      | Short lessons and exercises. |

  Scenario: Contacts and a button in the top bar
    Given the following config values are set as admin:
      | headeremail   | info@example.com  | theme_educa |
      | headerphone   | +387 33 123 456   | theme_educa |
      | headerctatext | All courses       | theme_educa |
      | headerctaurl  | /course/index.php | theme_educa |
      | footercolour  | #ffffff           | theme_educa |
    And the Educa theme caches are reset
    When I log in as "admin"
    Then the Educa contacts are in the top bar, and in the footer on narrow screens
    And the Educa theme page has no layout or accessibility defects
    And I click on "All courses" "link" in the ".educa-contacts--header" "css_element"
    And I should see "Web design"

  Scenario Outline: The login form stands where the setting says
    Given the following config values are set as admin:
      | loginposition | <position> | theme_educa |
    And the following config values are set as admin:
      | auth_instructions | Sign in with your school account. |
    And the Educa theme caches are reset
    When I visit "/login/index.php"
    Then the Educa login form is on the "<position>" side
    And I should see "Sign in with your school account."
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | position |
      | left     |
      | center   |
      | right    |

  Scenario: Effects for pictures and buttons are off until they are switched on
    Given the Educa courses have pictures
    And the following "blocks" exist:
      | blockname           | contextlevel | reference | pagetypepattern | defaultregion |
      | educa_course_finder | System       |           | site-index      | fullwidth-top |
    When I am on site homepage
    Then "body[class*='educa-fx-']" "css_element" should not exist
    And the following config values are set as admin:
      | effectframe        | 1    | theme_educa |
      | effectveil         | 1    | theme_educa |
      | effectglow         | 1    | theme_educa |
      | effectcardglow     | 1    | theme_educa |
      | effectbutton       | ring | theme_educa |
    And I visit "/login/index.php"
    And the Educa buttons carry their effects
    And the Educa theme page has no layout or accessibility defects
    And I log in as "admin"
    And I am on site homepage
    And the Educa pictures carry their effects
    And the Educa page has no layout or accessibility defects

  Scenario: The login page speaks for the site, not for Moodle
    When I visit "/login/index.php"
    Then what is typed into the password field of the Educa login page survives its rebuilding
    And I should not see "Welcome to Moodle"
    And I should not see "500M"
    And the Educa theme page has no layout or accessibility defects

  Scenario: Courses side by side on the front page, in the search and in the catalogue
    Given the following config values are set as admin:
      | coursegrid | 1 | theme_educa |
    And the Educa courses have pictures
    And the Educa theme caches are reset
    When I log in as "admin"
    And I am on site homepage
    Then the Educa courses are side by side
    And the Educa course picture stands above its text
    And the Educa theme page has no layout or accessibility defects
    And I visit "/course/index.php"
    And the Educa courses are side by side
    And I visit "/course/search.php?search=Short"
    And the Educa courses are side by side

  Scenario Outline: The colour of the top bar keeps everything on it readable
    Given the following config values are set as admin:
      | headercolour  | <colour>          | theme_educa |
      | headeremail   | info@example.com  | theme_educa |
      | headerctatext | All courses       | theme_educa |
      | headerctaurl  | /course/index.php | theme_educa |
    And the Educa theme caches are reset
    When I log in as "admin"
    Then the Educa top bar has the background "<background>"
    And the Educa main menu shows "Home"
    And the open page has one mark in the Educa main menu
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | colour  | background         |
      | #102030 | rgb(16, 32, 48)    |
      | #ffe08a | rgb(255, 224, 138) |

  Scenario Outline: Fonts of the theme are loaded from this site
    Given the following config values are set as admin:
      | textfont    | <text>    | theme_educa |
      | headingfont | <heading> | theme_educa |
    And the Educa theme caches are reset
    When I log in as "admin"
    And I am on site homepage
    Then the Educa fonts are "<textname>" and "<headingname>", loaded from this site
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | text   | heading | textname | headingname |
      |        |         | Figtree  | Figtree     |
      | lexend | poppins | Lexend   | Poppins     |

  Scenario: Price, rating, participants and last change on the courses of the catalogue
    Given the following config values are set as admin:
      | coursegrid       | 1 | theme_educa |
      | cardprice        | 1 | theme_educa |
      | cardrating       | 1 | theme_educa |
      | cardparticipants | 1 | theme_educa |
      | cardupdated      | 1 | theme_educa |
    And the Educa course "WEB" costs "49" and is rated "5"
    And the Educa courses have pictures
    And the Educa theme caches are reset
    When I log in as "admin"
    And I visit "/course/index.php"
    Then I should see "49" in the "//div[contains(@class, 'coursebox')][contains(., 'Web design')]" "xpath_element"
    And I should see "Updated" in the ".educa-cardfacts__updated" "css_element"
    And the Educa courses are side by side
    And the Educa course picture stands above its text
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_catalogue" of "1400" by "1600" pixels

  Scenario: Activities without distraction, tiles with icons and colours, the tabs of the settings
    Given the following config values are set as admin:
      | quietactivities | learners          | theme_educa |
      | footertext      | Educa footer line | theme_educa |
      | tiletitle1      | My courses        | theme_educa |
      | tiletext1       | Go on learning    | theme_educa |
      | tileurl1        | /my/courses.php   | theme_educa |
      | tileicon1       | book              | theme_educa |
      | tilecolour1     | #85ced1           | theme_educa |
      | tiletitle2      | Help              | theme_educa |
      | tileicon2       | headset           | theme_educa |
      | gradientstart   | #3a0a52           | theme_educa |
      | gradientend     | #b0186a           | theme_educa |
    And the following "users" exist:
      | username | firstname | lastname |
      | learner  | Lea       | Example  |
    And the following "course enrolments" exist:
      | user    | course | role    |
      | learner | WEB    | student |
    And the following "activities" exist:
      | activity | course | name         | content          |
      | page     | WEB    | First lesson | Read this first. |
    And the Educa theme caches are reset
    When I log in as "learner"
    And I visit "/my/"
    Then ".educa-tile__icon" "css_element" should be visible
    And I should see "Educa footer line" in the ".educa-footer" "css_element"
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_dashboard" of "1400" by "1200" pixels
    And I am on the "First lesson" "page activity" page
    And I should see "Read this first."
    And ".educa-footer" "css_element" should not exist
    And ".primary-navigation" "css_element" should not be visible
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_quiet" of "1400" by "1200" pixels
    And I log out
    And I log in as "admin"
    And I am on the "First lesson" "page activity" page
    And I should see "Educa footer line" in the ".educa-footer" "css_element"
    And I visit "/admin/settings.php?section=themesettingeduca"
    And I save an Educa screenshot "options_settings" of "1400" by "2600" pixels

  Scenario: The menu "More" of the main menu is a tidy list
    Given the Educa main menu has more entries than fit in the top bar
    When I log in as "admin"
    And I change window size to "1000x800"
    And I visit "/course/index.php"
    Then the entries of the Educa menu "More" stand one below the other without gaps

  Scenario Outline: The main menu stands in its line in headers with a row, a frame or a floating bar
    Given the following config values are set as admin:
      | headerstyle | <style> | theme_educa |
    And the Educa theme caches are reset
    When I log in as "admin"
    And I am on site homepage
    Then the Educa main menu shows "Home"
    And the open page has one mark in the Educa main menu
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "header_<style>" of "1400" by "500" pixels

    Examples:
      | style |
      | 5     |
      | 7     |
      | 8     |
      | 11    |
      | 13    |
      | 14    |

  Scenario: Fonts and backgrounds of the site
    Given the Educa site has fonts and backgrounds of its own
    And the Educa theme caches are reset
    When I visit "/login/index.php"
    Then the Educa page shows the uploaded "loginbackgroundimage"
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_ownlogin" of "1400" by "900" pixels
    And I log in as "admin"
    And I am on site homepage
    And the Educa fonts are "Educa Text" and "Educa Heading", loaded from this site
    And the Educa page shows the uploaded "backgroundimage"
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_ownfonts" of "1400" by "900" pixels

  Scenario: Pictures of the site in the top bar and in the title
    Given the following config values are set as admin:
      | logoheight | 44 | theme_educa |
    And the following config values are set as admin:
      | forcelogin | 0 |
    And the Educa site has logos and a title picture of its own
    And the Educa theme caches are reset
    When I visit "/course/index.php"
    Then the Educa top bar shows the light logo "44" pixels high, and the title its picture
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_logo" of "1400" by "700" pixels

  Scenario: A receipt of a payment
    Given the following config values are set as admin:
      | seller      | Academy Ltd             | block_educa_myorders |
      | receiptnote | This is not an invoice. | block_educa_myorders |
    And the administrator has paid "49" for the Educa course "WEB"
    When I log in as "admin"
    And I open the receipt of the last Educa payment
    Then I should see "Academy Ltd"
    And I should see "Web design"
    And I should see "This is not an invoice."
    And "Print or save as PDF" "button" should be visible
    And the Educa theme page has no layout or accessibility defects
    And I save an Educa screenshot "options_receipt" of "1000" by "900" pixels
    And the Educa receipt is ready for paper

  Scenario: Counters count up only when the effect is switched on
    Given the following config values are set as admin:
      | forcelogin | 0 |
    And the front page shows an Educa counter of "6,500"
    When I am on site homepage
    Then I should see "6,500" in the ".educa-simple_counters" "css_element"
    And "[data-educa-count] span" "css_element" should not exist
    And the following config values are set as admin:
      | effectcount | 1 | theme_educa |
    And I am on site homepage
    And the Educa counter counts up to "6,500"
    And the Educa page has no layout or accessibility defects

  Scenario: Category cards show a picture when the setting asks for it
    Given the following config values are set as admin:
      | forcelogin | 0 |
    And the Educa courses have pictures
    And the front page shows Educa category cards with pictures
    When I am on site homepage
    Then ".educa-categories__card--picture img.educa-categories__picture" "css_element" should exist
    And I should see "Courses: 3" in the ".educa-categories__card--picture" "css_element"
    And the Educa page has no layout or accessibility defects

  Scenario: The list of all courses shows the categories as cards
    Given the following config values are set as admin:
      | forcelogin | 0 |
    And the following config values are set as admin:
      | categorycards | 1 | theme_educa |
    And the following "categories" exist:
      | name   | category | idnumber |
      | Design | 0        | DES      |
    And the Educa courses have pictures
    When I am on course index
    Then "Design" "link" should exist in the ".educa-categorylist" "css_element"
    And ".educa-categorylist .educa-categories__card--picture img" "css_element" should exist
    And ".collapsible-actions" "css_element" should not be visible
    And the Educa theme page has no layout or accessibility defects
