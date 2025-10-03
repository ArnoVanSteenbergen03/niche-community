<?php

namespace App\Controllers;

use App\Models\Character;

class Characters extends BaseController
{
    private $characterModel;

    public function __construct()
    {
        parent::__construct();
        $this->characterModel = new Character();
    }

    public function index()
    {
        $search = $_GET['search'] ?? '';

        if (!empty($search)) {
            $characters = $this->characterModel->searchByName($search);
        } else {
            $characters = $this->characterModel->getAllCharacters();
        }

        $this->loadView('character', [
            'characters' => $characters,
            'title' => 'Star Wars Characters'
        ]);
    }

    public function detail($id = null)
    {
        if (!$id) {
            $this->redirect('/characters');
            return;
        }

        $character = $this->characterModel->getCharacterById($id);

        if (!$character) {
            $this->loadView('list', [
                'characters' => [],
                'title' => 'Character Not Found'
            ]);
            return;
        }

        $comments = $this->characterModel->getCharacterComments($id);

        $this->loadView('detail', [
            'character' => $character,
            'comments' => $comments,
            'title' => $character['name'] . ' - Character Details'
        ]);
    }
}