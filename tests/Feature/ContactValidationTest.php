<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Contact;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_contact_required_fields_trigger_validation_errors()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('contacts.store'), [])
            ->assertSessionHasErrors(['name', 'contact', 'email']);
    }

    public function test_store_contact_invalid_field_values_trigger_validation_errors()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('contacts.store'), [
                'name' => 'abc',
                'contact' => '12345',
                'email' => 'not-an-email'
            ])
            ->assertSessionHasErrors(['name', 'contact', 'email']);
    }

    public function test_update_contact_invalid_field_values_trigger_validation_errors()
    {
        $user = User::factory()->create();

        $contact = Contact::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->put(route('contacts.update', $contact->id), [
                'name' => 'abc',
                'contact' => '12345',
                'email' => 'invalid-email'
            ])
            ->assertSessionHasErrors(['name', 'contact', 'email']);
    }

    public function test_update_contact_without_fields_passes_validation()
    {
        $user = User::factory()->create();

        $contact = Contact::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->put(route('contacts.update', $contact->id), []);

        $response->assertSessionDoesntHaveErrors();
    }
}
