@theme @theme_educa @javascript @accessibility @educa_s3
Feature: Educa blocks in the dark colour mode
  In order to read the site whatever colour mode is chosen
  As a visitor
  I need the blocks to stay readable in the dark mode of Moodle 5.3 and in that of Educa before it

  Background:
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the following config values are set as admin:
      | enablecolourmodes | 1    | theme_boost |
      | defaultcolourmode | dark | theme_boost |
    And the following config values are set as admin:
      | darkmode | dark | theme_educa |
    And the Educa theme caches are reset

  Scenario Outline: Blocks <from> to <to> in the dark
    Given the front page shows Educa blocks "<from>" to "<to>" with sample content
    When I am on site homepage
    Then the Educa page is dark
    And the Educa page has no layout or accessibility defects

    Examples:
      | from | to  |
      | 1    | 18  |
      | 19   | 36  |
      | 37   | 54  |
      | 55   | 72  |
      | 73   | 90  |
      | 91   | 108 |
      | 109  | 120 |

  Scenario Outline: Blocks <from> to <to> keep the colours an editor chose
    Given the front page shows Educa blocks "<from>" to "<to>" with chosen colours
    When I am on site homepage
    Then the Educa page is dark
    And the Educa blocks with chosen colours look the same in both colour modes

    Examples:
      | from | to  |
      | 1    | 36  |
      | 37   | 72  |
      | 73   | 108 |
      | 109  | 120 |

  Scenario Outline: The pages of Moodle in the dark
    Given the following "categories" exist:
      | name   | category | idnumber |
      | Design | 0        | design   |
      | Colour | design   | colour   |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Drawing  | drawing   | colour   |
    And the following "activities" exist:
      | activity | course  | name       | idnumber | intro                |
      | assign   | drawing | First page | first    | Draw a circle first. |
    And I log in as "admin"
    When I am on the "<name>" "<page>" page
    Then the Educa page is dark
    And the Educa theme page has no layout or accessibility defects

    Examples:
      | name       | page            |
      | Drawing    | course          |
      | First page | assign activity |

  Scenario: The arrows of the course list can be seen in the dark
    Given the following "categories" exist:
      | name   | category | idnumber |
      | Design | 0        | design   |
      | Colour | design   | colour   |
    When I visit "/course/index.php"
    Then the Educa page is dark
    And the arrows of the course categories can be seen

  Scenario: The help button can be seen in the dark
    When I visit "/course/index.php"
    Then the Educa page is dark
    And the question mark of the help button can be seen

  Scenario: A person chooses the colour mode and keeps it
    Given the following "users" exist:
      | username | firstname | lastname |
      | jill     | Jill      | Hall     |
    And the following config values are set as admin:
      | headercolour | #06122b | theme_educa |
    And the Educa theme caches are reset
    And I log in as "jill"
    And the menu with the colour modes can be seen
    When I choose the colour mode "light"
    Then the Educa page is light
    And the menu with the colour modes can be seen
    And I reload the page
    And the Educa page is light
    And I choose the colour mode "dark"
    And the Educa page is dark
