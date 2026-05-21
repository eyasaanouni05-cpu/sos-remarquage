<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TowingProfile;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "\n🌱 Création des utilisateurs de test...\n";

        // ================================
        // 1️⃣ ADMIN
        // ================================
        $admin = User::create([
            'name' => 'Admin SOS',
            'email' => 'admin@sos.tn',
            'phone' => '+21612345678',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);
        echo "✅ Admin créé: admin@sos.tn\n";

        // ================================
        // 2️⃣ CLIENT
        // ================================
        $client = User::create([
            'name' => 'Ahmed Ben Ali',
            'email' => 'client@test.tn',
            'phone' => '+21698765432',
            'password' => Hash::make('password'),
            'role' => 'client',
            'vehicle_model' => 'Peugeot 206',
            'vehicle_plate' => 'TU-1234-123',
            'address' => 'Avenue Habib Bourguiba, Tunis',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);
        echo "✅ Client créé: client@test.tn\n";

        // ================================
        // 3️⃣ REMORQUEUR 1 (Tunis Centre)
        // ================================
        $towing1 = User::create([
            'name' => 'Mohamed Remorquage',
            'email' => 'towing1@test.tn',
            'phone' => '+21623456789',
            'password' => Hash::make('password'),
            'role' => 'towing',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);

        TowingProfile::create([
            'user_id' => $towing1->id,
            'company_name' => 'SOS Remorquage Express',
            'siret_number' => '12345678901234',
            'address' => 'Rue de Marseille, Tunis',
            'latitude' => 36.8065,   // Tunis Centre
            'longitude' => 10.1815,
            'base_price' => 50.00,
            'price_per_km' => 2.00,
            'is_available' => true,
            'is_verified' => true,
            'average_rating' => 4.5,
            'total_ratings' => 10,
        ]);
        echo "✅ Remorqueur 1 créé: towing1@test.tn (Tunis Centre)\n";

        // ================================
        // 4️⃣ REMORQUEUR 2 (Ariana)
        // ================================
        $towing2 = User::create([
            'name' => 'Karim Assistance',
            'email' => 'towing2@test.tn',
            'phone' => '+21625789456',
            'password' => Hash::make('password'),
            'role' => 'towing',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);

        TowingProfile::create([
            'user_id' => $towing2->id,
            'company_name' => 'Assistance Auto Rapide',
            'siret_number' => '98765432109876',
            'address' => 'Avenue de la République, Ariana',
            'latitude' => 36.8625,   // Ariana
            'longitude' => 10.1956,
            'base_price' => 45.00,
            'price_per_km' => 1.80,
            'is_available' => true,
            'is_verified' => true,
            'average_rating' => 4.8,
            'total_ratings' => 25,
        ]);
        echo "✅ Remorqueur 2 créé: towing2@test.tn (Ariana)\n";

        // ================================
        // 5️⃣ REMORQUEUR 3 (Ben Arous)
        // ================================
        $towing3 = User::create([
            'name' => 'Sami Dépannage',
            'email' => 'towing3@test.tn',
            'phone' => '+21628951753',
            'password' => Hash::make('password'),
            'role' => 'towing',
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ]);

        TowingProfile::create([
            'user_id' => $towing3->id,
            'company_name' => 'Dépannage 24/7',
            'siret_number' => '11223344556677',
            'address' => 'Route de la Gare, Ben Arous',
            'latitude' => 36.7540,   // Ben Arous
            'longitude' => 10.2277,
            'base_price' => 40.00,
            'price_per_km' => 1.50,
            'is_available' => false,  // Indisponible pour test
            'is_verified' => true,
            'average_rating' => 4.2,
            'total_ratings' => 8,
        ]);
        echo "✅ Remorqueur 3 créé: towing3@test.tn (Ben Arous - Indisponible)\n";

        // ================================
        // 6️⃣ REMORQUEUR 4 (Non vérifié)
        // ================================
        $towing4 = User::create([
            'name' => 'Mehdi Nouveau',
            'email' => 'towing4@test.tn',
            'phone' => '+21629753456',
            'password' => Hash::make('password'),
            'role' => 'towing',
            'phone_verified_at' => now(),
        ]);

        TowingProfile::create([
            'user_id' => $towing4->id,
            'company_name' => 'Nouveau Remorquage',
            'siret_number' => '55667788990011',
            'address' => 'Avenue Mohamed V, La Marsa',
            'latitude' => 36.8780,   // La Marsa
            'longitude' => 10.3250,
            'base_price' => 55.00,
            'price_per_km' => 2.20,
            'is_available' => true,
            'is_verified' => false,  // Non vérifié pour test
            'average_rating' => 0,
            'total_ratings' => 0,
        ]);
        echo "✅ Remorqueur 4 créé: towing4@test.tn (Non vérifié)\n";

        // ================================
        // 7️⃣ SETTINGS (Configuration)
        // ================================
        Setting::create([
            'key' => 'commission_rate',
            'value' => '15',
        ]);
        echo "✅ Configuration: Taux de commission = 15%\n";

        Setting::create([
            'key' => 'platform_name',
            'value' => 'SOS Remorquage',
        ]);

        Setting::create([
            'key' => 'support_phone',
            'value' => '+216 71 123 456',
        ]);

        Setting::create([
            'key' => 'support_email',
            'value' => 'support@sos-remorquage.tn',
        ]);

        // ================================
        // 📊 RÉSUMÉ
        // ================================
        echo "\n" . str_repeat('=', 60) . "\n";
        echo "✅ SEEDING TERMINÉ AVEC SUCCÈS!\n";
        echo str_repeat('=', 60) . "\n\n";
        
        echo "📧 CREDENTIALS:\n";
        echo "   👑 Admin:        admin@sos.tn / password\n";
        echo "   👤 Client:       client@test.tn / password\n";
        echo "   🚗 Remorqueur 1: towing1@test.tn / password (✅ Dispo, Tunis)\n";
        echo "   🚗 Remorqueur 2: towing2@test.tn / password (✅ Dispo, Ariana)\n";
        echo "   🚗 Remorqueur 3: towing3@test.tn / password (❌ Indispo, Ben Arous)\n";
        echo "   🚗 Remorqueur 4: towing4@test.tn / password (⚠️ Non vérifié, La Marsa)\n";
        echo "\n";
        echo "⚙️  Commission: 15%\n";
        echo "\n";
    }
}