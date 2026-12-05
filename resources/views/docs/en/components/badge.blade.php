<p>
    A small inline label for statuses, counts and versions. Its text never wraps, so it stays readable in tables and narrow
    columns.
</p>

<h2 id="variants">Variants</h2>

<x-docs.example name="badge.variants" />

<p>
    Pick the variant from your data instead of hard-coding it, as in the
    <a href="{{ route('docs.show', 'components/table') }}" wire:navigate>table</a> example:
    <code>:variant="$statuses[$service->status]"</code>.
</p>

<h2 id="props">Props</h2>

<x-docs.props components="badge" />
