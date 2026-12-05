<p>
    La rejilla de un mes: los días de la semana traducidos y los huecos antes del día 1. Los días los renderizas tú en su slot, un
    <code>calendar.day</code> por cada uno, así que cada día puede llevar sus propios marcadores y acciones.
</p>

<h2 id="month">Un mes</h2>

<p>
    Cada día es un botón con los estados <code>selected</code> y <code>today</code>; hoy se detecta a partir de la fecha. Los
    marcadores son iconos pequeños de color que dicen qué contiene el día.
</p>

<x-docs.example name="calendar.month" />

<ul>
    <li>
        Los marcadores se ocultan a los lectores de pantalla. Dale al día un <code>label</code> que diga qué contiene, y usa un icono
        distinto para cada significado: el color por sí solo no llega a todo el mundo.
    </li>
    <li>
        Los días de la semana y las fechas que leen los lectores de pantalla siguen el idioma de la app. Cambia la wiki a English para
        verlos en inglés.
    </li>
</ul>

<h2 id="week-start">Primer día de la semana</h2>

<p><code>week-start</code> va de <code>0</code> (domingo) a <code>6</code> (sábado). El valor por defecto, <code>1</code>, es el lunes.</p>

<x-docs.example name="calendar.week-start" />

<h2 id="livewire">Con Livewire</h2>

<p>
    El calendario no incluye navegación entre meses: cada app decide cómo moverse, así que añade tus propios botones. Cualquier
    atributo de un día, como <code>wire:click</code>, va a su botón.
</p>

<x-docs.example name="calendar.livewire" :files="['resources/views/components/demos/⚡calendar.blade.php']" />

<h2 id="props">Props</h2>

<x-docs.props :components="['calendar', 'calendar.day', 'calendar.marker']" />
