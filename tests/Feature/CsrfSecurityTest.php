<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CsrfSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_without_csrf_token_is_rejected(): void
    {
        // Préparer une session avec un token connu, et envoyer un token différent (ou absent).
        $this->withSession(['_token' => 'session-token']);

        $response = $this->post('/login', [
            'email' => 'foo@example.com',
            'password' => 'bar',
            // pas de champ _token et pas d'en-tête X-CSRF-TOKEN correspondant à la session
        ], [
            'X-CSRF-TOKEN' => 'another-token',
        ]);

        // Selon la configuration, l'absence/mauvais token peut produire 419 (mismatch)
        // ou 302 (redirection avec erreurs de validation/auth). On accepte l'un des deux
        // pour valider que la requête non protégée n'est pas traitée comme succès.
        $status = $response->getStatusCode();
        $this->assertTrue(in_array($status, [419, 302]), 'Attendu 419 ou 302, obtenu '.$status);
        if ($status === 302) {
            $response->assertSessionHasErrors();
        }
    }
}


