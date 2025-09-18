<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur admin
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'System',
            'email' => 'admin@medicare.com',
            'phone' => '0123456789',
            'date_of_birth' => '1990-01-01',
            'gender' => 'M',
            'role' => 'admin',
            'address' => '123 Admin Street, Ville',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);

        // Créer un médecin généraliste
        User::create([
            'first_name' => 'Dr. Jean',
            'last_name' => 'Dupont',
            'email' => 'jean.dupont@medicare.com',
            'phone' => '0123456790',
            'date_of_birth' => '1985-05-15',
            'gender' => 'M',
            'role' => 'doctor',
            'specialty' => 'generaliste',
            'address' => '456 Médecin Street, Ville',
            'password' => Hash::make('doctor123'),
            'is_active' => true,
        ]);

        // Créer un cardiologue
        User::create([
            'first_name' => 'Dr. Marie',
            'last_name' => 'Martin',
            'email' => 'marie.martin@medicare.com',
            'phone' => '0123456791',
            'date_of_birth' => '1980-08-20',
            'gender' => 'F',
            'role' => 'specialist',
            'specialty' => 'cardiologue',
            'address' => '789 Cardiologue Street, Ville',
            'password' => Hash::make('cardiologue123'),
            'is_active' => true,
        ]);

        // Créer un patient
        User::create([
            'first_name' => 'Pierre',
            'last_name' => 'Durand',
            'email' => 'pierre.durand@example.com',
            'phone' => '0123456792',
            'date_of_birth' => '1995-12-10',
            'gender' => 'M',
            'role' => 'patient',
            'address' => '321 Patient Street, Ville',
            'password' => Hash::make('patient123'),
            'is_active' => true,
        ]);

        // Créer une secrétaire
        User::create([
            'first_name' => 'Sophie',
            'last_name' => 'Leroy',
            'email' => 'sophie.leroy@medicare.com',
            'phone' => '0123456793',
            'date_of_birth' => '1992-03-25',
            'gender' => 'F',
            'role' => 'secretaire',
            'address' => '654 Secrétaire Street, Ville',
            'password' => Hash::make('secretaire123'),
            'is_active' => true,
        ]);

        // Créer un laborantin
        User::create([
            'first_name' => 'Thomas',
            'last_name' => 'Moreau',
            'email' => 'thomas.moreau@medicare.com',
            'phone' => '0123456794',
            'date_of_birth' => '1988-07-12',
            'gender' => 'M',
            'role' => 'laborantin',
            'address' => '987 Laborantin Street, Ville',
            'password' => Hash::make('laborantin123'),
            'is_active' => true,
        ]);

        $this->command->info('Utilisateurs de test créés avec succès !');
        $this->command->info('Admin: admin@medicare.com / admin123');
        $this->command->info('Médecin: jean.dupont@medicare.com / doctor123');
        $this->command->info('Cardiologue: marie.martin@medicare.com / cardiologue123');
        $this->command->info('Patient: pierre.durand@example.com / patient123');
        $this->command->info('Secrétaire: sophie.leroy@medicare.com / secretaire123');
        $this->command->info('Laborantin: thomas.moreau@medicare.com / laborantin123');
    }
}
