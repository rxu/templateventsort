<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\acp;

class main_module
{
	/** @var string */
	public $u_action;

	/** @var string */
	public $tpl_name;

	/** @var string */
	public $page_title;

	/** @var string */
	public $module_path;

	public function main($id, $mode)
	{
		global $phpbb_container, $request, $template, $user;

		$this->tpl_name = 'templateventsort';
		$this->page_title = 'ACP_TEMPLATEVENTSORT';

		$form_key = 'rxu/templateventsort';
		add_form_key($form_key);

		$priority_repository = $phpbb_container->get('rxu.templateventsort.repository.priority');
		$extension_manager = $phpbb_container->get('ext.manager');
		$dispatcher = $phpbb_container->get('dispatcher');

		$events = $this->get_events($extension_manager);
		$manual_priorities = $priority_repository->get_all();

		if ($request->is_set_post('save') || $request->is_set_post('reset_event') || $request->is_set_post('reset_all') || $request->is_set_post('delete_inactive'))
		{
			if (!check_form_key($form_key))
			{
				trigger_error($user->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->handle_actions($events, $manual_priorities, $priority_repository, $phpbb_container, $request, $user);
		}

		$extension_priorities = $this->get_extension_priorities($dispatcher);
		$rendered_events = $this->assign_events($events, $manual_priorities, $extension_priorities, $template, $user);

		$extension_options = [];

		foreach ($extension_manager->all_enabled() as $ext_name => $ext_path)
		{
			$display_name = $ext_name;

			try
			{
				$metadata_manager = $extension_manager->create_extension_metadata_manager($ext_name);
				$display_name = $metadata_manager->get_metadata('display-name');
			}
			catch (\Exception $e)
			{
			}

			$extension_options[] = [
				'ext_name'		=> $ext_name,
				'display_name'	=> $display_name,
			];
		}

		usort($extension_options, function ($option_a, $option_b) {
			$result = strcasecmp($option_a['display_name'], $option_b['display_name']);

			return ($result !== 0) ? $result : strcasecmp($option_a['ext_name'], $option_b['ext_name']);
		});

		foreach ($extension_options as $extension_option)
		{
			$template->assign_block_vars('ext_options', [
				'EXT_NAME'			=> $extension_option['ext_name'],
				'EXT_DISPLAY_NAME'	=> $extension_option['display_name'],
			]);
		}

		$inactive_count = $this->assign_inactive_priorities($events, $manual_priorities, $template);

		$template->assign_vars([
			'U_ACTION'			=> $this->u_action,
			'S_NO_EVENTS'		=> ($rendered_events === 0),
			'S_HAS_INACTIVE'	=> ($inactive_count > 0),
		]);
	}

	/**
	 * Collect template events provided by enabled extensions.
	 *
	 * @param \phpbb\extension\manager $extension_manager
	 * @return array Event name => extension name => true
	 */
	protected function get_events($extension_manager)
	{
		$events = [];

		foreach ($extension_manager->all_enabled() as $ext_name => $ext_path)
		{
			$ext_path = rtrim($ext_path, '/\\');

			foreach (['/styles/*/template/event/*.html', '/adm/style/event/*.html'] as $pattern)
			{
				$files = glob($ext_path . $pattern);

				if (empty($files))
				{
					continue;
				}

				foreach ($files as $file)
				{
					$event_name = 'event/' . basename($file, '.html');

					if (strtolower($event_name) === 'event/index')
					{
						continue;
					}

					$events[$event_name][$ext_name] = true;
				}
			}
		}

		ksort($events);

		return $events;
	}

	/**
	 * Get priorities supplied by extensions through the PHP event.
	 *
	 * @param \phpbb\event\dispatcher_interface $dispatcher
	 * @return array
	 */
	protected function get_extension_priorities($dispatcher)
	{
		$template_event_priority_array = [];

		/**
		 * Allows assigning priority to template events
		 *
		 * @event rxu.templateventsort.twig_event_tokenparser_constructor
		 * @var array template_event_priority_array Array with template event priority assignments per extension namespace
		 * @since 1.0.0
		 */
		$vars = ['template_event_priority_array'];
		extract($dispatcher->trigger_event('rxu.templateventsort.twig_event_tokenparser_constructor', compact($vars)));

		return is_array($template_event_priority_array) ? $template_event_priority_array : [];
	}

	/**
	 * Handle form actions.
	 *
	 * @param array $events
	 * @param array $manual_priorities
	 * @param \rxu\templateventsort\repository\priority_repository_interface $priority_repository
	 * @param \phpbb\container\container $phpbb_container
	 * @param \phpbb\request\request_interface $request
	 * @param \phpbb\user $user
	 * @return void
	 */
	protected function handle_actions($events, $manual_priorities, $priority_repository, $phpbb_container, $request, $user)
	{
		$changed = false;

		if ($request->is_set_post('delete_inactive'))
		{
			$delete_inactive = $request->variable('delete_inactive', ['' => '']);
			$encoded = '';

			if (is_array($delete_inactive) && !empty($delete_inactive))
			{
				$delete_keys = array_keys($delete_inactive);
				$encoded = (string) $delete_keys[0];
			}

			$encoded = strtr($encoded, '-_', '+/');
			$encoded .= str_repeat('=', (4 - strlen($encoded) % 4) % 4);

			$decoded = base64_decode($encoded);
			$data = ($decoded !== false) ? json_decode($decoded, true) : null;

			if (is_array($data) && isset($data['event'], $data['ext']) && is_string($data['event']) && is_string($data['ext']))
			{
				$priority_repository->delete_priority($data['event'], $data['ext']);
				$changed = true;
			}

			$this->finish($changed, $phpbb_container, $user);
		}

		if ($request->is_set_post('reset_event'))
		{
			$reset_events = $request->variable('reset_event', ['' => '']);

			if (!is_array($reset_events))
			{
				$reset_events = [$reset_events => true];
			}

			foreach (array_keys($reset_events) as $event_name)
			{
				if (isset($events[$event_name]))
				{
					$priority_repository->delete_event($event_name);
					$changed = true;
				}
			}

			$this->finish($changed, $phpbb_container, $user);
		}

		if ($request->is_set_post('reset_all'))
		{
			$priority_repository->delete_all();
			$changed = true;

			$this->finish($changed, $phpbb_container, $user);
		}

		$posted_events = $request->variable('events', ['']);
		$posted_priorities = $request->variable('priority', ['' => ['' => '']], true);

		foreach ((array) $posted_events as $event_name)
		{
			if (!is_string($event_name) || !isset($events[$event_name]) || !isset($posted_priorities[$event_name]) || !is_array($posted_priorities[$event_name]))
			{
				continue;
			}

			$active_ext_names = array_keys($events[$event_name]);
			$new_priorities = [];

			foreach ($active_ext_names as $ext_name)
			{
				$priority = isset($posted_priorities[$event_name][$ext_name]) ? $posted_priorities[$event_name][$ext_name] : '';

				if (!is_scalar($priority) || $priority === '')
				{
					continue;
				}

				$new_priorities[$ext_name] = (int) $priority;
			}

			$old_priorities = isset($manual_priorities[$event_name]) ? $manual_priorities[$event_name] : [];
			$old_priorities = array_intersect_key($old_priorities, array_flip($active_ext_names));

			ksort($old_priorities);
			ksort($new_priorities);

			if ($old_priorities !== $new_priorities)
			{
				$changed = true;
			}

			$priority_repository->save_event_priorities($event_name, $new_priorities, $active_ext_names);
		}

		$this->finish($changed, $phpbb_container, $user);
	}

	/**
	 * Build event rows for the ACP page.
	 *
	 * @param array $events
	 * @param array $manual_priorities
	 * @param array $extension_priorities
	 * @param \phpbb\template\template $template
	 * @param \phpbb\user $user
	 * @return int Number of rendered events
	 */
	protected function assign_events($events, $manual_priorities, $extension_priorities, $template, $user)
	{
		$rendered_events = 0;

		foreach ($events as $event_name => $event_extensions)
		{
			$rows = [];
			$order = 0;
			$event_has_manual = false;

			foreach (array_keys($event_extensions) as $ext_name)
			{
				if (isset($manual_priorities[$event_name][$ext_name]))
				{
					$event_has_manual = true;
					break;
				}
			}

			foreach (array_keys($event_extensions) as $ext_name)
			{
				$ext_namespace = str_replace('/', '_', $ext_name);
				$ext_priority = isset($extension_priorities[$ext_namespace][$event_name]) ? (int) $extension_priorities[$ext_namespace][$event_name] : 0;
				$manual_priority = isset($manual_priorities[$event_name][$ext_name]) ? (int) $manual_priorities[$event_name][$ext_name] : null;

				if ($manual_priority !== null)
				{
					$effective_priority = $manual_priority;
					$source = 'manual';
				}
				else if ($ext_priority !== 0)
				{
					$effective_priority = $ext_priority;
					$source = 'extension';
				}
				else
				{
					$effective_priority = 0;
					$source = 'default';
				}

				$rows[] = [
					'ext_name'			=> $ext_name,
					'ext_priority'		=> $ext_priority,
					'manual_priority'	=> $manual_priority,
					'effective_priority'	=> $effective_priority,
					'source'			=> $source,
					'order'				=> $order++,
				];
			}

			usort($rows, function ($row_a, $row_b) {
				if ($row_a['effective_priority'] === $row_b['effective_priority'])
				{
					return $row_a['order'] - $row_b['order'];
				}

				return ($row_a['effective_priority'] < $row_b['effective_priority']) ? 1 : -1;
			});

			$template->assign_block_vars('events', [
				'EVENT_NAME'	=> $event_name,
				'EVENT_INDEX'	=> $rendered_events,
				'EXT_COUNT'		=> count($rows),
				'S_MULTIPLE'	=> (count($rows) > 1),
			]);

			foreach ($rows as $index => $row)
			{
				$template->assign_block_vars('events.extensions', [
					'EXT_NAME'			=> $row['ext_name'],
					'EXT_PRIORITY'		=> $row['ext_priority'],
					'MANUAL_PRIORITY'	=> ($row['manual_priority'] !== null) ? $row['manual_priority'] : '',
					'EFFECTIVE_PRIORITY'	=> $row['effective_priority'],
					'RANK'				=> $index + 1,
					'SOURCE'			=> $row['source'],
					'SOURCE_LANG'		=> $user->lang('ACP_TEMPLATEVENTSORT_SOURCE_' . strtoupper($row['source'])),
					'S_MANUAL'			=> ($row['manual_priority'] !== null),
					'S_NOT_ORDERED'		=> ($event_has_manual && $row['manual_priority'] === null),
					'NOT_ORDERED_LANG'	=> $user->lang('ACP_TEMPLATEVENTSORT_NOT_ORDERED'),
				]);
			}

			$rendered_events++;
		}

		return $rendered_events;
	}

	/**
	 * Build the list of manual priorities which no longer belong to an active
	 * extension or template event.
	 *
	 * @param array $events
	 * @param array $manual_priorities
	 * @param \phpbb\template\template $template
	 * @return int
	 */
	protected function assign_inactive_priorities($events, $manual_priorities, $template)
	{
		$inactive_count = 0;

		foreach ($manual_priorities as $event_name => $event_priorities)
		{
			foreach ($event_priorities as $ext_name => $priority)
			{
				if (isset($events[$event_name][$ext_name]))
				{
					continue;
				}

				$template->assign_block_vars('inactive', [
					'EVENT_NAME'	=> $event_name,
					'EXT_NAME'		=> $ext_name,
					'PRIORITY'		=> $priority,
					'VALUE'			=> rtrim(strtr(base64_encode(json_encode([
						'event'	=> $event_name,
						'ext'	=> $ext_name,
					])), '+/', '-_'), '='),
				]);

				$inactive_count++;
			}
		}

		return $inactive_count;
	}

	/**
	 * Purge the Twig cache if needed and redirect back to the module.
	 *
	 * @param bool $changed
	 * @param \phpbb\container\container $phpbb_container
	 * @param \phpbb\user $user
	 * @return void
	 */
	protected function finish($changed, $phpbb_container, $user)
	{
		if ($changed)
		{
			$this->purge_twig_cache($phpbb_container);
		}

		trigger_error($user->lang('ACP_TEMPLATEVENTSORT_SAVED') . adm_back_link($this->u_action));
	}

	/**
	 * Remove only the Twig compiled template cache.
	 *
	 * This is intentionally narrower than purging the whole phpBB cache:
	 * priorities are baked into compiled templates, so only those need to be
	 * rebuilt. Database/config/container caches remain untouched.
	 *
	 * @param \phpbb\container\container $phpbb_container
	 * @return void
	 */
	protected function purge_twig_cache($phpbb_container)
	{
		if (!$phpbb_container->hasParameter('core.template.cache_path'))
		{
			return;
		}

		$cache_path = $phpbb_container->getParameter('core.template.cache_path');

		if (!$cache_path || !is_dir($cache_path))
		{
			return;
		}

		if (function_exists('opcache_invalidate'))
		{
			$iterator = new \RecursiveIteratorIterator(
				new \RecursiveDirectoryIterator($cache_path, \FilesystemIterator::SKIP_DOTS)
			);

			foreach ($iterator as $file)
			{
				if ($file->isFile())
				{
					@opcache_invalidate($file->getPathname(), true);
				}
			}
		}

		$phpbb_container->get('filesystem')->remove($cache_path);
	}
}
