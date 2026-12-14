<?php

namespace Database\Seeders;

use App\Models\Dinosaur;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrators
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD')]
        );

        // Dinozauri: nosaukums, periods, barība, apraksts
        $dinosaurs = [
            ['Plateozaurs', 'Triass', 'Augēdājs', 'Liels augēdājs ar garu kaklu.'],
            ['Coelophysis', 'Triass', 'Gaļēdājs', 'Neliels, viegls un ātrs plēsējs.'],
            ['Stegozaurs', 'Jura', 'Augēdājs', 'Uz muguras plātnes, uz astes dzeloņi.'],
            ['Allozaurs', 'Jura', 'Gaļēdājs', 'Liels juras perioda plēsējs.'],
            ['Triceratopss', 'Krīts', 'Augēdājs', 'Trīs ragi un kaula apkakle.'],
            ['Tiranozaurs', 'Krīts', 'Gaļēdājs', 'Milzīgs plēsējs ar spēcīgiem žokļiem.'],
        ];

        foreach ($dinosaurs as [$name, $period, $diet, $description]) {
            Dinosaur::updateOrCreate(
                ['name' => $name],
                compact('period', 'diet', 'description')
            );
        }
    }
}
