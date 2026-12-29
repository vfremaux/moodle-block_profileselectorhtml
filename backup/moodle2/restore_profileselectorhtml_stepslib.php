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
 * Define all the restore steps that wll be used by the restore_profileselectorhtml_block_task
 *
 * @package block_profileselectorhtml
 * @subpackage backup-moodle2
 * @copyright 2003 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

/**
 * Define the complete profileselectorhtml structure for restore
 * @SuppressWarnings(PHPMD.LongClassName)
 */
class restore_profileselectorhtml_block_structure_step extends restore_structure_step {

    /**
     * Define structure.
     * @return mixed
     */
    protected function define_structure() {

        $paths = [];

        $paths[] = new restore_path_element('block', '/block', true);
        $paths[] = new restore_path_element('rule', '/block/profilerules/profilerule');

        return $paths;
    }

    /**
     * Process block.
     * @param object $data
     */
    public function process_block($data) {

        if (!empty($data['profilerules']['profilerule'])) {
            foreach ($data['profilerules']['profilerule'] as $rule) {
                $this->process_profilerule($rule);
            }
        }
    }

    /**
     *
     */
    public function process_profilerule($data) {
        global $DB;

        $data  = (object) $data;

        $data->course = $this->task->get_courseid();
        $data->blockid = $this->task->get_blockid();

        $DB->insert_record('block_profileselectorhtml_r', $data);
    }

    /**
     *
     */
    protected function after_execute() {
        // Add profileselectorhtml related files, no need to match by itemname (just internally handled context).
        $this->add_related_files('block_profileselectorhtml', 'text_match', 'rule');
        $this->add_related_files('block_profileselectorhtml', 'text_nomatch', null);
        $this->add_related_files('block_profileselectorhtml', 'text_all', null);
    }
}
