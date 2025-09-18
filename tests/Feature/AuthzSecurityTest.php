<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthzSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createNonAdminUser(): User
    {
        return User::create([
            'first_name' => 'Awa',
            'last_name' => 'Diop',
            'email' => 'awa.diop@example.com',
            'phone' => '770000001',
            'date_of_birth' => '1992-02-02',
            'gender' => 'F',
            'role' => 'doctor',
            'specialty' => 'generaliste',
            'address' => 'Dakar',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = $this->createNonAdminUser();
        $this->actingAs($user);

        $response = $this->get('/admin');

        $response->assertStatus(403);
    }
}


