<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\priority;

class priority_map
{
	/**
	 * Merge manual priorities for one template event into the priorities
	 * supplied by extensions.
	 *
	 * @param array $extension_priorities Priorities supplied by extensions
	 * @param string $event_name Template event location
	 * @param array $event_priorities Extension name => priority
	 * @return array
	 */
	public static function merge_event(array $extension_priorities, $event_name, array $event_priorities)
	{
		foreach ($event_priorities as $ext_name => $priority)
		{
			if ($priority === '' || $priority === null)
			{
				continue;
			}

			$ext_namespace = str_replace('/', '_', (string) $ext_name);
			$extension_priorities[$ext_namespace][$event_name] = (int) $priority;
		}

		return $extension_priorities;
	}

	/**
	 * Merge manual priorities into the priorities supplied by extensions.
	 *
	 * Manual values always win over extension supplied values. The extension
	 * part of the key is stored in its canonical vendor/extension form and is
	 * converted to the Twig namespace form (vendor_extension) here.
	 *
	 * @param array $extension_priorities Priorities supplied by extensions
	 * @param array $manual_priorities Manual priorities, event name => extension name => priority
	 * @return array
	 */
	public static function merge(array $extension_priorities, array $manual_priorities)
	{
		foreach ($manual_priorities as $event_name => $event_priorities)
		{
			$extension_priorities = self::merge_event($extension_priorities, $event_name, (array) $event_priorities);
		}

		return $extension_priorities;
	}
}
