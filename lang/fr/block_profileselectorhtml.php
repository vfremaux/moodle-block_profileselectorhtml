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

$string['profileselectorhtml:addinstance'] = 'Peut ajouter une instance';
$string['profileselectorhtml:myaddinstance'] = 'Peut ajouter une instance aux pages personnalisées';
$string['profileselectorhtml:editcontent'] = 'Peut éditer les rubriques accessibles';

$string['blockname'] = 'HTML (sur selecteur de valeur de profil)';
$string['pluginname'] = 'HTML (sur selecteur de valeur de profil)';
$string['pluginname_help'] = 'Pour distribuer des contenu libres différents suivant le contenu d\'un champ de profil.';
$string['newhtmlblock'] = 'Nouveau bloc Html sur valeur de profil';
$string['leaveblanktohide'] = 'Laisser vide pour cacher';
$string['configtitle'] = 'Titre visible du bloc';
$string['configprofilefield1'] = 'Champ de profil 1';
$string['configprofilefield2'] = 'Champ de profil 2';
$string['configprofilevalue1'] = 'Valeur de profil 1';
$string['configprofilevalue2'] = 'Valeur de profil 2';
$string['configprofileop'] = 'Operateur';
$string['minus'] = '(ignorer)';
$string['and'] = 'ET';
$string['or'] = 'OU';
$string['xor'] = 'OU (Excl)';
$string['configcontentwhenmatch'] = 'Contenu pour les usagers conformes';
$string['configcontentwhennomatch'] = 'Contenu si aucune règle ne s\'active';
$string['configcontentforall'] = 'Contenu pour tous les usagers';
$string['editcontent'] = 'Editer le contenu';
$string['configlockcontent'] = 'Verrouiller le contenu pour les utilisateurs non éditeurs';
$string['includejquery'] = 'Inclure JQuery';
$string['includejquerycomment'] = 'Ceci incluera la librairie JQuery. (Réglage administrateur uniquement.)';
$string['configrulename'] = 'Régle ';
$string['rule'] = 'Régle';
$string['other_options'] = 'Autre option';
$string['add_rule'] = 'Ajouter une nouvelle règle';
$string['delete'] = 'Supprimer une règle';
$string['confirm_delete'] = 'Etes vous sûr de vouloir supprimer cette règle ?';
