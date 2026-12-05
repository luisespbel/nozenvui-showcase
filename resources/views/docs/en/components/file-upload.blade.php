<p>
    A drag-and-drop area for a single file, built on a native file input, so the keyboard works. It previews images with a
    thumbnail and other files with a document icon, shows the name and size, and has a button to remove the file.
</p>

<h2 id="livewire">With Livewire</h2>

<p>
    Add the <code>WithFileUploads</code> trait to the component and bind the property with <code>wire:model</code>. Try an image, a
    PDF, a file over 1&nbsp;MB to see the server's validation error, and a dropped file that is not an image or a PDF.
</p>

<x-docs.example name="file-upload.livewire" :files="['resources/views/components/demos/⚡file-upload.blade.php']" />

<ul>
    <li>
        <code>id</code> and <code>wire:model</code> go to the native input, because Livewire only uploads from an
        <code>&lt;input type="file"&gt;</code>. Dropped files go through that same input, so any <code>wire:model</code> modifier
        works.
    </li>
    <li>
        A bar shows the upload progress. It is easy to miss on a local server: pick a file of a few megabytes, or throttle the
        network in the browser's developer tools.
    </li>
    <li>It accepts a single file. When several are dropped, it keeps the first one.</li>
    <li>
        Removing the file, or emptying the property on the server, for example with <code>$this-&gt;reset('receipt')</code>,
        clears the preview. Try the <em>Clear</em> button.
    </li>
    <li>
        The preview only exists while the browser holds the <code>File</code>. If the property already has a file when the page
        loads, no preview is shown.
    </li>
</ul>

<h2 id="accept">Allowed types</h2>

<p>
    <code>accept</code> takes MIME types, wildcards such as <code>image/*</code> and extensions such as <code>.pdf</code>. The
    file picker uses it, and it is also checked when a file is dropped, with a translated error. It only helps the user: always
    validate on the server.
</p>

<h2 id="alpine">Without Livewire</h2>

<p><code>x-model</code> receives the selected <code>File</code>, or <code>null</code> when it is removed.</p>

<x-docs.example name="file-upload.alpine" />

<h2 id="disabled">Disabled and custom icon</h2>

<x-docs.example name="file-upload.disabled" />

<x-nozenv::alert variant="warning" class="docs-note" title="Content Security Policy">
    Thumbnails use <code>blob:</code> URLs. If your app sends a CSP header, add <code>blob:</code> to <code>img-src</code>.
</x-nozenv::alert>

<h2 id="props">Props</h2>

<x-docs.props components="file-upload" />
