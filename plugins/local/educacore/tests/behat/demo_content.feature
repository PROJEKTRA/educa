@local @local_educacore
Feature: Sample content for a demo site from the administration
  In order to show a site that is not empty on a server without a command line
  As an administrator
  I need to add the sample courses with a button and take them away again

  Scenario: An administrator adds the sample content and removes it
    Given I log in as "admin"
    When I visit "/local/educacore/demo.php"
    And I press "Add the sample content"
    Then I should see "Sample content added: 4 categories, 12 courses, 3 teachers and 6 learners."
    And I should not see "Add the sample content"
    And I am on course index
    And I should see "Digital skills"
    And I visit "/local/educacore/demo.php"
    And I press "Remove the sample content"
    And I should see "The sample content has been removed."
    And I should see "Add the sample content"
    And I am on course index
    And I should not see "Digital skills"
