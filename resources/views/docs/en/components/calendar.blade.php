<p>
    The grid of a month: localized weekday headings and the blank days before the 1st. You render the days in its slot, one
    <code>calendar.day</code> each, so every day can carry its own markers and actions.
</p>

<h2 id="month">A month</h2>

<p>
    Each day is a button with <code>selected</code> and <code>today</code> states; today is detected from its date. Markers are
    small colored icons that say what the day holds.
</p>

<x-docs.example name="calendar.month" />

<ul>
    <li>
        Markers are hidden from screen readers. Give the day a <code>label</code> that says what it holds, and use a different icon
        for each meaning: color alone does not reach everyone.
    </li>
    <li>
        Weekday headings and the dates read by screen readers follow the app locale. Switch the wiki to Español to see them
        translated.
    </li>
</ul>

<h2 id="week-start">First day of the week</h2>

<p><code>week-start</code> goes from <code>0</code> (Sunday) to <code>6</code> (Saturday). The default, <code>1</code>, is Monday.</p>

<x-docs.example name="calendar.week-start" />

<h2 id="livewire">With Livewire</h2>

<p>
    The calendar has no navigation between months: each app decides how to move, so add your own buttons. Any attribute on a day,
    such as <code>wire:click</code>, goes to its button.
</p>

<x-docs.example name="calendar.livewire" :files="['resources/views/components/demos/⚡calendar.blade.php']" />

<h2 id="props">Props</h2>

<x-docs.props :components="['calendar', 'calendar.day', 'calendar.marker']" />
