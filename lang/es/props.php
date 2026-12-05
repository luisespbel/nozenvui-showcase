<?php

/*
| Descripciones de las props para la wiki, por componente ("modal/panel" para
| <x-nozenv::modal.panel>) y nombre de la prop tal como aparece en su @props.
*/

return [
    'alert' => [
        'variant' => 'Color e icono por defecto: `info`, `success`, `warning`, `error`.',
        'title' => 'Primera línea en negrita sobre el mensaje.',
        'icon' => 'Nombre de icono de Lucide que reemplaza al de la variante.',
        'dismissible' => 'Añade un botón para cerrar la alerta.',
    ],
    'avatar' => [
        'src' => 'URL de la imagen. Si está vacía, se muestran las iniciales.',
        'name' => 'Nombre completo; se usa como texto `alt` y para calcular las iniciales.',
        'size' => '`xs`, `sm`, `md`, `lg` o `xl`.',
        'initials' => 'Reemplaza las iniciales calculadas a partir de `name`.',
    ],
    'avatar/group' => [
        'limit' => 'Cuántos avatares renderizas en el slot; se usa para calcular el contador.',
        'total' => 'Número total de personas. Muestra `+N` para las que superan `limit`.',
        'size' => 'Tamaño del contador, igual que el de los avatares.',
    ],
    'badge' => [
        'variant' => '`default`, `success`, `warning`, `error`, `info`, o `chart-1` a `chart-5` para etiquetas que elige el usuario.',
    ],
    'bottom-nav/item' => [
        'href' => 'URL del enlace. Cada elemento siempre renderiza un `<a>`.',
        'icon' => 'Nombre de icono de Lucide sobre la etiqueta.',
        'active' => 'Resalta el elemento. Si se omite, se detecta comparando la URL actual exacta.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'breadcrumb/item' => [
        'href' => 'URL del enlace. Sin `href`, el elemento es texto plano.',
        'active' => 'Marca la página actual (`aria-current="page"`) y desactiva el enlace.',
        'icon' => 'Nombre de icono de Lucide antes del texto.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'button' => [
        'variant' => '`default`, `ghost`, `outline`, `destructive` o `accent`.',
        'size' => '`sm`, `md` o `lg`.',
        'type' => 'El atributo `type` del botón.',
        'spinner' => '`true` para mostrar un indicador de carga mientras se ejecuta el `wire:click` del botón, o el nombre de la acción o propiedad a vigilar.',
    ],
    'calendar' => [
        'month' => 'Cualquier fecha del mes que se muestra. Hoy por defecto.',
        'weekStart' => 'Primer día de la semana, de `0` (domingo) a `6` (sábado). `1` es lunes.',
    ],
    'calendar/day' => [
        'date' => 'El día que representa.',
        'selected' => 'Resalta el día con el color de acento y añade `aria-pressed`.',
        'today' => 'Marca el contorno del día y añade `aria-current="date"`. Si se omite, se detecta a partir de `date`.',
        'label' => 'Reemplaza la fecha que leen los lectores de pantalla, para que diga qué contiene el día.',
    ],
    'calendar/marker' => [
        'icon' => 'Nombre de icono de Lucide. Usa un icono distinto para cada significado.',
        'color' => '`default`, `accent`, `success`, `warning`, `destructive` o `chart-1` a `chart-5`.',
    ],
    'chart/bar' => [
        'data' => 'Una sola serie: valores, o pares `label`/`value`.',
        'series' => 'Varias series: `name`, `color` opcional y `data`.',
        'labels' => 'Etiquetas del eje X. Por defecto, las de la primera serie.',
        'height' => 'Alto de la gráfica en px.',
        'label' => 'Título pequeño sobre la gráfica.',
        'legend' => 'Nombre en la leyenda para una serie `data`.',
    ],
    'chart/donut' => [
        'value' => 'Valor actual.',
        'max' => 'Valor que representa el círculo completo.',
        'label' => 'Texto principal en el centro.',
        'sublabel' => 'Texto secundario bajo la etiqueta.',
        'size' => 'Ancho máximo en px.',
        'stats' => 'Filas `label`/`value` bajo la gráfica.',
    ],
    'chart/line' => [
        'data' => 'Una sola serie: valores, o pares `label`/`value`.',
        'series' => 'Varias series: `name`, `color` opcional y `data`.',
        'labels' => 'Etiquetas del eje X. Por defecto, las de la primera serie.',
        'height' => 'Alto de la gráfica en px.',
        'label' => 'Título pequeño sobre la gráfica.',
        'legend' => 'Nombre en la leyenda para una serie `data`.',
        'area' => 'Rellena el área bajo cada línea.',
    ],
    'checkbox' => [
        'label' => 'Texto junto al checkbox. También puedes usar el slot.',
        'checked' => 'Estado inicial (se ignora con `wire:model`).',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'color-picker' => [
        'options' => 'Color del tema => etiqueta: `accent`, `success`, `warning`, `destructive`, `chart-1` a `chart-5`. Otros valores se pintan con una muestra neutra.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'combobox' => [
        'name' => 'Renderiza un input oculto con este nombre para formularios clásicos.',
        'options' => 'Textos, pares `valor => etiqueta`, o arrays con `value`, `label` y un `group` opcional.',
        'value' => 'Valor elegido, comparado como texto. Pásalo también al enlazarlo, para que el servidor pinte la selección.',
        'placeholder' => 'Placeholder del input. Por defecto, "Buscar..." traducido.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
        'disabled' => 'Desactiva el input y el botón.',
        'clearable' => 'Muestra un botón que borra la selección. Usa `false` en campos obligatorios.',
        'emptyValue' => 'Valor que se envía al borrar la selección. Usa `""` para una propiedad `string` de Livewire, que no admite `null`.',
    ],
    'dropdown/item' => [
        'href' => 'Renderiza un enlace. Sin `href`, el elemento es un botón.',
        'icon' => 'Nombre de icono de Lucide antes del texto.',
        'destructive' => 'Usa el color destructivo.',
        'type' => 'El atributo `type` del botón cuando no hay `href`.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'dropdown/menu' => [
        'align' => 'Alineación horizontal respecto al disparador: `left` o `right`.',
        'side' => 'Se abre `bottom` (debajo) o `top` (encima) del disparador.',
    ],
    'empty-state' => [
        'icon' => 'Nombre de icono de Lucide sobre el título.',
        'title' => 'Encabezado corto, como "Aún no hay gastos".',
        'description' => 'Una o dos frases bajo el título. El slot por defecto contiene las acciones.',
    ],
    'error' => [
        'for' => 'Nombre del campo del que se lee el primer mensaje del error bag.',
        'message' => 'Mensaje que reemplaza al del error bag.',
    ],
    'fab' => [
        'label' => 'Nombre accesible del botón (su `aria-label`). Es obligatoria, porque el botón solo muestra un icono.',
        'icon' => 'Nombre de icono de Lucide.',
        'variant' => 'Variante del botón: `accent`, `default`, `outline`, `ghost` o `destructive`.',
    ],
    'file-upload' => [
        'name' => 'Nombre del input de archivo nativo, para envíos de formulario clásicos.',
        'accept' => 'Tipos permitidos: tipos MIME, comodines como `image/*` y extensiones como `.pdf`. También se comprueba al soltar.',
        'label' => 'Texto dentro de la zona de arrastre. Traducido por defecto.',
        'hint' => 'Línea más pequeña bajo la etiqueta, como el límite de tamaño.',
        'icon' => 'Nombre de icono de Lucide sobre la etiqueta.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
        'disabled' => 'Impide elegir, soltar y quitar archivos.',
    ],
    'icon' => [
        'name' => 'Nombre del icono en el set de Blade Icons configurado (Lucide por defecto).',
        'size' => 'Ancho y alto en px.',
    ],
    'icon-picker' => [
        'options' => 'Nombre de icono de Lucide => etiqueta.',
        'color' => 'Tiñe la rejilla, con los colores de `icon-tile`.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'icon-tile' => [
        'icon' => 'Nombre de icono de Lucide.',
        'color' => '`default`, `accent`, `success`, `warning`, `destructive` o `chart-1` a `chart-5`.',
        'size' => '`sm`, `md` o `lg`.',
    ],
    'input' => [
        'type' => 'El atributo `type` del input.',
        'prefix' => 'Texto dentro del input, antes del valor.',
        'suffix' => 'Texto dentro del input, después del valor.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'label' => [
        'for' => 'El `id` del campo al que corresponde.',
        'required' => 'Muestra una marca de campo obligatorio.',
    ],
    'layout/app' => [
        'title' => 'Título de la página, antepuesto al nombre de la app en `<title>`.',
    ],
    'layout/auth' => [
        'title' => 'Título de la página, antepuesto al nombre de la app en `<title>`.',
    ],
    'modal' => [
        'name' => 'Permite abrir y cerrar el modal con los eventos `nozenvui-modal-open` y `nozenvui-modal-close`.',
    ],
    'modal/panel' => [
        'title' => 'Título de la cabecera. También añade el botón de cerrar y la etiqueta del diálogo.',
        'size' => 'Ancho máximo: `sm`, `md`, `lg` o `xl`.',
        'side' => 'Dónde aparece el panel: `center`, `right` (panel lateral), `bottom` (hoja inferior) o `responsive` (hoja inferior bajo `lg` y panel lateral desde `lg`). Un valor desconocido se trata como `center`.',
    ],
    'nav/brand' => [
        'href' => 'URL del enlace.',
        'icon' => 'Nombre de icono de Lucide antes del nombre.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'nav/link' => [
        'href' => 'URL del enlace.',
        'active' => 'Resalta el enlace. Si se omite, se detecta a partir de la URL actual.',
        'icon' => 'Nombre de icono de Lucide antes del texto.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'picker' => [
        'name' => 'Añade un input oculto con el valor elegido, para envíos de formulario clásicos.',
        'value' => 'Valor elegido. Pásalo también al enlazarlo, para que el servidor pinte la selección antes de hidratar.',
        'columns' => 'Número de columnas de la rejilla. Las flechas arriba y abajo avanzan esa cantidad.',
        'placeholder' => 'Texto que se muestra mientras no hay selección. Traducido por defecto.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'picker/option' => [
        'value' => 'Valor que elige esta opción.',
        'label' => 'Nombre accesible y tooltip (`title`), porque la opción suele mostrar solo un icono o un color.',
    ],
    'progress' => [
        'value' => 'Valor actual, en la misma unidad que `max`.',
        'max' => 'Valor de la barra llena. Con `0` o menos, la barra se queda vacía.',
        'variant' => 'Color de la barra: `accent`, `success`, `warning` o `destructive`.',
        'label' => 'Nombre accesible (`aria-label`). Sin ella, pasa `aria-labelledby`.',
    ],
    'radio' => [
        'label' => 'Texto junto al radio. También puedes usar el slot.',
        'value' => 'El valor del radio.',
        'checked' => 'Estado inicial (se ignora con `wire:model`).',
        'error' => 'Marca el radio como inválido. Muestra el mensaje una sola vez con `<x-nozenv::error>`.',
    ],
    'segmented' => [
        'options' => 'Pares valor => etiqueta, uno por segmento.',
        'label' => 'Nombre accesible del grupo (`aria-label`).',
        'name' => 'Nombre de los radios. Sale de `wire:model` o se genera si se omite.',
        'value' => 'Valor elegido. Pásalo también al enlazarlo, para que el servidor pinte la selección antes de hidratar.',
    ],
    'select' => [
        'placeholder' => 'Primera opción desactivada que se muestra mientras no hay selección.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'sidebar/group' => [
        'label' => 'Encabezado pequeño sobre los enlaces.',
    ],
    'sidebar/link' => [
        'href' => 'URL del enlace.',
        'icon' => 'Nombre de icono de Lucide antes del texto.',
        'active' => 'Resalta el enlace. Si se omite, se detecta a partir de la URL actual.',
        'badge' => 'Contador o texto corto al final del enlace.',
        'navigate' => 'Añade `wire:navigate` al enlace.',
    ],
    'stat' => [
        'label' => 'Rótulo pequeño en mayúsculas.',
        'value' => 'La cifra. También puedes usar el slot por defecto, por ejemplo para un badge.',
        'hint' => 'Línea secundaria bajo el valor.',
        'color' => 'Color del valor: `default`, `accent`, `success`, `warning` o `destructive`.',
    ],
    'table' => [
        'striped' => 'Sombrea las filas pares.',
    ],
    'table/cell' => [
        'align' => '`left`, `center` o `right`.',
    ],
    'table/head' => [
        'align' => '`left`, `center` o `right`.',
    ],
    'table/row' => [
        'href' => 'Convierte toda la fila en un enlace a esta URL.',
    ],
    'textarea' => [
        'rows' => 'Líneas de texto visibles.',
        'error' => 'Mensaje de error que reemplaza al del error bag.',
        'showError' => '`false` para mantener el estilo de error sin mostrar el mensaje.',
    ],
    'theme/color' => [
        'token' => 'Token de color del tema para la barra: `bg` por defecto, o cualquier otro como `surface`.',
    ],
    'theme/toggle' => [
        'size' => 'Tamaño del icono en px.',
    ],
    'toaster' => [
        'position' => '`top-left`, `top-center`, `top-right`, `bottom-left`, `bottom-center` o `bottom-right`. Sobrescribe la config `toast.position`. Un valor desconocido se trata como `bottom-right`.',
    ],
    'user-menu' => [
        'name' => 'Nombre que se muestra en el disparador y en la cabecera del menú.',
        'email' => 'Email bajo el nombre en la cabecera del menú.',
        'avatar' => 'URL de la imagen del avatar. Si está vacía, se muestran las iniciales.',
        'initials' => 'Reemplaza las iniciales calculadas a partir de `name`.',
        'align' => 'Alineación del menú: `left` o `right`.',
        'side' => 'Se abre `bottom` o `top`.',
    ],
];
