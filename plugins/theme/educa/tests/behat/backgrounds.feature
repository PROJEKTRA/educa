@theme @theme_educa @javascript @accessibility
Feature: Text on the backgrounds chosen for Educa blocks
  In order to choose a background without choosing every other colour
  As an editor
  I need the texts of a block to stay readable on the background I choose

  Scenario Outline: Blocks <from> to <to> on <backgrounds>
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows Educa blocks "<from>" to "<to>" with <backgrounds>
    When I am on site homepage
    Then the Educa page has no layout or accessibility defects

    Examples:
      | from | to  | backgrounds        |
      | 1    | 30  | dark backgrounds   |
      | 31   | 60  | dark backgrounds   |
      | 61   | 90  | dark backgrounds   |
      | 91   | 120 | dark backgrounds   |
      | 1    | 30  | bright backgrounds |
      | 31   | 60  | bright backgrounds |
      | 61   | 90  | bright backgrounds |
      | 91   | 120 | bright backgrounds |

  Scenario Outline: Blocks <from> to <to> with white pictures
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows Educa blocks "<from>" to "<to>" with sample content
    When I am on site homepage
    Then the texts of the Educa blocks can be read on white pictures

    Examples:
      | from | to  |
      | 1    | 30  |
      | 31   | 60  |
      | 61   | 90  |
      | 91   | 120 |

  Scenario: A form on a background as light as its fields
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows an Educa newsletter form on the background "#f9fafc"
    When I am on site homepage
    Then the fields of the Educa form have a visible edge
    And the Educa page has no layout or accessibility defects

  Scenario: Heroes with a light title and no picture
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows Educa heroes with light titles and no picture
    When I am on site homepage
    Then I should see "Learn from anywhere"
    And the Educa page has no layout or accessibility defects
