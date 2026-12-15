<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Version details
 *
 * @package     block_pickup
 * @copyright   2023 onwards University College London {@link https://www.ucl.ac.uk/}
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author      Stuart Lamour <s.lamour@ucl.ac.uk>
 */

defined('MOODLE_INTERNAL') || die();

$plugin->version   = 2026121500;        // The current plugin version (Date: YYYYMMDDXX).
$plugin->requires  = 2026100500;        // Requires Moodle 5.3.
$plugin->release   = '1.0';
$plugin->maturity  = MATURITY_STABLE;
$plugin->component = 'block_pickup';    // Full name of the plugin (used for diagnostics).
$plugin->dependencies = [
    'block_recentlyaccesseditems' => ANY_VERSION,
];
