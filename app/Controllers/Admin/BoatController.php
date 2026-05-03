<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\BoatImageRepository;
use App\Repositories\BoatRepository;

class BoatController extends Controller
{
    private const MAX_IMAGE_SIZE = 2097152;
    private const IMAGE_UPLOAD_DIR = 'uploads/boats';
    private const IMAGE_MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function index(): void
    {
        $boats = [];

        try {
            $boats = (new BoatRepository())->findAllForAdmin();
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
        $image = $this->request->file('cover_image');

        $validation = $this->validateBoatInput($input);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', $this->validationMessage($validation['errors']));
            $this->redirect('/admin/boats/create');
        }

        $imageError = $this->validateBoatImage($image);
        if ($imageError !== null) {
            Session::putOldInput($input);
            Session::flash('error', $imageError);
            $this->redirect('/admin/boats/create');
        }

        $db = Database::connection();
        $db->beginTransaction();

        try {
            $boatRepository = new BoatRepository();
            $boatImageRepository = new BoatImageRepository();
            $boatId = $boatRepository->insert([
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

            if ($this->hasUploadedBoatImage($image)) {
                $filePath = $this->storeBoatImageFile($image);
                $boatImageRepository->setCoverImage($boatId, $filePath, trim((string) $input['name']));
            }

            $db->commit();
            Session::clearOldInput();
            Session::flash('success', 'Le bateau a été enregistré.');
            $this->redirect('/admin/boats');
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            logger('error', 'Admin boat create failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', str_contains($e->getMessage(), 'image') ? 'Impossible d’enregistrer l’image du bateau.' : 'Impossible d’enregistrer le bateau.');
            $this->redirect('/admin/boats/create');
        }
    }

    public function edit(string $id): void
    {
        $boat = null;

        try {
            $boat = (new BoatRepository())->findById((int) $id);
            if ($boat) {
                $boat['cover_image'] = (new BoatImageRepository())->findCoverByBoatId((int) $id);
            }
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
        $image = $this->request->file('cover_image');

        $validation = $this->validateBoatInput($input, (int) $id);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', $this->validationMessage($validation['errors']));
            $this->redirect('/admin/boats/' . (int) $id . '/edit');
        }

        $imageError = $this->validateBoatImage($image);
        if ($imageError !== null) {
            Session::putOldInput($input);
            Session::flash('error', $imageError);
            $this->redirect('/admin/boats/' . (int) $id . '/edit');
        }

        $db = Database::connection();
        $db->beginTransaction();

        try {
            $boatRepository = new BoatRepository();
            $boatImageRepository = new BoatImageRepository();
            $boatRepository->updateById((int) $id, [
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

            $imageUpdated = false;
            if ($this->hasUploadedBoatImage($image)) {
                $filePath = $this->storeBoatImageFile($image);
                $boatImageRepository->setCoverImage((int) $id, $filePath, trim((string) $input['name']));
                $imageUpdated = true;
            }

            $db->commit();
            Session::clearOldInput();
            Session::flash('success', $imageUpdated ? 'L’image du bateau a été mise à jour.' : 'Le bateau a été enregistré.');
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            logger('error', 'Admin boat update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::putOldInput($input);
            Session::flash('error', str_contains($e->getMessage(), 'image') ? 'Impossible d’enregistrer l’image du bateau.' : 'Impossible d’enregistrer le bateau.');
            $this->redirect('/admin/boats/' . (int) $id . '/edit');
        }

        $this->redirect('/admin/boats');
    }

    public function toggleStatus(string $id): void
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
                Session::flash('success', 'Le bateau a été réactivé.');
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin boat status toggle failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Changement de statut impossible.');
        }

        $this->redirect('/admin/boats');
    }

    public function delete(string $id): void
    {
        $this->toggleStatus($id);
    }

    private function validateBoatInput(array $input, ?int $excludeBoatId = null): array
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

        if ($slug !== '' && empty($errors['slug']) && (new BoatRepository())->slugExists($slug, $excludeBoatId)) {
            $errors['slug'][] = 'Ce slug est déjà utilisé par un autre bateau.';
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

    private function validationMessage(array $errors): string
    {
        foreach ($errors as $fieldErrors) {
            if (!empty($fieldErrors[0])) {
                return (string) $fieldErrors[0];
            }
        }

        return 'Merci de corriger les champs du bateau.';
    }

    private function validateBoatImage(?array $image): ?string
    {
        if (!$this->hasUploadedBoatImage($image)) {
            return null;
        }

        if (in_array(($image['error'] ?? UPLOAD_ERR_OK), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || (int) ($image['size'] ?? 0) > self::MAX_IMAGE_SIZE) {
            return 'L’image ne doit pas dépasser 2 Mo.';
        }

        if (($image['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || empty($image['tmp_name']) || !is_uploaded_file((string) $image['tmp_name'])) {
            return 'Impossible d’enregistrer l’image du bateau.';
        }

        $extension = strtolower((string) pathinfo((string) ($image['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return 'L’image doit être au format JPG, PNG ou WEBP.';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file((string) $image['tmp_name']);
        if (!is_string($mimeType) || !array_key_exists($mimeType, self::IMAGE_MIME_EXTENSIONS)) {
            return 'L’image doit être au format JPG, PNG ou WEBP.';
        }

        return null;
    }

    private function hasUploadedBoatImage(?array $image): bool
    {
        return is_array($image) && ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    private function storeBoatImageFile(array $image): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file((string) $image['tmp_name']);
        $extension = is_string($mimeType) ? (self::IMAGE_MIME_EXTENSIONS[$mimeType] ?? null) : null;

        if ($extension === null) {
            throw new \RuntimeException('Invalid boat image MIME type.');
        }

        $directory = public_path(self::IMAGE_UPLOAD_DIR);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Unable to create boat image directory.');
        }

        $filename = 'boat-' . date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
        $targetPath = $directory . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file((string) $image['tmp_name'], $targetPath)) {
            throw new \RuntimeException('Unable to move boat image upload.');
        }

        @chmod($targetPath, 0644);

        return self::IMAGE_UPLOAD_DIR . '/' . $filename;
    }
}
