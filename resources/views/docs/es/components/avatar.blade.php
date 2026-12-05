<p>
    Un avatar cuadrado que muestra una imagen o, si no la hay, las iniciales de la persona.
</p>

<h2 id="sizes">Tamaños e iniciales</h2>

<p>
    Las iniciales salen de las dos primeras palabras de <code>name</code>, que también es el texto <code>alt</code> de la imagen.
    Usa <code>initials</code> para definirlas tú y <code>src</code> para mostrar una foto.
</p>

<x-docs.example name="avatar.sizes" />

<h2 id="group">Grupo</h2>

<p>
    <code>avatar.group</code> superpone los avatares de su slot. Renderiza solo los primeros, indica en <code>limit</code> cuántos
    renderizaste y en <code>total</code> el número real; el resto se muestra como <code>+N</code>.
</p>

<x-docs.example name="avatar.group" />

<h2 id="props">Props</h2>

<x-docs.props :components="['avatar', 'avatar.group']" />
