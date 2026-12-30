@theme @theme_educa @javascript @accessibility @educa_s1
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

  Scenario: A visitor sends a form and sees the answer without scrolling
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows an Educa newsletter form on the background "#f9fafc"
    And I am on site homepage
    When I set the field "Your email" to "visitor@example.com"
    And I press "Send"
    Then I should see "Thank you, your message was sent." in the ".educa-messages" "css_element"
    And ".educa-messages" "css_element" should appear before ".educa-region--fullwidth-top" "css_element"
    And the Educa page has no layout or accessibility defects
    And I log in as "admin"
    And I visit "/local/projektra_formbuilder/manage.php"
    And I click on "Submissions" "link" in the "Newsletter" "table_row"
    And I should see "visitor@example.com"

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
