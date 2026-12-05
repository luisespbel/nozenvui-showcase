<p>A bar that shows how far a value has come towards a maximum, with the <code>progressbar</code> role.</p>

<h2 id="variants">Variants</h2>

<x-docs.example name="progress.variants" />

<p>
    It needs an accessible name: pass <code>label</code>, or <code>aria-labelledby</code> pointing to a visible heading.
    <code>class</code> and any other attribute go to the bar.
</p>

<h2 id="budget">Real units and thresholds</h2>

<p>
    <code>value</code> and <code>max</code> can be in the unit of your data, such as cents. The component does not pick the color
    from the progress: the thresholds are your app's decision. Here, a budget turns yellow at 80&nbsp;% and red at 100&nbsp;%.
</p>

<x-docs.example name="progress.budget" />

<ul>
    <li>
        A <code>value</code> over <code>max</code>, like <em>Travel</em>, fills the bar without overflowing it, and
        <code>aria-valuenow</code> never goes past <code>max</code>. Show the real figure next to it, as the badge does.
    </li>
    <li>With <code>max</code> at <code>0</code> or less, the bar stays empty instead of dividing by zero.</li>
</ul>

<h2 id="props">Props</h2>

<x-docs.props components="progress" />
