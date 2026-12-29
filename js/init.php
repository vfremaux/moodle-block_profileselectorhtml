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
 * Init of the block_profileselectorhtml plugin.
 *
 * @package   block_profileselectorhtml
 * @author    Wafa Adham (admin@adham.ps)
 * @author    Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright 2012 Valery Fremaux
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require('../../../config.php');

$blockid = optional_param('bui_editid', null, PARAM_INT);
$id = optional_param('id', null, PARAM_INT);
$rc = optional_param('rc', null, PARAM_INT);

header("Content-type: text/javascript; charset=utf-8");

$coursecontext = context_course::instance($id);

require_login();

$PAGE->set_context($coursecontext);

$instance = $DB->get_record('block_instances', ['id' => $blockid]);
$block = block_instance('block_profileselectorhtml', $instance);

$rules = $DB->get_records('block_profileselectorhtml_r', ['course' => $id, 'blockid' => $blockid]);
if (count($rules) > 0) {
    $rulescount = count($rules);
} else {
    $rulescount = 1;
}

echo '$(document).ready(function(){';

echo 'var dhxAccord = new dhtmlXAccordion("rules_cont", \'dhx_web\');';

if (count($rules) > 0) {
    $i = 1;

    foreach ($rules as $rule) {
        echo 'dhxAccord.addItem("a'.$i.'", "'.$rule->name.'").attachObject("configheader'.$i.'");';
        $i++;
    }
} else {
    echo 'dhxAccord.addItem("a1", "New rule").attachObject("configheader1");';
}

// Delete button.

echo '$(\'.btn_del\').click(function(){

var delete_link = "'.$CFG->wwwroot.'/blocks/profileselectorhtml/delete.php?id='.$id.'&sesskey='.sesskey()
    .'&bui_editid='.$blockid.'&delete=";
if(confirm(\''.get_string('confirm_delete', 'block_profileselectorhtml').'\')){
    var index = $(this).attr(\'rule\');
    var ruleid = $(\'input[name=ruleid_\'+index+\']\').val();

    delete_link = delete_link + ruleid;
    window.location = delete_link;
}

});';

echo '});';

