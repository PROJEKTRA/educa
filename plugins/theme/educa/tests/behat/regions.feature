@theme @theme_educa @educa_s3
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

  @javascript @accessibility
  Scenario: The title band stands above the full width blocks of a page
    Given the following "blocks" exist:
      | blockname     | contextlevel | reference | pagetypepattern | showinsubcontexts | defaultregion |
      | educa_about_1 | System       |           | course-index-*  | 1                 | fullwidth-top |
    And I log in as "admin"
    When I visit "/course/index.php"
    Then I should see "Our values" in the ".educa-region--fullwidth-top" "css_element"
    And ".educa-title-first #page-header h1" "css_element" should exist
    And the Educa page has no layout or accessibility defects

  @javascript @accessibility
  Scenario: A hero that opens a page takes the place of the title band
    Given the following "courses" exist:
      | fullname | shortname |
      | Web      | WEB       |
    And the following "activities" exist:
      | activity | course | name    | idnumber |
      | page     | WEB    | Landing | PAGE1    |
    And the following "blocks" exist:
      | blockname    | contextlevel    | reference | pagetypepattern | defaultregion |
      | educa_hero_2 | Activity module | PAGE1     | mod-page-*      | fullwidth-top |
    When I am on the "PAGE1" "page activity" page logged in as "admin"
    Then ".educa-region--fullwidth-top" "css_element" should appear before "#page-header h1" "css_element"
    And "body.educa-band" "css_element" should not exist
    And the Educa page has no layout or accessibility defects

  @javascript
  Scenario: The open menus of a course cover no full width block
    Given the following "courses" exist:
      | fullname | shortname |
      | Web      | WEB       |
    And the following "blocks" exist:
      | blockname     | contextlevel | reference | pagetypepattern | defaultregion |
      | educa_about_1 | Course       | WEB       | course-view-*   | fullwidth-top |
      | online_users  | Course       | WEB       | course-view-*   | side-pre      |
    When I am on the "WEB" "course" page logged in as "admin"
    Then the open menus cover no Educa block

  @javascript
  Scenario: The editor of a course can read the bulk actions on a title band in a colour of its own
    Given the following config values are set as admin:
      | brandcolor     | #2441e7 | theme_educa |
      | secondarycolor | #ff1053 | theme_educa |
    And the Educa theme caches are reset
    And the following "courses" exist:
      | fullname | shortname |
      | Web      | WEB       |
    And I am on the "WEB" "course" page logged in as "admin"
    When I turn editing mode on
    Then the bulk actions can be read on the Educa title band

  @javascript
  Scenario: A row of courses on a ground of its own keeps the margin of the page and its colour
    Given the following "courses" exist:
      | fullname | shortname |
      | Web      | WEB       |
    And the front page shows Educa course sliders, one on the ground "#ffe08a"
    And I log in as "admin"
    When I am on site homepage
    Then the Educa course sliders share one margin, and the ground is "rgb(255, 224, 138)"
    And the Educa course cards follow the width of their region

  @javascript
  Scenario: A block in the full width region can be configured
    Given I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    Then the controls of the Educa block keep clear of the edge of the window
    And I configure the "[Educa] About (text with image)" block
    And I set the field "Title" to "Welcome to Educa"
    And I press "Save changes"
    Then I should see "Welcome to Educa" in the ".educa-region--fullwidth-top" "css_element"

  @javascript
  Scenario: The live editor shows a block as its settings are typed, and stores nothing before saving
    Given I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    When I click on ".educa-liveedit-open" "css_element" in the "[Educa] About (text with image)" "block"
    Then I should see "Live editor" in the ".educa-liveedit__bar" "css_element"
    And the Educa live editor fills the window
    And I set the field "Title" to "Typed in the live editor"
    And I switch to "educa-liveedit-frame" iframe
    And I should see "Typed in the live editor"
    And I switch to the main frame
    And no field that has the focus is behind the Educa preview
    And I click on "Style" "button" in the ".educa-liveedit__tabs" "css_element"
    And I should see "Top margin"
    And a margin chosen in the Educa live editor shows in the preview at once
    And I should not see "Where this block appears"
    And I click on "Advanced" "button" in the ".educa-liveedit__tabs" "css_element"
    And I should see "Where this block appears"
    And I click on "Hide the settings" "button"
    And "Save changes" "button" should not be visible
    And I click on "Show the settings" "button"
    And I click on "Content" "button" in the ".educa-liveedit__tabs" "css_element"
    And "Undo" "button" should exist in the ".educa-liveedit__bar" "css_element"
    And I set the field "Search the settings" to "margin"
    And I should see "Bottom margin"
    And I should not see "Title" in the "form.educa-liveedit__form" "css_element"
    And I set the field "Search the settings" to ""
    And I should see "Title" in the "form.educa-liveedit__form" "css_element"
    And I press "Cancel"
    And I should not see "Typed in the live editor"

  @javascript
  Scenario: The live editor goes from block to block of the page
    Given I log in as "admin"
    And I am on site homepage
    And I keep block drawer closed
    And I turn editing mode on
    And I click on ".educa-liveedit-open" "css_element" in the ".educa-region--fullwidth-top" "css_element"
    And the field "Blocks of this page" matches value "1. [Educa] About (text with image)"
    When I set the field "Blocks of this page" to "3. [Educa] About (text with image)"
    Then I should see "Live editor" in the ".educa-liveedit__bar" "css_element"
    And the field "Blocks of this page" matches value "3. [Educa] About (text with image)"
    And the Educa live editor fills the window
    And I press "Cancel"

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
    And I click on "Footer" "link" in the "#adminsettings" "css_element"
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

  @javascript
  Scenario: Dashboard tiles and the course details of the settings are visible
    Given the following config values are set as admin:
      | tiletitle1         | Tile of my courses | theme_educa |
      | showcoursecategory | 1                  | theme_educa |
    And the following "categories" exist:
      | name    | idnumber |
      | Design  | DES      |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Web      | WEB       | DES      |
    And I log in as "admin"
    When I visit "/my/"
    Then I should see "Tile of my courses" in the ".educa-tiles" "css_element"
    And I visit "/message/index.php"
    And ".educa-tiles" "css_element" should not exist
    And I am on "Web" course homepage
    And I should see "Design" in the ".educa-coursemeta" "css_element"
    And the entries of the Educa course menu cover nothing below it when it gets narrow

  @javascript
  Scenario: The main menu can be hidden from visitors on wide and narrow screens
    Given the following config values are set as admin:
      | primarymenu | loggedin | theme_educa |
    And the following config values are set as admin:
      | forcelogin | 0 |
    And the Educa theme caches are reset
    When I am on site homepage
    Then the Educa main menu is hidden

  @javascript
  Scenario: Course categories in the main menu and the number of views of a profile
    Given the following config values are set as admin:
      | categorymenu | 1 | theme_educa |
      | profileviews | 1 | theme_educa |
    And the following "categories" exist:
      | name      | idnumber |
      | Languages | LANG     |
    And I log in as "admin"
    When I am on site homepage
    And I change viewport size to "large"
    Then "#theme_boost-drawers-primary a[href*='categoryid=']" "css_element" should exist
    And the Educa main menu shows "Home"
    And the Educa main menu shows "Course categories"
    And I follow "Profile" in the user menu
    And I should see "Profile views"

  @javascript
  Scenario: Courses are found by text, category, price and rating
    Given the following "categories" exist:
      | name     | category | idnumber |
      | Design   | 0        | DES      |
      | Business | 0        | BUS      |
    And the following "courses" exist:
      | fullname         | shortname | category |
      | Web design       | C1        | DES      |
      | Drawing          | C2        | DES      |
      | Business English | C3        | BUS      |
    And the Educa course "C1" costs "25" and is rated "5"
    And the Educa course "C2" costs "0" and is rated "3"
    And the Educa course "C3" costs "0" and is rated "4"
    And the following "blocks" exist:
      | blockname           | contextlevel | reference | pagetypepattern | defaultregion |
      | educa_course_finder | System       |           | site-index      | fullwidth-top |
    And I log in as "admin"
    When I am on site homepage
    And I click on "Design" "button" in the ".educa-finder" "css_element"
    Then I should see "Web design" in the ".educa-finder" "css_element"
    And I should see "Drawing" in the ".educa-finder" "css_element"
    And I should not see "Business English" in the ".educa-finder .educa-grid" "css_element"
    And I click on "Free" "button" in the ".educa-finder" "css_element"
    And I should not see "Web design" in the ".educa-finder .educa-grid" "css_element"
    And I should see "Drawing" in the ".educa-finder .educa-grid" "css_element"
    And I click on "4 stars and more" "button" in the ".educa-finder" "css_element"
    And I should not see "Drawing" in the ".educa-finder .educa-grid" "css_element"
    And I click on "All" "button" in the ".educa-finder" "css_element"
    And I should see "Business English" in the ".educa-finder .educa-grid" "css_element"
    And I should not see "Drawing" in the ".educa-finder .educa-grid" "css_element"
    And I should see "Courses shown: 1" in the ".educa-finder" "css_element"
