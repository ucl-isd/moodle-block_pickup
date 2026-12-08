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
 * Completes the course progress bar for each course in the pickup block.
 *
 * @module     block_pickup/courseprogress
 * @copyright  2026 UCL {@link: https://www.ucl.ac.uk/}
 * @author     Mark Sharp <mark.sharp@ucl.ac.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';

export default {
    init: function(selector) {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            const courseid = element.getAttribute('data-courseid');
            Ajax.call([{
                methodname: 'theme_ucl_get_course_progress',
                args: { courseid: courseid },
                done: function(progress) {
                    const {total, completed} = progress;
                    const progressBar = element.querySelector('.progress-bar');
                    if (progressBar) {
                        const percentage = Math.round((completed / total) * 100) || 0;
                        progressBar.style.width = percentage + '%';
                        progressBar.setAttribute('aria-valuenow', percentage);
                        element.querySelector('small').textContent = `Progress: ${percentage}%`;
                    }
                },
                fail: function(error) {
                    window.console.error('Failed to fetch course progress:', error);
                }
            }]);
        });
    }
};
