<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;

class TestSeeder extends Seeder
{
    public function run(): void
    {
       $tests = [
    ['slug' => 'asrs',      'title' => 'ASRS v1.1 — Auto-évaluation TDAH',          'description' => 'Grille d\'auto-évaluation des symptômes du TDAH chez l\'adulte.', 'domaine' => 'tdah',       'icon' => '🧠', 'color' => '#f97316', 'source' => 'OMS / Harvard Medical School'],
    ['slug' => 'mews',      'title' => 'MEWS — Errance Mentale',                     'description' => 'Évaluation de l\'errance mentale excessive.',                       'domaine' => 'tdah',       'icon' => '💭', 'color' => '#f97316', 'source' => 'Mowlem et al.'],
    ['slug' => 'aq10',      'title' => 'AQ-10 — Quotient du Spectre Autistique',     'description' => 'Version courte du test de dépistage des traits autistiques.',       'domaine' => 'autisme',    'icon' => '🧩', 'color' => '#a855f7', 'source' => 'Cambridge Autism Research Centre'],
    ['slug' => 'aq50',      'title' => 'AQ-50 — Quotient du Spectre Autistique',     'description' => 'Évaluation complète des traits autistiques en 50 questions.',       'domaine' => 'autisme',    'icon' => '🧩', 'color' => '#a855f7', 'source' => 'Baron-Cohen et al.'],
    ['slug' => 'audit',     'title' => 'AUDIT — Consommation d\'Alcool',             'description' => 'Test de dépistage des troubles liés à la consommation d\'alcool.',  'domaine' => 'addictions', 'icon' => '🍷', 'color' => '#ef4444', 'source' => 'OMS'],
    ['slug' => 'cast',      'title' => 'CAST — Usage du Cannabis',                   'description' => 'Test de dépistage de l\'usage problématique du cannabis.',           'domaine' => 'addictions', 'icon' => '🌿', 'color' => '#16a34a', 'source' => 'OFDT'],
    ['slug' => 'sas',       'title' => 'SAS-SV — Addiction aux Écrans',              'description' => 'Évaluation de l\'usage problématique du smartphone.',                'domaine' => 'addictions', 'icon' => '📱', 'color' => '#6366f1', 'source' => 'Kwon et al.'],
    ['slug' => 'sensoriel', 'title' => 'Profil Sensoriel',                           'description' => 'Évaluation de votre sensibilité aux stimuli de l\'environnement.',   'domaine' => 'sensoriel',  'icon' => '👁️', 'color' => '#3b82f6', 'source' => 'Questionnaire exploratoire'],
    ['slug' => 'emotions',  'title' => 'Régulation Émotionnelle',                    'description' => 'Évaluation de votre gestion des émotions et de l\'anxiété.',         'domaine' => 'emotions',   'icon' => '❤️', 'color' => '#ec4899', 'source' => 'Questionnaire exploratoire'],
];

        foreach ($tests as $test) {
            Test::create($test);
        }
    }
}