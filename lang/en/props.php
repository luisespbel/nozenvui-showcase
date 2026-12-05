<?php

/*
| Prop descriptions for the docs, keyed by component ("modal/panel" for
| <x-nozenv::modal.panel>) and prop name as declared in its @props block.
*/

return [
    'alert' => [
        'variant' => 'Color and default icon: `info`, `success`, `warning`, `error`.',
        'title' => 'Bold first line shown above the message.',
        'icon' => 'Lucide icon name that replaces the variant icon.',
        'dismissible' => 'Adds a close button that hides the alert.',
    ],
    'avatar' => [
        'src' => 'Image URL. When empty, the initials are shown.',
        'name' => 'Full name, used for the `alt` text and to derive the initials.',
        'size' => '`xs`, `sm`, `md`, `lg` or `xl`.',
        'initials' => 'Overrides the initials derived from `name`.',
    ],
    'avatar/group' => [
        'limit' => 'How many avatars you render in the slot; used to compute the overflow counter.',
        'total' => 'Total number of people. Shows `+N` for the ones beyond `limit`.',
        'size' => 'Size of the overflow counter, matching the avatars.',
    ],
    'badge' => [
        'variant' => '`default`, `success`, `warning`, `error` or `info`.',
    ],
    'bottom-nav/item' => [
        'href' => 'Link URL. Items always render an `<a>`.',
        'icon' => 'Lucide icon name shown above the label.',
        'active' => 'Highlights the item. When omitted, it is detected by comparing the exact current URL.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'breadcrumb/item' => [
        'href' => 'Link URL. Items without `href` render as plain text.',
        'active' => 'Marks the current page (`aria-current="page"`) and disables the link.',
        'icon' => 'Lucide icon name shown before the label.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'button' => [
        'variant' => '`default`, `ghost`, `outline`, `destructive` or `accent`.',
        'size' => '`sm`, `md` or `lg`.',
        'type' => 'The button `type` attribute.',
        'spinner' => '`true` to show a loader while this button\'s `wire:click` runs, or the name of the action/property to watch.',
    ],
    'chart/bar' => [
        'data' => 'Single series: values, or `label`/`value` pairs.',
        'series' => 'Several series: `name`, optional `color` and `data`.',
        'labels' => 'X axis labels. Defaults to the labels of the first series.',
        'height' => 'Chart height in px.',
        'label' => 'Small caption shown above the chart.',
        'legend' => 'Legend name for a single `data` series.',
    ],
    'chart/donut' => [
        'value' => 'Current value.',
        'max' => 'Value that represents a full circle.',
        'label' => 'Main text in the center.',
        'sublabel' => 'Secondary text under the label.',
        'size' => 'Maximum width in px.',
        'stats' => 'Rows of `label`/`value` shown under the chart.',
    ],
    'chart/line' => [
        'data' => 'Single series: values, or `label`/`value` pairs.',
        'series' => 'Several series: `name`, optional `color` and `data`.',
        'labels' => 'X axis labels. Defaults to the labels of the first series.',
        'height' => 'Chart height in px.',
        'label' => 'Small caption shown above the chart.',
        'legend' => 'Legend name for a single `data` series.',
        'area' => 'Fills the area under each line.',
    ],
    'checkbox' => [
        'label' => 'Text next to the checkbox. The slot can be used instead.',
        'checked' => 'Initial checked state (ignored when bound with `wire:model`).',
        'error' => 'Error message to show instead of the one in the error bag.',
        'showError' => 'Set to `false` to keep the invalid style without the message.',
    ],
    'combobox' => [
        'name' => 'Renders a hidden input with this name for classic form submissions.',
        'options' => 'Strings, or arrays with `value` and `label`.',
        'value' => 'Initial value (ignored when bound with `wire:model` or `x-model`).',
        'placeholder' => 'Input placeholder. Defaults to the translated "Search...".',
        'error' => 'Error message to show instead of the one in the error bag.',
        'showError' => 'Set to `false` to keep the invalid style without the message.',
    ],
    'dropdown/item' => [
        'href' => 'Renders a link. Without it, the item is a button.',
        'icon' => 'Lucide icon name shown before the label.',
        'destructive' => 'Uses the destructive color.',
        'type' => 'The button `type` attribute when there is no `href`.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'dropdown/menu' => [
        'align' => 'Horizontal alignment with the trigger: `left` or `right`.',
        'side' => 'Opens `bottom` (below) or `top` (above) the trigger.',
    ],
    'empty-state' => [
        'icon' => 'Lucide icon name shown above the title.',
        'title' => 'Short heading, such as "No expenses yet".',
        'description' => 'One or two sentences under the title. The default slot holds the actions.',
    ],
    'error' => [
        'for' => 'Field name to read the first message from the error bag.',
        'message' => 'Message to show instead of the error bag.',
    ],
    'fab' => [
        'label' => 'Accessible name of the button (its `aria-label`). Required, because the button only shows an icon.',
        'icon' => 'Lucide icon name.',
        'variant' => 'Button variant: `accent`, `default`, `outline`, `ghost` or `destructive`.',
    ],
    'icon' => [
        'name' => 'Icon name from the configured Blade Icons set (Lucide by default).',
        'size' => 'Width and height in px.',
    ],
    'input' => [
        'type' => 'The input `type` attribute.',
        'prefix' => 'Text shown inside the input, before the value.',
        'suffix' => 'Text shown inside the input, after the value.',
        'error' => 'Error message to show instead of the one in the error bag.',
        'showError' => 'Set to `false` to keep the invalid style without the message.',
    ],
    'label' => [
        'for' => 'The `id` of the field it labels.',
        'required' => 'Shows a required marker.',
    ],
    'layout/app' => [
        'title' => 'Page title, prefixed to the app name in `<title>`.',
    ],
    'layout/auth' => [
        'title' => 'Page title, prefixed to the app name in `<title>`.',
    ],
    'modal' => [
        'name' => 'Lets you open and close the modal with the `nozenvui-modal-open` and `nozenvui-modal-close` events.',
    ],
    'modal/panel' => [
        'title' => 'Header title. Also adds the close button and the dialog label.',
        'size' => 'Maximum width: `sm`, `md`, `lg` or `xl`.',
        'side' => 'Where the panel appears: `center`, `right` (slide-over), `bottom` (bottom sheet) or `responsive` (bottom sheet below `lg`, slide-over from `lg`). Unknown values fall back to `center`.',
    ],
    'nav/brand' => [
        'href' => 'Link URL.',
        'icon' => 'Lucide icon name shown before the name.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'nav/link' => [
        'href' => 'Link URL.',
        'active' => 'Highlights the link. When omitted, it is detected from the current URL.',
        'icon' => 'Lucide icon name shown before the label.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'radio' => [
        'label' => 'Text next to the radio. The slot can be used instead.',
        'value' => 'The radio value.',
        'checked' => 'Initial checked state (ignored when bound with `wire:model`).',
        'error' => 'Marks the radio as invalid. Render the message once with `<x-nozenv::error>`.',
    ],
    'select' => [
        'placeholder' => 'Disabled first option shown while nothing is selected.',
        'error' => 'Error message to show instead of the one in the error bag.',
        'showError' => 'Set to `false` to keep the invalid style without the message.',
    ],
    'sidebar/group' => [
        'label' => 'Small heading above the links.',
    ],
    'sidebar/link' => [
        'href' => 'Link URL.',
        'icon' => 'Lucide icon name shown before the label.',
        'active' => 'Highlights the link. When omitted, it is detected from the current URL.',
        'badge' => 'Counter or short text shown at the end of the link.',
        'navigate' => 'Adds `wire:navigate` to the link.',
    ],
    'table' => [
        'striped' => 'Shades even rows.',
    ],
    'table/cell' => [
        'align' => '`left`, `center` or `right`.',
    ],
    'table/head' => [
        'align' => '`left`, `center` or `right`.',
    ],
    'table/row' => [
        'href' => 'Makes the whole row a link to this URL.',
    ],
    'theme/toggle' => [
        'size' => 'Icon size in px.',
    ],
    'user-menu' => [
        'name' => 'Name shown in the trigger and the menu header.',
        'email' => 'Email shown under the name in the menu header.',
        'avatar' => 'Avatar image URL. When empty, the initials are shown.',
        'initials' => 'Overrides the initials derived from `name`.',
        'align' => 'Menu alignment: `left` or `right`.',
        'side' => 'Opens `bottom` or `top`.',
    ],
];
