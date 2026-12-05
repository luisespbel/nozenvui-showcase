<p>
    A message box for inline feedback: a notice above a form, the result of an action or a warning about the current page.
    For short-lived messages, use <a href="{{ route('docs.show', 'components/toaster') }}" wire:navigate>toasts</a> instead.
</p>

<h2 id="variants">Variants</h2>

<p>Each variant sets the color and a default icon.</p>

<x-docs.example name="alert.variants" />

<h2 id="title-and-dismiss">Title, icon and dismiss</h2>

<p>
    <code>title</code> adds a bold first line, <code>icon</code> replaces the variant icon with any Lucide icon, and
    <code>dismissible</code> adds a close button that hides the alert on the client. The button has a translated
    <code>aria-label</code>.
</p>

<x-docs.example name="alert.title" />

<h2 id="props">Props</h2>

<x-docs.props components="alert" />
