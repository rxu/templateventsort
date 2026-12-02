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

class extension_priority_provider_test extends \phpbb_test_case
{
	public function test_priorities_are_returned_and_cached()
	{
		$priorities = [
			'foo_bar'	=> ['event/test' => 5],
			'foo_foo'	=> ['event/test' => 1],
		];

		$dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);
		$dispatcher->expects($this->once())
			->method('trigger_event')
			->with(
				'rxu.templateventsort.twig_event_tokenparser_constructor',
				['template_event_priority_array' => []]
			)
			->willReturn(['template_event_priority_array' => $priorities]);

		$provider = new \rxu\templateventsort\priority\extension_priority_provider($dispatcher);

		$this->assertSame($priorities, $provider->get_priorities());
		$this->assertSame($priorities, $provider->get_priorities());
	}

	public function test_non_array_event_result_is_ignored()
	{
		$dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);
		$dispatcher->expects($this->once())
			->method('trigger_event')
			->willReturn(['template_event_priority_array' => 'invalid']);

		$provider = new \rxu\templateventsort\priority\extension_priority_provider($dispatcher);

		$this->assertSame([], $provider->get_priorities());
	}

	public function test_missing_event_variable_returns_empty_array()
	{
		$dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);
		$dispatcher->expects($this->once())
			->method('trigger_event')
			->willReturn([]);

		$provider = new \rxu\templateventsort\priority\extension_priority_provider($dispatcher);

		$this->assertSame([], $provider->get_priorities());
		$this->assertSame([], $provider->get_priorities());
	}
}
