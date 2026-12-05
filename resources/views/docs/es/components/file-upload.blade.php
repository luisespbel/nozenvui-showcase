<p>
    Una zona de arrastrar y soltar para un solo archivo, construida sobre un input de archivo nativo, así que funciona con el
    teclado. Muestra una miniatura de las imágenes y un icono de documento para el resto, junto con el nombre, el tamaño y un botón
    para quitar el archivo.
</p>

<h2 id="livewire">Con Livewire</h2>

<p>
    Añade el trait <code>WithFileUploads</code> al componente y enlaza la propiedad con <code>wire:model</code>. Prueba con una
    imagen, con un PDF, con un archivo de más de 1&nbsp;MB para ver el error de validación del servidor, y arrastrando un archivo que
    no sea ni imagen ni PDF.
</p>

<x-docs.example name="file-upload.livewire" :files="['resources/views/components/demos/⚡file-upload.blade.php']" />

<ul>
    <li>
        <code>id</code> y <code>wire:model</code> van al input nativo, porque Livewire solo sube archivos desde un
        <code>&lt;input type="file"&gt;</code>. Los archivos arrastrados pasan por ese mismo input, así que da igual el modificador de
        <code>wire:model</code>.
    </li>
    <li>
        Una barra muestra el progreso de la subida. En un servidor local apenas se ve: elige un archivo de varios megas o limita la red
        en las herramientas de desarrollo del navegador.
    </li>
    <li>Solo admite un archivo. Si se arrastran varios, se queda con el primero.</li>
    <li>
        Quitar el archivo, o vaciar la propiedad en el servidor, por ejemplo con <code>$this-&gt;reset('receipt')</code>, borra la
        vista previa. Prueba el botón <em>Clear</em>.
    </li>
    <li>
        La vista previa solo existe mientras el navegador conserva el <code>File</code>. Si la propiedad ya tiene un archivo al cargar
        la página, no se muestra.
    </li>
</ul>

<h2 id="accept">Tipos permitidos</h2>

<p>
    <code>accept</code> admite tipos MIME, comodines como <code>image/*</code> y extensiones como <code>.pdf</code>. Lo usa el
    selector de archivos y también se comprueba al soltar un archivo, con un error traducido. Es solo una ayuda para el usuario:
    valida siempre en el servidor.
</p>

<h2 id="alpine">Sin Livewire</h2>

<p><code>x-model</code> recibe el <code>File</code> elegido, o <code>null</code> cuando se quita.</p>

<x-docs.example name="file-upload.alpine" />

<h2 id="disabled">Desactivado e icono propio</h2>

<x-docs.example name="file-upload.disabled" />

<x-nozenv::alert variant="warning" class="docs-note" title="Content Security Policy">
    Las miniaturas usan URLs <code>blob:</code>. Si tu app envía una cabecera CSP, añade <code>blob:</code> a <code>img-src</code>.
</x-nozenv::alert>

<h2 id="props">Props</h2>

<x-docs.props components="file-upload" />
