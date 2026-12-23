@theme @theme_educa @javascript @accessibility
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
