<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorUser(): User
    {
        return User::create([
            'first_name' => 'Jean',
            'last_name' => 'Doe',
            'email' => 'jean.doe@example.com',
            'phone' => '770000000',
            'date_of_birth' => '1990-01-01',
            'gender' => 'M',
            'role' => 'doctor',
            'specialty' => 'generaliste',
            'address' => 'Dakar',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_doctor_can_access_consultations_index(): void
    {
        $user = $this->createDoctorUser();
        $this->actingAs($user);

        $response = $this->get('/consultations');
        $response->assertStatus(200);
    }

    public function test_consultations_index_performance_under_5s(): void
    {
        $user = $this->createDoctorUser();
        $this->actingAs($user);

        $start = microtime(true);
        $response = $this->get('/consultations');
        $durationMs = (microtime(true) - $start) * 1000;

        $response->assertStatus(200);
        $this->assertLessThan(5000, $durationMs, 'Réponse > 5s');
    }
}


