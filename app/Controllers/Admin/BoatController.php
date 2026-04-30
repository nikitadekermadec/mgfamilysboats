<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\BoatRepository;

class BoatController extends Controller
{
    public function index(): void
    {
        $boats = [];

        try {
            $boats = (new BoatRepository())->findAll('sort_order ASC, id DESC');
        } catch (\Throwable $e) {
            logger('error', 'Admin boats load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/boats/index', [
            'pageTitle' => 'Bateaux',
            'boats' => $boats,
        ]);
    }

    public function create(): void
    {
        $this->view('admin/boats/create', ['pageTitle' => 'Nouveau bateau']);
    }

    public function store(): void
    {
        $input = $this->request->only(['name', 'slug', 'capacity', 'short_description', 'description', 'status', 'sort_order']);

        $validation = Validator::validate($input, [
            'name' => 'required|max:120',
            'slug' => 'required|max:150',
            'capacity' => 'required|integer',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', 'Merci de corriger les champs du bateau.');
            $this->redirect('/admin/boats/create');
        }

        try {
            (new BoatRepository())->insert([
                'name' => $input['name'],
                'slug' => $input['slug'],
                'capacity' => (int) $input['capacity'],
                'short_description' => $input['short_description'],
                'description' => $input['description'],
                'status' => $input['status'],
                'sort_order' => (int) ($input['sort_order'] ?? 0),
                'is_featured' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            Session::clearOldInput();
            Session::flash('success', 'Bateau créé avec succès.');
            $this->redirect('/admin/boats');
        } catch (\Throwable $e) {
            logger('error', 'Admin boat create failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', 'Impossible de créer le bateau.');
            $this->redirect('/admin/boats/create');
        }
    }

    public function edit(string $id): void
    {
        $boat = null;

        try {
            $boat = (new BoatRepository())->findById((int) $id);
        } catch (\Throwable $e) {
            logger('error', 'Admin boat edit load failed', ['error' => $e->getMessage(), 'id' => $id]);
        }

        if (!$boat) {
            http_response_code(404);
            echo '<h1>Bateau introuvable</h1>';
            return;
        }

        $this->view('admin/boats/edit', [
            'pageTitle' => 'Modifier un bateau',
            'boat' => $boat,
        ]);
    }

    public function update(string $id): void
    {
        $input = $this->request->only(['name', 'slug', 'capacity', 'short_description', 'description', 'status', 'sort_order']);

        $validation = Validator::validate($input, [
            'name' => 'required|max:120',
            'slug' => 'required|max:150',
            'capacity' => 'required|integer',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger les champs du bateau.');
            $this->redirect('/admin/boats/' . (int) $id . '/edit');
        }

        try {
            (new BoatRepository())->updateById((int) $id, [
                'name' => $input['name'],
                'slug' => $input['slug'],
                'capacity' => (int) $input['capacity'],
                'short_description' => $input['short_description'],
                'description' => $input['description'],
                'status' => $input['status'],
                'sort_order' => (int) ($input['sort_order'] ?? 0),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            Session::flash('success', 'Bateau mis à jour.');
        } catch (\Throwable $e) {
            logger('error', 'Admin boat update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Mise à jour impossible.');
        }

        $this->redirect('/admin/boats');
    }

    public function delete(string $id): void
    {
        try {
            (new BoatRepository())->deleteById((int) $id);
            Session::flash('success', 'Bateau supprimé.');
        } catch (\Throwable $e) {
            logger('error', 'Admin boat delete failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Suppression impossible.');
        }

        $this->redirect('/admin/boats');
    }
}
