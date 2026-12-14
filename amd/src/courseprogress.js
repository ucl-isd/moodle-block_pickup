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
import Templates from 'core/templates';

export default {
    init: function(selector) {
        const elements = document.querySelectorAll(selector);
        let courseids = [];
        elements.forEach(element => {
            const courseid = element.getAttribute('data-courseid');
            if (courseid) {
                courseids.push(courseid);
            }
        });
        if (courseids.length > 0) {
            Ajax.call([{
                methodname: 'block_pickup_get_courses_progress',
                args: {courseids: courseids},
                done: function(progressData) {
                    progressData.forEach(progress => {
                        const {courseid, total, completed} = progress;
                        const element = document.querySelector(`.pickup-card[data-courseid="${courseid}"]`);
                        if (element) {
                            const percentage = Math.round((completed / total) * 100) || 0;
                            // Get the progress mustache template and render it with the current progress data.
                            return Templates.render('block_pickup/progress', {progress: percentage})
                                .then(html => {
                                    element.querySelector('.pickup-card-progress-container').innerHTML = html;
                                    // A promise needs to be returned here to ensure proper chaining.
                                    return;
                                });
                        }
                        // Return something for the forEach as we're updating directly.
                        return null;
                    });
                },
                fail: function(error) {
                    window.console.error('Failed to fetch course progress:', error);
                }
            }]);
        }
    }
};
