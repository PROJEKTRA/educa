@theme @theme_educa @educa_s2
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

  @javascript
  Scenario: Configure a block that has a list of items
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | educa_features | System       |           | site-index      | 1                 | fullwidth-top |
    And I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    And I should see "Example content" in the ".educa-region--fullwidth-top" "css_element"
    And I should see "Learn at your own pace" in the ".educa-region--fullwidth-top" "css_element"
    And I configure the "[Educa] Features" block
    And the field "config_title2" matches value "Teachers who answer"
    And "input.educa-colourpick[type='color']" "css_element" should exist in the ".modal-body" "css_element"
    And I set the following fields to these values:
      | config_title  | Why Educa |
      | config_title1 | Quick     |
      | config_icon1  | book      |
    When I press "Save changes"
    Then I should see "Why Educa" in the ".educa-region--fullwidth-top" "css_element"
    And I should see "Quick" in the ".educa-region--fullwidth-top" "css_element"
    And I should not see "Example content" in the ".educa-region--fullwidth-top" "css_element"

  @javascript
  Scenario Outline: Settings of blocks with special fields can be opened and saved
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And the following "blocks" exist:
      | blockname   | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | <blockname> | System       |           | site-index      | 1                 | fullwidth-top |
    And I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    And I configure the "<title>" block
    And I set the field "config_title" to "Saved title"
    And I save the settings of the Educa block
    When I configure the "<title>" block
    Then the field "config_title" matches value "Saved title"

    Examples:
      | blockname         | title                     |
      | educa_users       | [Educa] Users             |
      | educa_form        | [Educa] Form              |
      | educa_course_categories | [Educa] Course categories |
      | educa_featured_teacher  | [Educa] Featured instructor |
      | educa_event_details     | [Educa] Event details     |
      | educa_blog_recent       | [Educa] Recent blog posts |
      | educa_course_rating     | [Educa] Course rating     |

  @javascript @accessibility
  Scenario: A configured block meets the accessibility standards
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | educa_features | System       |           | site-index      | 1                 | fullwidth-top |
    And I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    And I configure the "[Educa] Features" block
    And I set the following fields to these values:
      | config_title  | Why Educa |
      | config_title1 | Quick     |
      | config_icon1  | book      |
    And I save the settings of the Educa block
    When I turn editing mode off
    Then I should see "Quick" in the ".educa-region--fullwidth-top" "css_element"
    And the page should meet accessibility standards

  @javascript
  Scenario: A teacher chooses the instructor in the settings of a block
    Given the following config values are set as admin:
      | theme | educa |
    And the following "courses" exist:
      | fullname | shortname |
      | Web      | WEB       |
    And the following "users" exist:
      | username | firstname | lastname |
      | teacher1 | Amina     | Hodzic   |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | WEB    | editingteacher |
    And the following "blocks" exist:
      | blockname               | contextlevel | reference | pagetypepattern | defaultregion |
      | educa_course_instructor | Course       | WEB       | course-view-*   | side-pre      |
    And I am on the "Web" "course" page logged in as "teacher1"
    And I turn editing mode on
    And I configure the "[Educa] Course instructor" block
    And I expand the "User" autocomplete
    And I click on "Amina Hodzic" item in the autocomplete list
    And I press "Save changes"
    Then I should see "Amina Hodzic" in the ".block_educa_course_instructor" "css_element"

  @javascript
  Scenario: The list of the blocks to add is a library with pictures and a search
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And I log in as "admin"
    And I am on site homepage
    And I turn editing mode on
    When I click on "Add a block" "link_exact" in the ".add_block_button, [data-region='add-block-button']" "css_element"
    Then "input.educa-blocklib__search" "css_element" should exist
    And "a[data-blockname='educa_faqs'] .educa-blocklib__picture" "css_element" should exist
    And I set the field "Search the blocks" to "FAQ"
    And "a[data-blockname='educa_faqs']" "css_element" should be visible
    And "a[data-blockname='educa_hero_1']" "css_element" should not be visible
    And I set the field "Search the blocks" to "no such block"
    And I should see "No block has this name."

  @javascript
  Scenario: The live editor of a new block starts with its example
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
    And the following "blocks" exist:
      | blockname  | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | educa_faqs | System       |           | site-index      | 1                 | fullwidth-top |
    And I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    When I click on ".educa-liveedit-open" "css_element" in the "[Educa] FAQs" "block"
    Then the field "config_title" matches value "Questions we hear often"
    And I switch to "educa-liveedit-frame" iframe
    And I should see "How do I enrol in a course?"
    And I switch to the main frame
    And I press "Cancel"
