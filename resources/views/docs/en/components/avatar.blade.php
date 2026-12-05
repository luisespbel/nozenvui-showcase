<p>
    A square avatar that shows an image, or the person's initials when there is none.
</p>

<h2 id="sizes">Sizes and initials</h2>

<p>
    The initials come from the first two words of <code>name</code>, which is also the image's <code>alt</code> text.
    Pass <code>initials</code> to set them yourself, and <code>src</code> to show a picture.
</p>

<x-docs.example name="avatar.sizes" />

<h2 id="group">Group</h2>

<p>
    <code>avatar.group</code> overlaps the avatars in its slot. Render only the first few, set <code>limit</code> to how many you
    rendered and <code>total</code> to the real count; the rest is shown as <code>+N</code>.
</p>

<x-docs.example name="avatar.group" />

<h2 id="props">Props</h2>

<x-docs.props :components="['avatar', 'avatar.group']" />
