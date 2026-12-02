<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\repository;

interface priority_repository_interface
{
	/**
	 * Get manual priorities for a single template event.
	 *
	 * @param string $event_name Template event location, e.g. event/navbar_header_quick_links_after
	 * @return array Extension name => priority
	 */
	public function get_for_event($event_name);

	/**
	 * Get all manual priorities.
	 *
	 * @return array Event name => extension name => priority
	 */
	public function get_all();

	/**
	 * Save manual priorities for a single template event.
	 *
	 * Only rows of currently active extensions are replaced. Rows belonging to
	 * extensions which no longer provide the event are left untouched.
	 *
	 * @param string $event_name Template event location
	 * @param array $priorities Extension name => priority
	 * @param array $active_ext_names Extension names which currently provide this event
	 * @return void
	 */
	public function save_event_priorities($event_name, array $priorities, array $active_ext_names);

	/**
	 * Delete all manual priorities for a template event.
	 *
	 * @param string $event_name Template event location
	 * @return void
	 */
	public function delete_event($event_name);

	/**
	 * Delete a manual priority for a single extension and template event.
	 *
	 * @param string $event_name Template event location
	 * @param string $ext_name Extension name
	 * @return void
	 */
	public function delete_priority($event_name, $ext_name);

	/**
	 * Delete all manual priorities.
	 *
	 * @return void
	 */
	public function delete_all();
}
