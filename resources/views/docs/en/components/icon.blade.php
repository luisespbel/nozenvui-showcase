<p>
    Renders an SVG icon from <a href="https://lucide.dev/icons" target="_blank" rel="noopener">Lucide</a> through Blade Icons.
    Every other component uses it, so changing the icon set here changes it everywhere.
</p>

<h2 id="usage">Usage</h2>

<p>Icons inherit the text color, so color them with <code>text-*</code> classes.</p>

<x-docs.example name="icon.basic" />

<h2 id="icon-set">Using another icon set</h2>

<p>
    The component renders <code>&lt;x-{prefix}-{name}&gt;</code>. Install another Blade Icons set and change
    <code>icons.prefix</code> in the <a href="{{ route('docs.show', 'guides/configuration') }}" wire:navigate>configuration</a>,
    for example <code>heroicon-o</code>. Make sure the icons the components use internally (<code>x</code>, <code>check</code>,
    <code>chevron-right</code>, …) exist in the new set.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="icon" />
