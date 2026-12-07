<?php
/**
 *
 * Template event prioritizing extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_TEMPLATEVENTSORT'					=> 'Приоритет событий шаблона',
	'ACP_TEMPLATEVENTSORT_EXPLAIN'			=> 'Здесь можно изменить порядок, в котором расширения выводят одно и то же событие шаблона. Чем больше число, тем раньше выводится событие. Оставьте поле пустым, чтобы унаследовать значение, заданное расширением, или 0, если расширение его не задаёт. При сохранении формы очищается только кэш скомпилированных шаблонов Twig.',
	'ACP_TEMPLATEVENTSORT_ALL_EXTENSIONS'	=> 'Все расширения',
	'ACP_TEMPLATEVENTSORT_COLLAPSE_ALL'		=> 'Свернуть все',
	'ACP_TEMPLATEVENTSORT_DOWN'				=> 'Переместить вниз',
	'ACP_TEMPLATEVENTSORT_EXPAND_ALL'		=> 'Развернуть все',
	'ACP_TEMPLATEVENTSORT_EFFECTIVE'		=> 'Итоговый',
	'ACP_TEMPLATEVENTSORT_EXTENSION'		=> 'Расширение',
	'ACP_TEMPLATEVENTSORT_EXTENSIONS'		=> 'расширения',
	'ACP_TEMPLATEVENTSORT_EXT_PRIORITY'		=> 'Значение расширения',
	'ACP_TEMPLATEVENTSORT_FILTER_EVENT'		=> 'Событие шаблона',
	'ACP_TEMPLATEVENTSORT_FILTER_EXTENSION'	=> 'Расширения',
	'ACP_TEMPLATEVENTSORT_FILTER_PLACEHOLDER'=> 'Введите название события',
	'ACP_TEMPLATEVENTSORT_FILTER_RESET'		=> 'Сбросить фильтр',
	'ACP_TEMPLATEVENTSORT_FILTERS_TITLE'	=> 'Фильтр событий шаблона',
	'ACP_TEMPLATEVENTSORT_INACTIVE'			=> 'Неактивные ручные настройки',
	'ACP_TEMPLATEVENTSORT_INACTIVE_EXPLAIN'	=> 'Эти ручные значения относятся к расширениям, которые сейчас отключены или больше не предоставляют это событие шаблона. Пока расширение неактивно, они не используются, но снова начнут действовать после его включения.',
	'ACP_TEMPLATEVENTSORT_MANUAL_BADGE'		=> 'Вручную',
	'ACP_TEMPLATEVENTSORT_MANUAL_PRIORITY'	=> 'Ручное значение',
	'ACP_TEMPLATEVENTSORT_NO_EVENTS'		=> 'События шаблона не найдены.',
	'ACP_TEMPLATEVENTSORT_NO_MATCHES'		=> 'Нет событий шаблона, соответствующих текущему фильтру.',
	'ACP_TEMPLATEVENTSORT_NEXT'				=> 'Далее',
	'ACP_TEMPLATEVENTSORT_NOT_ORDERED'		=> 'без порядка',
	'ACP_TEMPLATEVENTSORT_ONLY_CONFLICTS'	=> 'Только события, используемые более чем одним расширением',
	'ACP_TEMPLATEVENTSORT_PAGE'				=> 'Страница',
	'ACP_TEMPLATEVENTSORT_PER_PAGE'			=> 'Событий на странице',
	'ACP_TEMPLATEVENTSORT_PER_PAGE_EXPLAIN'	=> '0 = показать все',
	'ACP_TEMPLATEVENTSORT_PREV'				=> 'Назад',
	'ACP_TEMPLATEVENTSORT_REMOVE'			=> 'Удалить',
	'ACP_TEMPLATEVENTSORT_RESET_ALL'		=> 'Сбросить все',
	'ACP_TEMPLATEVENTSORT_RESET_ALL_CONFIRM'	=> 'Удалить все ручные приоритеты событий шаблона?',
	'ACP_TEMPLATEVENTSORT_RESET_ALL_EXPLAIN'	=> 'удаляет все ручные приоритеты для каждого события. Снова используются значения, заданные расширениями, и значения по умолчанию.',
	'ACP_TEMPLATEVENTSORT_RESET_CONFIRM'	=> 'Сбросить ручные приоритеты для этого события?',
	'ACP_TEMPLATEVENTSORT_RESET_EVENT'		=> 'Сбросить событие',
	'ACP_TEMPLATEVENTSORT_RESET_EVENT_EXPLAIN'	=> 'удаляет все ручные приоритеты для этого события. Снова используются значения, заданные расширениями, и значение по умолчанию.',
	'ACP_TEMPLATEVENTSORT_SAVE'				=> 'Сохранить',
	'ACP_TEMPLATEVENTSORT_SAVED'			=> 'Приоритеты событий шаблона сохранены.',
	'ACP_TEMPLATEVENTSORT_SHOWING'			=> 'Показано',
	'ACP_TEMPLATEVENTSORT_SOURCE'			=> 'Источник',
	'ACP_TEMPLATEVENTSORT_SOURCE_DEFAULT'	=> 'по умолчанию',
	'ACP_TEMPLATEVENTSORT_SOURCE_EXTENSION'	=> 'расширение',
	'ACP_TEMPLATEVENTSORT_SOURCE_MANUAL'	=> 'вручную',
	'ACP_TEMPLATEVENTSORT_TOGGLE'			=> 'Показать/скрыть подробности события',
	'ACP_TEMPLATEVENTSORT_UNSAVED'			=> 'Несохранённые изменения',
	'ACP_TEMPLATEVENTSORT_UP'				=> 'Переместить вверх',
]);
