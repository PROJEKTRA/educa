@theme @theme_educa
Feature: Adding an Educa block
  In order to build landing pages
  As an administrator
  I need a block added through the page to land in the full width region

  @javascript
  Scenario: Add the About block to the front page
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And I log in as "admin"
    And I am on site homepage
    And I turn editing mode on
    When I add the "[Educa] About (text with image)" block
    Then I should see "Our values" in the ".educa-region--fullwidth-top" "css_element"
