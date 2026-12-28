<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Version details.
 *
 * @package     block_profileselectorhtml
 * @category    blocks
 * @author      valery fremaux (valery.fremaux@gmail.com)
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$string['profileselectorhtml:addinstance'] = 'Can add instance';
$string['profileselectorhtml:myaddinstance'] = 'Can add instance to My page';
$string['profileselectorhtml:editcontent'] = 'Can edit accessible content';

// Privacy.
$string['privacy:metadata'] = 'The Profile Selector HTML Block does not directly store any personal data about any user.';

$string['blockname'] = 'HTML (on profile field selector)';
$string['pluginname'] = 'HTML (on profile field selector)';
$string['pluginname_help'] = 'Distributes content on base of values of some profile field.';
$string['newhtmlblock'] = 'New Profile Selector Html Block';
$string['leaveblanktohide'] = 'Leave blank to hide';
$string['configtitle'] = 'Visible title of the block';
$string['configprofilefield1'] = 'Profile field 1';
$string['configprofilefield2'] = 'Profile field 2';
$string['configprofilevalue1'] = 'Profile value 1';
$string['configprofilevalue2'] = 'Profile value 2';
$string['configprofileop'] = 'Operator';
$string['minus'] = '(ignore)';
$string['and'] = 'AND';
$string['or'] = 'OR';
$string['xor'] = 'OR (Excl)';
$string['configcontentwhenmatch'] = 'Block content for matching users';
$string['configcontentwhennomatch'] = 'Block content unmatching users';
$string['configcontentforall'] = 'Block content for all users';
$string['includejquery'] = 'Include JQuery';
$string['configlockcontent'] = 'Lock content for non editing users';
$string['includejquerycomment'] = 'This will include the JQuery library. (An Administrator should change this only.)';
$string['configrulename'] = 'Rule Name';
$string['other_options'] = 'Other Options';
$string['add_rule'] = 'Add new rule';
$string['editcontent'] = 'Edit content';
$string['delete'] = 'Delete Rule';
$string['rule'] = 'Rule ';
$string['confirm_delete'] = 'Are you sure you want to delete this rule?';
