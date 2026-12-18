<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_submission_saves_data_and_dispatches_job(): void
    {
        Queue::fake();

        $payload = [
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'subject' => 'Pertanyaan Proyek',
            'message' => 'Halo, saya tertarik berdiskusi mengenai proyek web.',
        ];

        $response = $this->post('/contact', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'subject' => 'Pertanyaan Proyek',
        ]);

        Queue::assertPushed(SendContactNotification::class, function ($job) {
            return $job->contact->email === 'budi@example.com';
        });
    }

    public function test_invalid_contact_submission_returns_validation_errors_and_does_not_save(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name'    => '',
            'email'   => 'bukan-email',
            'message' => 'Pendek',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }
}
