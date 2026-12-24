@theme @theme_educa @javascript @accessibility
Feature: Educa blocks in the dark colour mode
  In order to read the site whatever colour mode is chosen
  As a visitor
  I need the blocks to stay readable in the dark mode of Moodle 5.3

  Background:
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the following config values are set as admin:
      | enablecolourmodes | 1    | theme_boost |
      | defaultcolourmode | dark | theme_boost |

  Scenario Outline: Blocks <from> to <to> in the dark
    Given the front page shows Educa blocks "<from>" to "<to>" with sample content
    When I am on site homepage
    Then the Educa page is dark where Moodle has a dark mode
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
    Then the Educa page is dark where Moodle has a dark mode
    And the Educa blocks with chosen colours look the same in both colour modes

    Examples:
      | from | to  |
      | 1    | 36  |
      | 37   | 72  |
      | 73   | 108 |
      | 109  | 120 |
