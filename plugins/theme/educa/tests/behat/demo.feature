@theme @theme_educa @local_educacore @educa_s3
Feature: Educa demo home pages
  In order to start with a finished home page
  As an administrator
  I need to set up a demo home page and take it away again

  Background:
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enableblogs     | 1     |
    And the following "categories" exist:
      | name     | category | idnumber |
      | Design   | 0        | DES      |
      | Business | 0        | BUS      |
    And the following "courses" exist:
      | fullname           | shortname | category | startdate    |
      | Web design basics  | C1        | DES      | ##tomorrow## |
      | Drawing            | C2        | DES      | ##+2 weeks## |
      | Business English   | C3        | BUS      | ##+3 weeks## |
      | Project management | C4        | BUS      | ##+4 weeks## |
    And the Educa courses have pictures
    And the following "core_blog > entries" exist:
      | subject            | body                                     | user  |
      | How to study       | <p>Short lessons beside your work.</p>   | admin |
      | Your first project | <p>What to prepare before you begin.</p> | admin |
    And the following "events" exist:
      | name     | eventtype | timestart    |
      | Open day | site      | ##tomorrow## |

  @javascript
  Scenario: An administrator sets up a demo home page and removes it
    Given I log in as "admin"
    When I visit "/local/educacore/demo.php"
    And I click on "School or faculty" "radio"
    And I press "Set up this home page"
    Then I should see "A place to think, ask and grow" in the ".educa-region--fullwidth-top" "css_element"
    And I visit "/local/educacore/demo.php"
    And I press "Remove the demo page"
    And I should see "The demo page has been removed"
    And I am on site homepage
    And I should not see "A place to think, ask and grow"

  @javascript @accessibility
  Scenario Outline: The demo home pages have no defects
    Given I log in as "admin"
    When I visit "/local/educacore/demo.php"
    And I click on "<choice>" "radio"
    And I press "Set up this home page"
    Then I should see "<title>" in the ".educa-region--fullwidth-top" "css_element"
    And the Educa page has no layout or accessibility defects
    And I save an Educa screenshot "demo_<name>" of "1400" by "7000" pixels
    And I save an Educa screenshot "demophone_<name>" of "420" by "9000" pixels

    Examples:
      | choice                      | title                                  | name    |
      | Academy that offers courses | Learn a skill you can use on Monday    | academy |
      | School or faculty           | A place to think, ask and grow         | school  |
      | Training site of a company  | Training that fits into the working day | company |
      | Platform for health and community programmes | Good health in every place of life | health |
