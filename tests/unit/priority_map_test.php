<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\tests\unit;

require_once dirname(__DIR__, 2) . '/priority/priority_map.php';

class priority_map_test extends \phpbb_test_case
{
	public function test_manual_priority_overrides_extension_priority()
	{
		$extension_priorities = [
			'foo_bar'	=> ['event/navbar_header_quick_links_after' => -1],
			'foo_foo'	=> ['event/navbar_header_quick_links_after' => 1],
		];
		$manual_priorities = [
			'event/navbar_header_quick_links_after'	=> [
				'foo/bar'	=> 5,
			],
		];

		$merged = \rxu\templateventsort\priority\priority_map::merge($extension_priorities, $manual_priorities);

		$this->assertSame(5, $merged['foo_bar']['event/navbar_header_quick_links_after']);
		$this->assertSame(1, $merged['foo_foo']['event/navbar_header_quick_links_after']);
	}

	public function test_merge_event_uses_flat_event_priorities()
	{
		$merged = \rxu\templateventsort\priority\priority_map::merge_event([
			'foo_bar'	=> ['event/test' => -1],
		], 'event/test', [
			'foo/bar'	=> 4,
		]);

		$this->assertSame(4, $merged['foo_bar']['event/test']);
	}

	public function test_canonical_extension_name_is_normalized()
	{
		$merged = \rxu\templateventsort\priority\priority_map::merge([], [
			'event/test'	=> [
				'vendor/name'	=> 3,
			],
		]);

		$this->assertSame(3, $merged['vendor_name']['event/test']);
	}

	public function test_empty_manual_priority_is_ignored()
	{
		$merged = \rxu\templateventsort\priority\priority_map::merge([
			'foo_bar'	=> ['event/test' => -1],
		], [
			'event/test'	=> [
				'foo/bar'	=> '',
			],
		]);

		$this->assertSame(-1, $merged['foo_bar']['event/test']);
	}

	public function test_explicit_zero_is_preserved()
	{
		$merged = \rxu\templateventsort\priority\priority_map::merge([
			'foo_bar'	=> ['event/test' => -1],
		], [
			'event/test'	=> [
				'foo/bar'	=> 0,
			],
		]);

		$this->assertSame(0, $merged['foo_bar']['event/test']);
	}
}
