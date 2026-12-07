<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\tests\functional;

/**
 * @group functional
 */
class templateventsort_acp_test extends \phpbb_functional_test_case
{
	static private $helper;

	static public function setUpBeforeClass(): void
	{
		global $phpbb_root_path;

		parent::setUpBeforeClass();

		self::$helper = new \phpbb_test_case_helpers(__CLASS__);
		self::$helper->copy_dir(__DIR__ . '/fixtures/ext/', $phpbb_root_path . 'ext/');
	}

	static protected function setup_extensions()
	{
		return ['rxu/templateventsort', 'foo/bar', 'foo/foo'];
	}

	protected function setUp(): void
	{
		parent::setUp();

		$this->login();
		$this->admin_login();
		$this->add_lang_ext('rxu/templateventsort', 'info_acp_templateventsort');

		$db = $this->get_db();
		$sql = 'DELETE FROM ' . self::$config['table_prefix'] . 'tpl_events_priority';
		$db->sql_query($sql);

		$this->purge_cache();
	}

	public function test_acp_module_is_available()
	{
		$db = $this->get_db();
		$sql = 'SELECT p.module_langname
			FROM ' . self::$config['table_prefix'] . 'modules m, ' . self::$config['table_prefix'] . "modules p
			WHERE m.module_class = 'acp'
				AND m.module_langname = 'ACP_TEMPLATEVENTSORT'
				AND p.module_id = m.parent_id";
		$result = $db->sql_query($sql);
		$parent_langname = $db->sql_fetchfield('module_langname');
		$db->sql_freeresult($result);

		$this->assertSame('ACP_EXTENSION_MANAGEMENT', $parent_langname);

		$crawler = self::request('GET', $this->get_module_url());

		$this->assertContainsLang('ACP_TEMPLATEVENTSORT', $crawler->text());
		$this->assertStringContainsString('event/navbar_header_quick_links_after', $crawler->text());
		$this->assertStringContainsString('foo/bar', $crawler->text());
		$this->assertStringContainsString('foo/foo', $crawler->text());
	}

	public function test_manual_priority_overrides_extension_priority()
	{
		$event_name = 'event/navbar_header_quick_links_after';

		$this->post_acp([
			'events'	=> [$event_name],
			'priority'	=> [
				$event_name => [
					'foo/bar'	=> '5',
					'foo/foo'	=> '1',
				],
			],
			'save'		=> '1',
		]);

		$crawler = self::request('GET', $this->get_module_url());
		$this->assertGreaterThan(0, $crawler->filter('.tvs-manual-badge')->count());

		$crawler = self::request('GET', 'index.php');
		$quick_link_texts = $this->get_quick_link_texts($crawler);

		$this->assertStringContainsString('FOO_BAR_QUICK_LINK', $quick_link_texts[count($quick_link_texts) - 2]);
		$this->assertStringContainsString('FOO_FOO_QUICK_LINK', $quick_link_texts[count($quick_link_texts) - 1]);

		$this->post_acp([
			'events'	=> [$event_name],
			'priority'	=> [
				$event_name => [
					'foo/bar'	=> '1',
					'foo/foo'	=> '5',
				],
			],
			'save'		=> '1',
		]);

		$crawler = self::request('GET', 'index.php');
		$quick_link_texts = $this->get_quick_link_texts($crawler);

		$this->assertStringContainsString('FOO_FOO_QUICK_LINK', $quick_link_texts[count($quick_link_texts) - 2]);
		$this->assertStringContainsString('FOO_BAR_QUICK_LINK', $quick_link_texts[count($quick_link_texts) - 1]);
	}

	public function test_reset_event_removes_manual_priorities()
	{
		$event_name = 'event/navbar_header_quick_links_after';

		$this->post_acp([
			'events'	=> [$event_name],
			'priority'	=> [
				$event_name => [
					'foo/bar'	=> '5',
					'foo/foo'	=> '1',
				],
			],
			'save'		=> '1',
		]);

		$this->post_acp([
			'reset_event'	=> [$event_name => '1'],
		]);

		$db = $this->get_db();
		$sql = 'SELECT COUNT(*) AS priority_count
			FROM ' . self::$config['table_prefix'] . "tpl_events_priority
			WHERE event_name = '" . $db->sql_escape($event_name) . "'";
		$result = $db->sql_query($sql);
		$priority_count = (int) $db->sql_fetchfield('priority_count');
		$db->sql_freeresult($result);

		$this->assertSame(0, $priority_count);
	}

	public function test_inactive_manual_settings_are_displayed_and_can_be_removed()
	{
		$db = $this->get_db();
		$event_name = 'event/removed_extension_event';
		$ext_name = 'old/ext';

		$sql = 'INSERT INTO ' . self::$config['table_prefix'] . 'tpl_events_priority ' .
			$db->sql_build_array('INSERT', [
				'priority_key'	=> md5($event_name . "\0" . $ext_name),
				'event_name'	=> $event_name,
				'ext_name'		=> $ext_name,
				'priority'		=> 7,
			]);
		$db->sql_query($sql);

		$crawler = self::request('GET', $this->get_module_url());
		$this->assertContainsLang('ACP_TEMPLATEVENTSORT_INACTIVE', $crawler->text());
		$this->assertStringContainsString($event_name, $crawler->text());
		$this->assertStringContainsString($ext_name, $crawler->text());

		$encoded_inactive = rtrim(strtr(base64_encode(json_encode([
			'event'	=> $event_name,
			'ext'	=> $ext_name,
		])), '+/', '-_'), '=');

		$this->post_acp([
			'delete_inactive'	=> [$encoded_inactive => '1'],
		]);

		$sql = 'SELECT COUNT(*) AS priority_count
			FROM ' . self::$config['table_prefix'] . "tpl_events_priority
			WHERE event_name = '" . $db->sql_escape($event_name) . "'
				AND ext_name = '" . $db->sql_escape($ext_name) . "'";
		$result = $db->sql_query($sql);
		$priority_count = (int) $db->sql_fetchfield('priority_count');
		$db->sql_freeresult($result);

		$this->assertSame(0, $priority_count);
	}

	/**
	 * Get the ACP module URL from the modules table.
	 *
	 * @return string
	 */
	protected function get_module_url()
	{
		$db = $this->get_db();
		$sql = 'SELECT module_basename, module_mode
			FROM ' . self::$config['table_prefix'] . "modules
			WHERE module_class = 'acp'
				AND module_langname = 'ACP_TEMPLATEVENTSORT'";
		$result = $db->sql_query($sql);
		$module = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		$this->assertNotEmpty($module, 'The template events priority ACP module was not installed.');

		return 'adm/index.php?i=' . str_replace('\\', '-', $module['module_basename']) . '&mode=' . $module['module_mode'] . '&sid=' . $this->sid;
	}

	/**
	 * Submit data to the ACP module.
	 *
	 * @param array $data
	 * @return \Symfony\Component\DomCrawler\Crawler
	 */
	protected function post_acp(array $data)
	{
		$module_url = $this->get_module_url();
		$crawler = self::request('GET', $module_url);
		$hidden_fields = $this->get_hidden_fields($crawler, $module_url);

		$data['creation_time'] = $hidden_fields['creation_time'];
		$data['form_token'] = $hidden_fields['form_token'];

		return self::request('POST', $module_url, $data);
	}

	/**
	 * Get quick link menu texts.
	 *
	 * @param \Symfony\Component\DomCrawler\Crawler $crawler
	 * @return array
	 */
	protected function get_quick_link_texts($crawler)
	{
		$quick_links_menu = $crawler->filter('ul[role="menu"]')->eq(0);
		$quick_links_menu_nodes = $quick_links_menu->filter('li:not([class])');
		$texts = [];

		for ($i = 0; $i < $quick_links_menu_nodes->count(); $i++)
		{
			$texts[] = trim($quick_links_menu_nodes->eq($i)->filter('span')->text());
		}

		return $texts;
	}
}
