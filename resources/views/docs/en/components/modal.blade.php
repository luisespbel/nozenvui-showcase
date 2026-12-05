<p>
    A dialog on top of the page. The panel traps focus, locks the page scroll and closes on Escape or a click on the backdrop.
</p>

<h2 id="usage">Usage</h2>

<p>
    <code>modal.trigger</code> opens it and <code>modal.close</code> closes it; both wrap any element. With a <code>title</code>,
    the panel gets a header with a close button and an accessible name.
</p>

<x-docs.example name="modal.basic" />

<h2 id="focus">Forms and initial focus</h2>

<p>
    When the modal opens, focus moves to the first focusable element of the content. Add <code>autofocus</code> to pick another
    one, such as the first field of a form. <code>size</code> sets the maximum width.
</p>

<x-docs.example name="modal.form" />

<h2 id="controlling">Opening it from code</h2>

<p>
    The open state is exposed through <code>x-modelable</code>, so you can bind it with <code>x-model</code> or
    <code>wire:model</code>. A modal with a <code>name</code> also listens for the <code>nozenvui-modal-open</code> and
    <code>nozenvui-modal-close</code> window events.
</p>

<x-docs.example name="modal.alpine" />

<p>
    From Livewire, bind it to a boolean property or dispatch the event:
    <code>$this-&gt;dispatch('nozenvui-modal-open', name: 'invite')</code>. The
    <a href="{{ route('docs.show', 'guides/livewire') }}#modals" wire:navigate>Livewire guide</a> has a working example of both.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['modal', 'modal.trigger', 'modal.panel', 'modal.body', 'modal.footer', 'modal.close']" />
