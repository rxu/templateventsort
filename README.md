# Template events priority extension information

## Installation

Copy the extension to phpBB/ext/rxu/templateventsort

Go to "ACP" > "Customise" > "Extensions" and enable the "Template events priority" extension.

When updating from an older version, run the extension update in "ACP" > "Customise" > "Extensions" (or disable and re-enable the extension) so the new database migration is applied.

## Usage

The extension allows assigning priority to template event listeners (from any extensions) when they share the same template event.

There are two ways to do this:

1. Extension authors can use the `rxu.templateventsort.twig_event_tokenparser_constructor` PHP event and assign values to `template_event_priority_array`.
2. Administrators can override the resulting order in the ACP module.

Administrator settings always take precedence over values supplied by extensions and over the default value of `0`.

### ACP module

The ACP module is available at:

"ACP" > "Customise" > "Extension management" > "Template events priority"

It lists template events used by two or more extensions by default. Rows can be reordered with drag-and-drop, with numeric priority fields available as a fallback. When rows are reordered, the priority values are recalculated automatically. The event list can be filtered instantly by event name or extension, paginated, and event blocks can be collapsed or expanded all at once. Large event lists are collapsed automatically, while small lists and precise search results are expanded.

* The higher number - the higher template event listener priority value is.
* If no manual value is set, the value supplied by the extension is used, or `0` if the extension does not supply one.
* In case of equal priority values, corresponding template event listeners will be handled in default compilation order.
* Saving the form purges only the compiled Twig template cache so the new order is applied immediately.

### PHP event usage

Extension authors can use the PHP event `rxu.templateventsort.twig_event_tokenparser_constructor` listener and assign respective values to `template_event_priority_array`.
Example:

```php
	class template_event_order implements EventSubscriberInterface
	{
		static public function getSubscribedEvents()
		{
			return [
				'rxu.templateventsort.twig_event_tokenparser_constructor' => 'set_template_event_priority',
			];
		}

		public function set_template_event_priority($event)
		{
			$event->update_subarray('template_event_priority_array',
				'vendor_name', [
					'event/navbar_header_quick_links_after' => -1,
				]
			);
		}
	}
```

* The higher number - the higher template event listener priority value is.
* If not set, template event listener priority will be assigned to the value of 0.
* In case of equal priority values, corresponding template event listeners will be handled in default compilation order.
* This way extension authors are able to arrange priority for existing template event listeners from any other extensions.

## Storage

Manual priorities are stored in the `tpl_events_priority` database table as a pair of the extension name and the template event location. Only manual overrides are stored; events without an override fall back to the extension supplied value or `0`.

Rows belonging to disabled extensions are kept and can be reviewed or removed in the "Inactive manual settings" section of the ACP module.

## phpBB 4

phpBB 4 includes a template event priority mechanism in the core through the `core.twig_event_tokenparser_constructor` event. This extension is intended for phpBB 3.3 and will no longer be needed after upgrading to phpBB 4.

## License

[GPLv2](license.txt)

The bundled SortableJS library is licensed under the MIT license.
