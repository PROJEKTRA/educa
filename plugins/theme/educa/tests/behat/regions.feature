@theme @theme_educa
Feature: Educa block regions
  In order to build landing pages
  As an administrator
  I need Educa blocks to appear in the regions of the theme

  Background:
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And the following "blocks" exist:
      | blockname     | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion    |
      | educa_about_1 | System       |           | site-index      | 1                 | fullwidth-top    |
      | educa_about_1 | System       |           | site-index      | 1                 | above-content    |
      | educa_about_1 | System       |           | site-index      | 1                 | below-content    |
      | educa_about_1 | System       |           | site-index      | 1                 | fullwidth-bottom |

  @javascript
  Scenario: Blocks appear in every region of the front page
    Given I log in as "admin"
    When I am on site homepage
    Then I should see "Our values" in the ".educa-region--fullwidth-top" "css_element"
    And I should see "Our values" in the ".educa-region--above-content" "css_element"
    And I should see "Our values" in the ".educa-region--below-content" "css_element"
    And I should see "Our values" in the ".educa-region--fullwidth-bottom" "css_element"

  @javascript
  Scenario: A block in the full width region can be configured
    Given I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    When I configure the "[Educa] About (text with image)" block
    And I set the field "Title" to "Welcome to Educa"
    And I press "Save changes"
    Then I should see "Welcome to Educa" in the ".educa-region--fullwidth-top" "css_element"

  @javascript
  Scenario: The footer text of the settings is visible on the page
    Given the following config values are set as admin:
      | footertext | Educa footer line | theme_educa |
    And I log in as "admin"
    When I am on site homepage
    Then I should see "Educa footer line" in the ".educa-footer" "css_element"

  @javascript
  Scenario: An administrator sets the footer text on the settings page of the theme
    Given I log in as "admin"
    And I visit "/admin/settings.php?section=themesettingeduca"
    And I set the field "Footer text" to "Set on the settings page"
    And I press "Save changes"
    When I am on site homepage
    Then I should see "Set on the settings page" in the ".educa-footer" "css_element"

  @javascript
  Scenario: The footer text is also visible on an administration page
    Given the following config values are set as admin:
      | footertext | Educa footer line | theme_educa |
    And I log in as "admin"
    When I visit "/admin/search.php"
    Then I should see "Educa footer line" in the ".educa-footer" "css_element"
