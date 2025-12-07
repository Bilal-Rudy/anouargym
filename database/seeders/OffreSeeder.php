<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Offre;

class OffreSeeder extends Seeder
{
    public function run(): void
    {
        Offre::create([
            'titre' => 'Formule Débutant (Hommes)',
            'description' => 'Un mois d’entraînement pour découvrir la salle.',
            'genre' => 'homme',
            'duree_mois' => 1,
            'prix' => 100,
            'prix_tapis_roulant' => 150,
        ]);

        Offre::create([
            'titre' => 'Pack Intermédiaire (Hommes)',
            'description' => '3 mois d’entraînement avec tapis roulant inclus.',
            'genre' => 'homme',
            'duree_mois' => 3,
            'prix' => 250,
            'prix_tapis_roulant' => 300,
        ]);

        Offre::create([
            'titre' => 'Formule Fit (Femmes)',
            'description' => 'Programme de 6 mois avec coach dédié.',
            'genre' => 'femme',
            'duree_mois' => 6,
            'prix' => 400,
            'prix_tapis_roulant' => 450,
        ]);
    }
}
