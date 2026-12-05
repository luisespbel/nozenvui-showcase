<p>
    What to show instead of an empty list or table: an icon, a title, a short description and, optionally, the actions that fill
    it.
</p>

<h2 id="actions">With actions</h2>

<p>The default slot holds the actions, centered under the text.</p>

<x-docs.example name="empty-state.actions" />

<h2 id="basic">Without actions</h2>

<p>Every prop is optional, so it also works as a plain message, for example when a search finds nothing.</p>

<x-docs.example name="empty-state.basic" />

<h2 id="props">Props</h2>

<x-docs.props :components="['empty-state']" />
