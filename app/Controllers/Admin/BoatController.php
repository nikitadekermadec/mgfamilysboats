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
        $input = $this->request->only([
            'name',
            'slug',
            'capacity',
            'short_description',
            'description',
            'engine_power',
            'price_half_day',
            'price_full_day',
            'status',
            'is_featured',
            'sort_order',
        ]);
        $input['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';

        $validation = $this->validateBoatInput($input);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', 'Merci de corriger les champs du bateau.');
            $this->redirect('/admin/boats/create');
        }

        try {
            (new BoatRepository())->insert([
                'name' => trim((string) $input['name']),
                'slug' => trim((string) $input['slug']),
                'capacity' => (int) $input['capacity'],
                'short_description' => $this->nullableString($input['short_description'] ?? null),
                'description' => $this->nullableString($input['description'] ?? null),
                'engine_power' => $this->nullableString($input['engine_power'] ?? null),
                'price_half_day' => $this->nullableDecimal($input['price_half_day'] ?? null),
                'price_full_day' => $this->nullableDecimal($input['price_full_day'] ?? null),
                'status' => (string) $input['status'],
                'sort_order' => (int) ($input['sort_order'] ?? 0),
                'is_featured' => (string) $input['is_featured'] === '1' ? 1 : 0,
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
        $input = $this->request->only([
            'name',
            'slug',
            'capacity',
            'short_description',
            'description',
            'engine_power',
            'price_half_day',
            'price_full_day',
            'status',
            'is_featured',
            'sort_order',
        ]);
        $input['is_featured'] = isset($_POST['is_featured']) ? '1' : '0';

        $validation = $this->validateBoatInput($input);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', 'Merci de corriger les champs du bateau.');
            $this->redirect('/admin/boats/' . (int) $id . '/edit');
        }

        try {
            (new BoatRepository())->updateById((int) $id, [
                'name' => trim((string) $input['name']),
                'slug' => trim((string) $input['slug']),
                'capacity' => (int) $input['capacity'],
                'short_description' => $this->nullableString($input['short_description'] ?? null),
                'description' => $this->nullableString($input['description'] ?? null),
                'engine_power' => $this->nullableString($input['engine_power'] ?? null),
                'price_half_day' => $this->nullableDecimal($input['price_half_day'] ?? null),
                'price_full_day' => $this->nullableDecimal($input['price_full_day'] ?? null),
                'status' => (string) $input['status'],
                'sort_order' => (int) ($input['sort_order'] ?? 0),
                'is_featured' => (string) $input['is_featured'] === '1' ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            Session::clearOldInput();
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
            $boatRepository = new BoatRepository();
            $boat = $boatRepository->findById((int) $id);

            if (!$boat) {
                Session::flash('error', 'Bateau introuvable.');
                $this->redirect('/admin/boats');
            }

            $nextStatus = ((string) $boat['status']) === 'inactive' ? 'active' : 'inactive';
            $boatRepository->updateById((int) $id, [
                'status' => $nextStatus,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($nextStatus === 'inactive') {
                Session::flash('success', 'Le bateau a été désactivé. Il n’est plus proposé à la réservation.');
            } else {
                Session::flash('success', 'Le bateau a été réactivé. Il peut à nouveau être proposé à la réservation.');
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin boat status toggle failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Changement de statut impossible.');
        }

        $this->redirect('/admin/boats');
    }

    private function validateBoatInput(array $input): array
    {
        $validation = Validator::validate($input, [
            'name' => 'required|max:120',
            'slug' => 'required|max:150',
            'capacity' => 'required|integer',
            'engine_power' => 'max:50',
            'status' => 'required|in:active,inactive,maintenance',
            'sort_order' => 'integer',
        ]);

        $errors = $validation['errors'];
        $slug = trim((string) ($input['slug'] ?? ''));

        if ($slug !== '' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            $errors['slug'][] = 'Utilisez un slug en minuscules, sans accents, avec des tirets.';
        }

        if (isset($input['capacity']) && filter_var($input['capacity'], FILTER_VALIDATE_INT) !== false && (int) $input['capacity'] < 1) {
            $errors['capacity'][] = 'La capacité doit être au moins de 1 personne.';
        }

        foreach (['price_half_day', 'price_full_day'] as $field) {
            $value = $input[$field] ?? null;
            if ($value === null || $value === '') {
                continue;
            }

            if (!is_numeric($value) || (float) $value < 0) {
                $errors[$field][] = 'Le tarif doit être un nombre positif ou égal à 0.';
            }
        }

        if (isset($input['sort_order']) && $input['sort_order'] !== '' && filter_var($input['sort_order'], FILTER_VALIDATE_INT) !== false && (int) $input['sort_order'] < 0) {
            $errors['sort_order'][] = 'L’ordre doit être un entier positif ou égal à 0.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    private function nullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized !== '' ? $normalized : null;
    }

    private function nullableDecimal(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return number_format((float) $value, 2, '.', '');
    }
}
