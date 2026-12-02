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

class priority_repository implements priority_repository_interface
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var string */
	protected $priorities_table;

	/**
	 * Constructor
	 *
	 * @param \phpbb\db\driver\driver_interface $db
	 * @param string $priorities_table
	 */
	public function __construct(\phpbb\db\driver\driver_interface $db, $priorities_table)
	{
		$this->db = $db;
		$this->priorities_table = $priorities_table;
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_for_event($event_name)
	{
		$sql = 'SELECT ext_name, priority
			FROM ' . $this->priorities_table . "
			WHERE event_name = '" . $this->db->sql_escape($event_name) . "'";
		$result = $this->db->sql_query($sql);

		$priorities = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$priorities[$row['ext_name']] = (int) $row['priority'];
		}
		$this->db->sql_freeresult($result);

		return $priorities;
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_all()
	{
		$sql = 'SELECT event_name, ext_name, priority
			FROM ' . $this->priorities_table . '
			ORDER BY event_name ASC, priority DESC, ext_name ASC';
		$result = $this->db->sql_query($sql);

		$priorities = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$priorities[$row['event_name']][$row['ext_name']] = (int) $row['priority'];
		}
		$this->db->sql_freeresult($result);

		return $priorities;
	}

	/**
	 * {@inheritdoc}
	 */
	public function save_event_priorities($event_name, array $priorities, array $active_ext_names)
	{
		$priorities = array_intersect_key($priorities, array_flip($active_ext_names));

		$this->db->sql_transaction('begin');

		try
		{
			// Remove manual values of active extensions which are no longer present
			// in the submitted order. Rows of inactive extensions are preserved.
			$remove = array_diff($active_ext_names, array_keys($priorities));
			if (!empty($remove))
			{
				$sql = 'DELETE FROM ' . $this->priorities_table . "
					WHERE event_name = '" . $this->db->sql_escape($event_name) . "'
						AND " . $this->db->sql_in_set('ext_name', $remove);
				$this->db->sql_query($sql);
			}

			foreach ($priorities as $ext_name => $priority)
			{
				$sql = 'DELETE FROM ' . $this->priorities_table . "
					WHERE event_name = '" . $this->db->sql_escape($event_name) . "'
						AND ext_name = '" . $this->db->sql_escape($ext_name) . "'";
				$this->db->sql_query($sql);

				$sql = 'INSERT INTO ' . $this->priorities_table . ' ' . $this->db->sql_build_array('INSERT', [
					'priority_key'	=> $this->get_priority_key($event_name, $ext_name),
					'event_name'	=> (string) $event_name,
					'ext_name'		=> (string) $ext_name,
					'priority'		=> (int) $priority,
				]);
				$this->db->sql_query($sql);
			}

			$this->db->sql_transaction('commit');
		}
		catch (\Throwable $e)
		{
			$this->db->sql_transaction('rollback');
			throw $e;
		}
	}

	/**
	 * {@inheritdoc}
	 */
	public function delete_event($event_name)
	{
		$sql = 'DELETE FROM ' . $this->priorities_table . "
			WHERE event_name = '" . $this->db->sql_escape($event_name) . "'";
		$this->db->sql_query($sql);
	}

	/**
	 * {@inheritdoc}
	 */
	public function delete_priority($event_name, $ext_name)
	{
		$sql = 'DELETE FROM ' . $this->priorities_table . "
			WHERE event_name = '" . $this->db->sql_escape($event_name) . "'
				AND ext_name = '" . $this->db->sql_escape($ext_name) . "'";
		$this->db->sql_query($sql);
	}

	/**
	 * {@inheritdoc}
	 */
	public function delete_all()
	{
		$sql = 'DELETE FROM ' . $this->priorities_table;
		$this->db->sql_query($sql);
	}

	/**
	 * Build a unique key for an event/extension pair.
	 *
	 * The hash keeps the primary key short enough for MyISAM and older MySQL
	 * installations where a composite key on two long varchar columns exceeds
	 * the maximum key length.
	 *
	 * @param string $event_name
	 * @param string $ext_name
	 * @return string
	 */
	protected function get_priority_key($event_name, $ext_name)
	{
		return md5((string) $event_name . "\0" . (string) $ext_name);
	}
}
