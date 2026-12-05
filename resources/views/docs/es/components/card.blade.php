<p>
    Una superficie con borde que agrupa contenido relacionado. <code>card.header</code>, <code>card.body</code> y
    <code>card.footer</code> son opcionales y añaden el espaciado y los separadores; combínalos como necesites.
</p>

<h2 id="usage">Uso</h2>

<x-docs.example name="card.basic" />

<p>
    Ninguna de las partes tiene props. Las clases de maquetación, como <code>flex</code> o <code>justify-between</code>, se pasan
    con <code>class</code> y se combinan con las de por defecto.
</p>

<h2 id="props">Props</h2>

<x-docs.props :components="['card', 'card.header', 'card.body', 'card.footer']" />
