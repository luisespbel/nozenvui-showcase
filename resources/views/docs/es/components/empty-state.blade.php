<p>
    Lo que se muestra en lugar de una lista o tabla vacía: un icono, un título, una descripción breve y, opcionalmente, las acciones
    para llenarla.
</p>

<h2 id="actions">Con acciones</h2>

<p>El slot por defecto contiene las acciones, centradas bajo el texto.</p>

<x-docs.example name="empty-state.actions" />

<h2 id="basic">Sin acciones</h2>

<p>Todas las props son opcionales, así que también sirve como un simple mensaje, por ejemplo cuando una búsqueda no encuentra nada.</p>

<x-docs.example name="empty-state.basic" />

<h2 id="props">Props</h2>

<x-docs.props :components="['empty-state']" />
