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
 * Backup profileselectorhtml block task of the block_profileselectorhtml plugin.
 *
 * @package block_profileselectorhtml
 * @subpackage backup-moodle2
 * @copyright 2003 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require_once('backup_profileselectorhtml_stepslib.php');

/**
 * Specialised backup task for the html block
 * (requires encode_content_links in some configdata attrs)
 *
 * TODO: Finish phpdocs
 */
class backup_profileselectorhtml_block_task extends backup_block_task {

    /**
     * Define my settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define my steps.
     */
    protected function define_my_steps() {
        // Block has one structure step.
        $step = new backup_profileselectorhtml_block_structure_step('profileselectorhtml_structure', 'profileselectorhtml.xml');
        $this->add_step($step);
    }

    /**
     * Get fileareas.
     * @return array
     */
    public function get_fileareas() {
        return ['text_nomatch', 'text_all', 'text_match'];
    }

    /**
     * Get configdata encoded attributes.
     * @return array
     */
    public function get_configdata_encoded_attributes() {
        return ['config_text_nomatch', 'config_text_all']; // We need to encode some attrs in configdata.
    }

    /**
     * Encode content links.
     * @param mixed $content
     * @return mixed
     */
    public static function encode_content_links($content) {
        return $content; // No special encoding of links.
    }
}
