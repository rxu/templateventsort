<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_TEMPLATEVENTSORT'					=> 'Template events priority',
	'ACP_TEMPLATEVENTSORT_EXPLAIN'			=> 'Here you can override the order in which extensions render the same template event. A higher number is rendered earlier. Leave a field empty to inherit the value supplied by the extension, or 0 if the extension does not supply one. Saving the form purges only the compiled Twig template cache.',
	'ACP_TEMPLATEVENTSORT_ALL_EXTENSIONS'	=> 'All extensions',
	'ACP_TEMPLATEVENTSORT_COLLAPSE_ALL'		=> 'Collapse all',
	'ACP_TEMPLATEVENTSORT_DOWN'				=> 'Move down',
	'ACP_TEMPLATEVENTSORT_EXPAND_ALL'		=> 'Expand all',
	'ACP_TEMPLATEVENTSORT_EFFECTIVE'		=> 'Effective',
	'ACP_TEMPLATEVENTSORT_EXTENSION'		=> 'Extension',
	'ACP_TEMPLATEVENTSORT_EXTENSIONS'		=> 'extensions',
	'ACP_TEMPLATEVENTSORT_EXT_PRIORITY'		=> 'Extension value',
	'ACP_TEMPLATEVENTSORT_FILTER'			=> 'Filter',
	'ACP_TEMPLATEVENTSORT_FILTER_EVENT'		=> 'Template event',
	'ACP_TEMPLATEVENTSORT_FILTER_EXTENSION'	=> 'Extensions',
	'ACP_TEMPLATEVENTSORT_FILTER_PLACEHOLDER'=> 'Type an event name',
	'ACP_TEMPLATEVENTSORT_FILTER_RESET'		=> 'Reset filter',
	'ACP_TEMPLATEVENTSORT_FILTERS_TITLE'	=> 'Filter template events',
	'ACP_TEMPLATEVENTSORT_INACTIVE'			=> 'Inactive manual settings',
	'ACP_TEMPLATEVENTSORT_INACTIVE_EXPLAIN'	=> 'These manual values belong to extensions which are currently disabled or no longer provide the template event. They are not used while the extension is inactive, but will apply again when it is re-enabled.',
	'ACP_TEMPLATEVENTSORT_MANUAL_BADGE'		=> 'Manual',
	'ACP_TEMPLATEVENTSORT_MANUAL_PRIORITY'	=> 'Manual value',
	'ACP_TEMPLATEVENTSORT_NO_EVENTS'		=> 'No template events were found.',
	'ACP_TEMPLATEVENTSORT_NO_MATCHES'		=> 'No template events match the current filter.',
	'ACP_TEMPLATEVENTSORT_NEXT'				=> 'Next',
	'ACP_TEMPLATEVENTSORT_NOT_ORDERED'		=> 'not ordered',
	'ACP_TEMPLATEVENTSORT_ONLY_CONFLICTS'	=> 'Only events used by more than one extension',
	'ACP_TEMPLATEVENTSORT_PAGE'				=> 'Page',
	'ACP_TEMPLATEVENTSORT_PER_PAGE'			=> 'Events per page',
	'ACP_TEMPLATEVENTSORT_PER_PAGE_EXPLAIN'	=> '0 = show all',
	'ACP_TEMPLATEVENTSORT_PREV'				=> 'Previous',
	'ACP_TEMPLATEVENTSORT_REMOVE'			=> 'Remove',
	'ACP_TEMPLATEVENTSORT_RESET_ALL'		=> 'Reset all',
	'ACP_TEMPLATEVENTSORT_RESET_ALL_CONFIRM'	=> 'Remove all manual template event priorities?',
	'ACP_TEMPLATEVENTSORT_RESET_ALL_EXPLAIN'	=> 'removes all manual priorities for every event. Extension-supplied values and defaults are used again.',
	'ACP_TEMPLATEVENTSORT_RESET_CONFIRM'	=> 'Reset the manual priorities for this event?',
	'ACP_TEMPLATEVENTSORT_RESET_EVENT'		=> 'Reset event',
	'ACP_TEMPLATEVENTSORT_RESET_EVENT_EXPLAIN'	=> 'removes all manual priorities for this event. The values supplied by extensions and the default value are used again.',
	'ACP_TEMPLATEVENTSORT_SAVE'				=> 'Save',
	'ACP_TEMPLATEVENTSORT_SAVED'			=> 'Template event priorities saved.',
	'ACP_TEMPLATEVENTSORT_SHOWING'			=> 'Showing',
	'ACP_TEMPLATEVENTSORT_SOURCE'			=> 'Source',
	'ACP_TEMPLATEVENTSORT_SOURCE_DEFAULT'	=> 'default',
	'ACP_TEMPLATEVENTSORT_SOURCE_EXTENSION'	=> 'extension',
	'ACP_TEMPLATEVENTSORT_SOURCE_MANUAL'	=> 'manual',
	'ACP_TEMPLATEVENTSORT_TOGGLE'			=> 'Toggle event details',
	'ACP_TEMPLATEVENTSORT_UNSAVED'			=> 'Unsaved changes',
	'ACP_TEMPLATEVENTSORT_UP'				=> 'Move up',
]);
