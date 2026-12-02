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

class extension_priority_provider
{
	/** @var \phpbb\event\dispatcher_interface */
	protected $dispatcher;

	/** @var array|null */
	protected $priorities = null;

	/**
	 * Constructor
	 *
	 * @param \phpbb\event\dispatcher_interface $dispatcher
	 */
	public function __construct(\phpbb\event\dispatcher_interface $dispatcher)
	{
		$this->dispatcher = $dispatcher;
	}

	/**
	 * Get priorities supplied by extensions.
	 *
	 * The result is cached for the duration of the request so the event is
	 * triggered only once, even when called from both the token parser and
	 * the ACP module.
	 *
	 * @return array
	 */
	public function get_priorities()
	{
		if ($this->priorities !== null)
		{
			return $this->priorities;
		}

		$template_event_priority_array = [];

		/**
		 * Allows assigning priority to template events
		 *
		 * @event rxu.templateventsort.twig_event_tokenparser_constructor
		 * @var	array	template_event_priority_array	Array with template event priority assignments per extension namespace
		 * @since 1.0.0
		 */
		$vars = ['template_event_priority_array'];
		extract($this->dispatcher->trigger_event('rxu.templateventsort.twig_event_tokenparser_constructor', compact($vars)));

		$this->priorities = is_array($template_event_priority_array) ? $template_event_priority_array : [];

		return $this->priorities;
	}
}
