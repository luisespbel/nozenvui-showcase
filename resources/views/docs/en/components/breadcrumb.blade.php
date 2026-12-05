<p>
    Shows where the current page sits in your app's hierarchy. Separators are added between items automatically.
</p>

<h2 id="usage">Usage</h2>

<x-docs.example name="breadcrumb.basic" />

<ul>
    <li>Mark the last item <code>active</code>: it renders as text with <code>aria-current="page"</code>.</li>
    <li>Items without <code>href</code> also render as plain text, which is useful for sections that have no page of their own.</li>
    <li>Add <code>navigate</code> to use <code>wire:navigate</code> on the links.</li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props :components="['breadcrumb', 'breadcrumb.item']" />
