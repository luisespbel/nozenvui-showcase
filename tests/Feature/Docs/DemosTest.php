<?php

use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

test('form demo renders validation errors next to each control', function () {
    Livewire::test('demos.form-validation')
        ->call('save')
        ->assertHasErrors(['name', 'email', 'region', 'country', 'plan', 'terms'])
        ->assertSee('The name field is required.')
        ->assertSee('The plan field is required.')
        ->assertSee('The terms field must be accepted.')
        ->assertSeeHtml('aria-invalid="true"');
});

test('form demo saves a valid profile and shows a toast', function () {
    Livewire::test('demos.form-validation')
        ->set('name', 'Ada Lovelace')
        ->set('email', 'ada@example.com')
        ->set('region', 'mx')
        ->set('country', 'Mexico')
        ->set('plan', 'pro')
        ->set('terms', true)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('toast', message: 'Profile for Ada Lovelace saved.', type: 'success');
});

test('form demo sets the combobox value from the server', function () {
    Livewire::test('demos.form-validation')
        ->call('setCountryFromServer')
        ->assertSet('country', 'Mexico');
});

test('modals demo opens a named modal and closes the bound one', function () {
    Livewire::test('demos.modals')
        ->call('openInvite')
        ->assertDispatched('nozenvui-modal-open', name: 'invite')
        ->set('showDelete', true)
        ->call('delete')
        ->assertSet('showDelete', false)
        ->assertDispatched('toast', type: 'error');
});

test('toasts demo dispatches toasts and flashes one before redirecting', function () {
    Livewire::test('demos.toasts')
        ->call('notify', 'warning')
        ->assertDispatched('toast', type: 'warning')
        ->call('saveAndRedirect')
        ->assertRedirect(route('docs.show', 'guides/livewire'));

    expect(session('nozenvui.toasts.0.title'))->toBe('Redirected');
});

test('segmented demo filters by type and switches the view', function () {
    Livewire::test('demos.segmented')
        ->assertSee('Rent')
        ->assertDontSee('Salary')
        ->set('type', 'income')
        ->assertSee('Salary')
        ->assertDontSee('Rent')
        ->set('view', 'grid')
        ->assertSeeHtml('sm:grid-cols-3');
});

test('segmented demo reads the view from the query string', function () {
    Livewire::withQueryParams(['view' => 'grid'])
        ->test('demos.segmented')
        ->assertSet('view', 'grid');
});

test('picker demo tints the icon tile with the picked color', function () {
    Livewire::test('demos.picker')
        ->set('color', 'chart-3')
        ->set('icon', 'plane')
        ->assertSeeHtml('text-nz-chart-3')
        ->assertSee('Saved as');
});

test('file upload demo attaches a valid receipt and resets the field', function () {
    Livewire::test('demos.file-upload')
        ->set('showReceipt', true)
        ->set('receipt', UploadedFile::fake()->image('receipt.jpg'))
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('receipt', null)
        ->assertSet('showReceipt', false)
        ->assertDispatched('toast', message: 'Receipt receipt.jpg attached.', type: 'success');
});

test('file upload demo rejects files that are too large or of the wrong type', function (string $name, int $kilobytes) {
    Livewire::test('demos.file-upload')
        ->set('receipt', UploadedFile::fake()->create($name, $kilobytes))
        ->call('save')
        ->assertHasErrors('receipt')
        ->assertSeeHtml('aria-invalid="true"');
})->with([
    'too large' => ['receipt.pdf', 2048],
    'wrong type' => ['receipt.txt', 10],
]);

test('calendar demo moves between months and selects a day', function () {
    $this->travelTo('2026-01-20');

    Livewire::test('demos.calendar')
        ->assertSet('month', '2026-01')
        ->call('previousMonth')
        ->assertSet('month', '2025-12')
        ->call('nextMonth')
        ->call('nextMonth')
        ->assertSet('month', '2026-02')
        ->assertSeeHtml('aria-label="28 February 2026, Savings transfer"')
        ->call('select', '2026-02-14')
        ->assertSet('selected', '2026-02-14')
        ->assertSeeText('Selected: 2026-02-14');
});
