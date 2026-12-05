<p>
    A bordered surface that groups related content. <code>card.header</code>, <code>card.body</code> and
    <code>card.footer</code> are optional and add the padding and dividers; use any combination.
</p>

<h2 id="usage">Usage</h2>

<x-docs.example name="card.basic" />

<p>
    None of the parts have props. Layout classes such as <code>flex</code> or <code>justify-between</code> are passed through
    <code>class</code> and merged with the defaults.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['card', 'card.header', 'card.body', 'card.footer']" />
