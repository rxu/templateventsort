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

/**
 * @ignore
 */
if (!defined('IN_PHPBB'))
{
	exit;
}

class main_info
{
	public function module()
	{
		return [
			'filename'	=> '\rxu\templateventsort\acp\main_module',
			'title'		=> 'ACP_TEMPLATEVENTSORT',
			'modes'		=> [
				'settings'	=> [
					'title'	=> 'ACP_TEMPLATEVENTSORT',
					'auth'	=> 'ext_rxu/templateventsort && acl_a_styles',
					'cat'	=> ['ACP_EXTENSION_MANAGEMENT'],
				],
			],
		];
	}
}
