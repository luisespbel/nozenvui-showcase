<p>
    Un diálogo sobre la página. El panel atrapa el foco, bloquea el scroll de la página y se cierra con Escape o con un clic en el
    fondo.
</p>

<h2 id="usage">Uso</h2>

<p>
    <code>modal.trigger</code> lo abre y <code>modal.close</code> lo cierra; ambos envuelven cualquier elemento. Con
    <code>title</code>, el panel tiene una cabecera con botón de cerrar y un nombre accesible.
</p>

<x-docs.example name="modal.basic" />

<h2 id="focus">Formularios y foco inicial</h2>

<p>
    Al abrirse el modal, el foco pasa al primer elemento enfocable del contenido. Añade <code>autofocus</code> para elegir otro,
    como el primer campo de un formulario. <code>size</code> define el ancho máximo.
</p>

<x-docs.example name="modal.form" />

<h2 id="controlling">Abrirlo desde código</h2>

<p>
    El estado abierto se expone con <code>x-modelable</code>, así que puedes enlazarlo con <code>x-model</code> o
    <code>wire:model</code>. Un modal con <code>name</code> también escucha los eventos de ventana <code>nozenvui-modal-open</code> y
    <code>nozenvui-modal-close</code>.
</p>

<x-docs.example name="modal.alpine" />

<p>
    Desde Livewire, enlázalo a una propiedad booleana o despacha el evento:
    <code>$this-&gt;dispatch('nozenvui-modal-open', name: 'invite')</code>. La
    <a href="{{ route('docs.show', 'guides/livewire') }}#modals" wire:navigate>guía de Livewire</a> tiene un ejemplo funcionando de
    ambas formas.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['modal', 'modal.trigger', 'modal.panel', 'modal.body', 'modal.footer', 'modal.close']" />
