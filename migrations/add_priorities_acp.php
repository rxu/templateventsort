<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\migrations;

class add_priorities_acp extends \phpbb\db\migration\migration
{
	/**
	 * {@inheritdoc}
	 */
	public function effectively_installed()
	{
		if (!$this->db_tools->sql_table_exists($this->table_prefix . 'tpl_events_priority'))
		{
			return false;
		}

		$sql = 'SELECT module_id
			FROM ' . $this->table_prefix . "modules
			WHERE module_class = 'acp'
				AND module_langname = 'ACP_TEMPLATEVENTSORT'";
		$result = $this->db->sql_query($sql);
		$module_id = (int) $this->db->sql_fetchfield('module_id');
		$this->db->sql_freeresult($result);

		return !empty($module_id);
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'tpl_events_priority' => [
					'COLUMNS' => [
						'priority_key'	=> ['CHAR:32', ''],
						'event_name'	=> ['VCHAR:255', ''],
						'ext_name'		=> ['VCHAR:255', ''],
						'priority'		=> ['INT:11', 0],
					],
					'PRIMARY_KEY' => 'priority_key',
					'KEYS' => [
						'templateventsort_event' => ['INDEX', 'event_name'],
						'templateventsort_ext' => ['INDEX', 'ext_name'],
					],
				],
			],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function revert_schema()
	{
		return [
			'drop_tables' => [
				$this->table_prefix . 'tpl_events_priority',
			],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_data()
	{
		return [
			['module.add', ['acp', 'ACP_EXTENSION_MANAGEMENT', [
				'module_basename'	=> '\rxu\templateventsort\acp\main_module',
				'module_langname'	=> 'ACP_TEMPLATEVENTSORT',
				'module_mode'		=> 'settings',
				'module_auth'		=> 'ext_rxu/templateventsort && acl_a_styles',
			]]],
		];
	}
}
