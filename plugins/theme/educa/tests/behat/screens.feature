@theme @theme_educa @javascript @accessibility @educa_s3
Feature: Looking at the Educa blocks
  In order to check the design
  As the developer
  I need pictures of the blocks with sample content

  Scenario Outline: Blocks <from> to <to>
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the front page shows Educa blocks "<from>" to "<to>" with sample content
    When I am on site homepage
    Then I save an Educa screenshot "blocks_<from>" of "1400" by "<height>" pixels
    And the Educa page has no layout or accessibility defects
    And every control of the Educa blocks works with the Tab key

    Examples:
      | from | to  | height |
      | 1    | 6   | 3600   |
      | 7    | 12  | 3600   |
      | 13   | 18  | 3600   |
      | 19   | 24  | 3600   |
      | 25   | 30  | 3600   |
      | 31   | 36  | 3600   |
      | 37   | 42  | 3600   |
      | 43   | 48  | 3600   |
      | 49   | 54  | 3600   |
      | 55   | 60  | 3600   |
      | 61   | 66  | 3600   |
      | 67   | 72  | 3600   |
      | 73   | 78  | 3600   |
      | 79   | 84  | 3600   |
      | 85   | 90  | 3600   |
      | 91   | 96  | 3600   |
      | 97   | 102 | 3600   |
      | 103  | 108 | 3600   |
      | 109  | 114 | 3600   |
      | 115  | 120 | 3600   |

  Scenario: Blocks on a phone
    Given the following config values are set as admin:
      | theme           | educa |
      | defaulthomepage | 0     |
      | enablemyhome    | 1     |
      | forcelogin      | 0     |
    And the following config values are set as admin:
      | footertext | Educa footer line | theme_educa |
    And the front page shows Educa blocks "20" to "27" with sample content
    When I am on site homepage
    Then I save an Educa screenshot "mobile" of "420" by "3600" pixels
    And the Educa page has no layout or accessibility defects
