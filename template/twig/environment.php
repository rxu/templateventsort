<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\template\twig;

class environment extends \phpbb\template\twig\environment
{
	/** @var \rxu\templateventsort\repository\priority_repository_interface */
	protected $templateventsort_priority_repository;

	/**
	 * Gets the event dispatcher instance
	 *
	 * @return dispatcher_interface
	 */
	public function get_phpbb_dispatcher()
	{
		return $this->phpbb_dispatcher;
	}

	/**
	 * Set the template event priority repository
	 *
	 * @param \rxu\templateventsort\repository\priority_repository_interface $priority_repository
	 * @return void
	 */
	public function set_templateventsort_priority_repository(\rxu\templateventsort\repository\priority_repository_interface $priority_repository)
	{
		$this->templateventsort_priority_repository = $priority_repository;
	}

	/**
	 * Get the template event priority repository
	 *
	 * @return \rxu\templateventsort\repository\priority_repository_interface|null
	 */
	public function get_templateventsort_priority_repository()
	{
		return $this->templateventsort_priority_repository;
	}
}
