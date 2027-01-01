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
 * @author      valery fremaux (valery.fremaux@gmail.com)
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright 2012 Valery Fremaux
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

require_once($CFG->dirroot.'/blocks/profileselectorhtml/extralib/lib.php');
require_once($CFG->dirroot.'/lib/filelib.php');

/**
 * Block profileselectorhtml class.
 * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
 */
class block_profileselectorhtml extends block_base {
    /**
     * Standard initialization.
     */
    public function init() {
        $this->title = get_string('blockname', 'block_profileselectorhtml');
    }

    /**
     * Where the block can be added.
     * @return array
     */
    public function applicable_formats() {
        return ['all' => true];
    }

    /**
     * Instance specialization.
     */
    public function specialization() {
        if (isset($this->config->title)) {
            $this->title = format_string($this->config->title);
        } else {
            $this->title = format_string(get_string('newhtmlblock', 'block_profileselectorhtml'));
        }
    }

    /**
     * Tells if several instances are allowed on a page.
     * @return bool
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Content is trusted.
     * @return bool
     */
    public function content_is_trusted() {
        global $SCRIPT;

        if (!$context = context::instance_by_id($this->instance->parentcontextid)) {
            return false;
        }

        // Find out if this block is on the profile page.
        if ($context->contextlevel == CONTEXT_USER) {
            if ($SCRIPT === '/my/index.php') {
                /*
                 * this is exception - page is completely private, nobody else may see content there
                 * that is why we allow JS here
                 */
                return true;
            } else {
                // No JS on public personal pages, it would be a big security issue.
                return false;
            }
        }
        return true;
    }

    /**
     * Block content.
     * @return mixed
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function get_content() {
        global $DB, $COURSE;

        if ($this->content !== null) {
            return $this->content;
        }

        if (!isloggedin()) {
            return '';
        }

        $filteropt = new stdClass();
        $filteropt->overflowdiv = true;
        if ($this->content_is_trusted()) {
            // Fancy html allowed only on course, category and system blocks.
            $filteropt->noclean = true;
        }

        $blockcontext = context_block::instance($this->instance->id);
        $coursecontext = context_course::instance($COURSE->id);
        $streditcontent = get_string('editcontent', 'block_profileselectorhtml');

        $this->content = new stdClass();

        if (!isset($this->config)) {
            $this->config = new StdClass();
        }

        $this->config->text_all = file_rewrite_pluginfile_urls(
            @$this->config->text_all,
            'pluginfile.php',
            $this->context->id,
            'block_profileselectorhtml',
            'text_all',
            null
        );
        $this->config->text_nomatch = file_rewrite_pluginfile_urls(
            @$this->config->text_nomatch,
            'pluginfile.php',
            $this->context->id,
            'block_profileselectorhtml',
            'text_nomatch',
            null
        );
        $this->content->text = !empty($this->config->text_all) ? format_text($this->config->text_all, FORMAT_HTML, $filteropt) : '';

        // Now we add the matching rules text.
        $rules = $DB->get_records('block_profileselectorhtml_r', ['course' => $COURSE->id, 'blockid' => $this->instance->id]);

        if ($rules) {
            $res = false;
            $matchcount = 0;
            foreach ($rules as $rule) {
                $res = self::check_rule_match($rule);

                if (@$res) {
                    $matchcount++;
                    $rule->text_match = file_rewrite_pluginfile_urls(
                        $rule->text_match,
                        'pluginfile.php',
                        $this->context->id,
                        'block_profileselectorhtml',
                        'text_match',
                        $matchcount
                    );
                    $this->content->text .= format_text(@$rule->text_match, FORMAT_HTML, $filteropt);
                }
            }

            if (
                ((has_capability('moodle/course:manageactivities', $coursecontext)) ||
                    (has_capability('block/profileselectorhtml:editcontent', $blockcontext) &&
                            !@$this->config->lockcontent)) && $matchcount > 0
            ) {
                $params = ['sesskey' => sesskey(), 'id' => $this->instance->id, 'course' => $COURSE->id];
                $editcontenturl = new moodle_url('/blocks/profileselectorhtml/edit.php', $params);
                $this->content->footer = ' <a href="'.$editcontenturl.'">'.$streditcontent.'</a>';
            }
            if (!$res) {
                $this->config->text_nomatch = file_rewrite_pluginfile_urls(
                    $this->config->text_nomatch,
                    'pluginfile.php',
                    $this->context->id,
                    'block_profileselectorhtml',
                    'text_nomatch',
                    null
                );
                $this->content->text .= format_text(@$this->config->text_nomatch, FORMAT_HTML, $filteropt);
            }
        }

        unset($filteropt); // Memory footprint.
        return $this->content;
    }

    /**
     * Serialize and store config data
     */
    public function instance_config_save($data, $nolongerused = false) {
        global $DB, $COURSE;

        $config = clone($data);

        // Delete all.
        $DB->delete_records('block_profileselectorhtml_r', ['course' => $COURSE->id, 'blockid' => $this->instance->id]);

        // Store the rules.

        for ($i = 1; $i <= optional_param('rc', 1, PARAM_INT); $i++) {
            $rule = new stdClass();

            $rulename = 'rulename'.$i;
            $rule->name = $data->{$rulename};

            if (empty($data->{$rulename})) {
                continue;
            }

            $field1 = 'field1_'.$i;
            $rule->field1 = $data->{$field1};

            $op1 = 'op1_'.$i;
            $rule->op1 = $data->{$op1};

            $value1 = 'value1_'.$i;
            $rule->value1 = $data->{$value1};

            $op = 'op'.$i;
            $rule->operation = $data->{$op};

            $field2 = 'field2_'.$i;
            $rule->field2 = $data->{$field2};

            $op2 = 'op2_'.$i;
            $rule->op2 = $data->{$op2};

            $value2 = 'value2_'.$i;
            $rule->value2 = $data->{$value2};

            $textmatch = 'text_match_'.$i;
            $rule->text_match = file_save_draft_area_files(
                $data->{$textmatch}['itemid'],
                $this->context->id,
                'block_profileselectorhtml',
                'text_match',
                $i,
                ['subdirs' => true],
                $data->{$textmatch}['text']
            );

            $rule->course = $COURSE->id;
            $rule->blockid = $this->instance->id;

            $DB->insert_record('block_profileselectorhtml_r', $rule);
        }

        $config->text_all = file_save_draft_area_files(
            $data->text_all['itemid'],
            $this->context->id,
            'block_profileselectorhtml',
            'text_all',
            0,
            ['subdirs' => true],
            $data->text_all['text']
        );
        $config->format_text_all = (!isset($data->text_all['format'])) ? FORMAT_MOODLE : $data->text_all['format'];

        $config->text_nomatch = file_save_draft_area_files(
            $data->text_nomatch['itemid'],
            $this->context->id,
            'block_profileselectorhtml',
            'text_nomatch',
            0,
            ['subdirs' => true],
            $data->text_nomatch['text']
        );
        $config->format_text_nomatch = (!isset($data->text_nomatch['format'])) ? FORMAT_MOODLE : $data->text_nomatch['format'];

        parent::instance_config_save($config, $nolongerused);
    }

    /*
     * Hide the title bar when none set..
     */
    /**
     * Hide header.
     * @return mixed
     */
    public function hide_header() {
        return empty($this->config->title);
    }


    /**
     * Check rule match.
     * @param mixed $rule
     * @return mixed
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function check_rule_match($rule) {
        global $USER, $DB;

        if (empty($rule->field1) && empty($rule->field2)) {
            $this->content->footer = '';
            return;
        }
        if (!empty($rule->field1)) {
            if (is_numeric($rule->field1) && $rule->field1 > 0) {
                $uservalue = $DB->get_field('user_info_data', 'data', ['fieldid' => $rule->field1, 'userid' => $USER->id]);
            } else {
                $stduserfield = $rule->field1;
                $uservalue = $USER->$stduserfield;
            }
        }

        if ($rule->op1 == '~=') {
            $inputs = [];
            $inputs['pattern'] = $rule->value1;
            $inputs['value'] = $uservalue;
            $expr = 'preg_match(\'/\$pattern/\', \'\$value\')';
        } else {
            $inputs = [];
            $inputs['value'] = $uservalue;
            $inputs['refvalue'] = $rule->value1;
            $expr = "\"\$value\" {$rule->op1} \"\$refvalue\"";
        }

        $res = null;
        block_profileselectorhtml_eval($expr, $inputs, $res1);

        if (!empty($rule->op)) {
            if (!empty($rule->field2)) {
                if (is_numeric($rule->field2) && $rule->field2 > 0) {
                    $params = ['fieldid' => $rule->field2, 'userid' => $USER->id];
                    $uservalue = $DB->get_field('user_info_data', 'data', $params);
                } else {
                    $stduserfield = $rule->field2;
                    $uservalue = $USER->$stduserfield;
                }
            }

            if ($rule->op2 == '~=') {
                $inputs = [];
                $inputs['value'] = $uservalue;
                $inputs['pattern'] = $rule->value2;
                $expr = '(int) preg_match(\'/\$pattern/\', \'\$uservalue\')';
            } else {
                $inputs = [];
                $inputs['value'] = $uservalue;
                $inputs['reference'] = $rule->value2;
                $expr = "\"{\$uservalue}\" {$rule->op2} \"{\$reference}\"";
            }
            block_profileselectorhtml_eval($expr, $inputs, $res2);

            if (!@$res2) {
                $res2 = 0;
            }

            if (!@$res1) {
                $res1 = 0;
            }

            $finalexpr = "(bool) (\$res1 {$rule->op} \$res2)";
            $inputs = [];
            $inputs['res1'] = $res1;
            $inputs['res2'] = $res2;
            block_profileselectorhtml_eval($finalexpr, $inputs, $res);
        } else {
            $res = @$res1;
        }

        return $res;
    }
}
