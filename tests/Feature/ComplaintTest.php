<?php

use App\Models\Category;
use App\Models\Complaint;
use App\Models\District;
use App\Models\User;

beforeEach(function () {
    $this->district  = District::create(['name' => 'Ernakulam', 'name_ml' => 'എറണാകുളം']);
    $this->category  = Category::create(['name' => 'Roads', 'name_ml' => 'റോഡ്', 'icon' => '🛣️', 'color' => '#f59e0b']);
});

// ── Public pages ──────────────────────────────────────────────────────────────

test('complaints index is public', function () {
    $this->get(route('complaints.index'))->assertOk();
});

test('complaints create page is public', function () {
    $this->get(route('complaints.create'))->assertOk();
});

// ── Anonymous submission ──────────────────────────────────────────────────────

test('anonymous user can submit a complaint', function () {
    $this->post(route('complaints.store'), [
        'title'          => 'Pothole on NH-66',
        'description'    => 'Large pothole near the junction causing accidents.',
        'category_id'    => $this->category->id,
        'district_id'    => $this->district->id,
        'submitter_name' => 'Rajan',
        'is_public'      => true,
    ])->assertRedirect();

    $complaint = Complaint::first();
    expect($complaint->user_id)->toBeNull()
        ->and($complaint->submitter_name)->toBe('Rajan')
        ->and($complaint->title)->toBe('Pothole on NH-66');
});

test('anonymous complaint stores without name', function () {
    $this->post(route('complaints.store'), [
        'title'       => 'Street light broken',
        'description' => 'Light pole at Main Road is out.',
        'category_id' => $this->category->id,
        'district_id' => $this->district->id,
        'is_public'   => true,
    ])->assertRedirect();

    expect(Complaint::first()->user_id)->toBeNull();
});

// ── Authenticated submission ──────────────────────────────────────────────────

test('logged-in citizen can submit a complaint', function () {
    $user = User::factory()->citizen()->create(['phone' => '9876543210']);

    $this->actingAs($user)
        ->post(route('complaints.store'), [
            'title'       => 'Water supply issue',
            'description' => 'No water for three days in the area.',
            'category_id' => $this->category->id,
            'district_id' => $this->district->id,
            'is_public'   => true,
        ])->assertRedirect();

    expect(Complaint::first()->user_id)->toBe($user->id);
});

test('logged-in user complaint does not store submitter fields', function () {
    $user = User::factory()->citizen()->create(['phone' => '9876543210']);

    $this->actingAs($user)->post(route('complaints.store'), [
        'title'          => 'Test',
        'description'    => 'Some description here.',
        'category_id'    => $this->category->id,
        'district_id'    => $this->district->id,
        'submitter_name' => 'Should be ignored',
        'is_public'      => true,
    ]);

    $complaint = Complaint::first();
    expect($complaint->user_id)->toBe($user->id)
        ->and($complaint->submitter_name)->toBeNull();
});

// ── Complaint show ────────────────────────────────────────────────────────────

test('complaint show page loads', function () {
    $complaint = Complaint::create([
        'title'       => 'Test complaint',
        'description' => 'Test description.',
        'category_id' => $this->category->id,
        'district_id' => $this->district->id,
        'is_public'   => true,
        'status'      => 'pending',
    ]);

    $this->get(route('complaints.show', $complaint))->assertOk();
});

// ── Complaint delete ──────────────────────────────────────────────────────────

test('citizen can delete their own complaint', function () {
    $user = User::factory()->citizen()->create(['phone' => '9876543210']);

    $complaint = Complaint::create([
        'user_id'     => $user->id,
        'title'       => 'To delete',
        'description' => 'Will be deleted.',
        'category_id' => $this->category->id,
        'district_id' => $this->district->id,
        'is_public'   => true,
        'status'      => 'pending',
    ]);

    $this->actingAs($user)
        ->delete(route('complaints.destroy', $complaint))
        ->assertRedirect(route('complaints.index'));

    expect(Complaint::find($complaint->id))->toBeNull();
});

test('citizen cannot delete another users complaint', function () {
    $owner = User::factory()->citizen()->create(['phone' => '9111111111']);
    $other = User::factory()->citizen()->create(['phone' => '9222222222']);

    $complaint = Complaint::create([
        'user_id'     => $owner->id,
        'title'       => 'Protected',
        'description' => 'Cannot be deleted by others.',
        'category_id' => $this->category->id,
        'district_id' => $this->district->id,
        'is_public'   => true,
        'status'      => 'pending',
    ]);

    $this->actingAs($other)
        ->delete(route('complaints.destroy', $complaint))
        ->assertForbidden();
});

test('admin can delete any complaint', function () {
    $admin = User::factory()->admin()->create();

    $complaint = Complaint::create([
        'title'       => 'Admin target',
        'description' => 'Admin will delete this.',
        'category_id' => $this->category->id,
        'district_id' => $this->district->id,
        'is_public'   => true,
        'status'      => 'pending',
    ]);

    $this->actingAs($admin)
        ->delete(route('complaints.destroy', $complaint))
        ->assertRedirect(route('complaints.index'));

    expect(Complaint::find($complaint->id))->toBeNull();
});
