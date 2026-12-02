<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace rxu\templateventsort\template\twig\tokenparser;

class event extends \Twig\TokenParser\AbstractTokenParser
{
	/** @var \phpbb\template\twig\environment */
	protected $environment;

	/** @var array */
	protected $template_event_priority_array;

	/**
	 * Constructor
	 *
	 * @param \phpbb\template\twig\environment $environment
	 * @param \rxu\templateventsort\priority\extension_priority_provider $extension_priority_provider
	 */
	public function __construct(
		\phpbb\template\twig\environment $environment,
		?\rxu\templateventsort\priority\extension_priority_provider $extension_priority_provider = null
	)
	{
		$this->environment = $environment;
		$this->template_event_priority_array = $extension_priority_provider ? $extension_priority_provider->get_priorities() : [];
	}

	/**
	 * Parses a token and returns a node.
	 *
	 * @param \Twig\Token $token A Twig\Token instance
	 * @return \Twig\Node\Node A Twig\Node instance
	 */
	public function parse(\Twig\Token $token)
	{
		$expr = $this->parser->getExpressionParser()->parseExpression();

		$stream = $this->parser->getStream();
		$stream->expect(\Twig\Token::BLOCK_END_TYPE);

		return new \rxu\templateventsort\template\twig\node\event($expr, $this->environment, $token->getLine(), $this->getTag(), $this->template_event_priority_array);
	}

	/**
	 * Gets the tag name associated with this token parser.
	 *
	 * @return string The tag name
	 */
	public function getTag()
	{
		return 'EVENT';
	}
}
