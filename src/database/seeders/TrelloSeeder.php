<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use Illuminate\Database\Seeder;

class TrelloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a demo board
        $board = Board::create([
            'name' => 'Projet Demo',
            'description' => 'Un exemple de board pour démontrer les fonctionnalités',
            'color' => '#0079bf',
        ]);

        // Create lists
        $todoList = BoardList::create([
            'board_id' => $board->id,
            'name' => 'À faire',
            'position' => 0,
        ]);

        $inProgressList = BoardList::create([
            'board_id' => $board->id,
            'name' => 'En cours',
            'position' => 1,
        ]);

        $doneList = BoardList::create([
            'board_id' => $board->id,
            'name' => 'Terminé',
            'position' => 2,
        ]);

        // Create cards for "À faire"
        Card::create([
            'board_list_id' => $todoList->id,
            'title' => 'Configurer l\'environnement de développement',
            'description' => 'Installer Docker, PHP, et les dépendances nécessaires',
            'position' => 0,
            'color' => '#61bd4f',
        ]);

        Card::create([
            'board_list_id' => $todoList->id,
            'title' => 'Créer les modèles de données',
            'description' => 'Board, List, Card avec leurs relations',
            'position' => 1,
            'color' => '#f2d600',
        ]);

        Card::create([
            'board_list_id' => $todoList->id,
            'title' => 'Implémenter le drag & drop',
            'position' => 2,
        ]);

        // Create cards for "En cours"
        Card::create([
            'board_list_id' => $inProgressList->id,
            'title' => 'Développer l\'interface utilisateur',
            'description' => 'Utiliser TailwindCSS pour le design',
            'position' => 0,
            'color' => '#ff9f1a',
            'due_date' => now()->addDays(3),
        ]);

        // Create cards for "Terminé"
        Card::create([
            'board_list_id' => $doneList->id,
            'title' => 'Setup Docker',
            'description' => 'Configuration de Docker avec PHP, MySQL et Nginx',
            'position' => 0,
            'color' => '#61bd4f',
        ]);

        Card::create([
            'board_list_id' => $doneList->id,
            'title' => 'Installer Laravel',
            'position' => 1,
        ]);

        // Create a second board
        $board2 = Board::create([
            'name' => 'Idées Marketing',
            'description' => 'Brainstorming pour les campagnes marketing',
            'color' => '#eb5a46',
        ]);

        $ideasList = BoardList::create([
            'board_id' => $board2->id,
            'name' => 'Idées',
            'position' => 0,
        ]);

        Card::create([
            'board_list_id' => $ideasList->id,
            'title' => 'Campagne réseaux sociaux',
            'position' => 0,
        ]);

        Card::create([
            'board_list_id' => $ideasList->id,
            'title' => 'Newsletter mensuelle',
            'position' => 1,
        ]);
    }
}
