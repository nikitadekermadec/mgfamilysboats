<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Repositories\SumupLinkRepository;

class SumupLinkController extends Controller
{
    public function index(): void
    {
        $this->renderIndex();
    }

    public function edit(string $id): void
    {
        $this->renderIndex((int) $id);
    }

    public function store(): void
    {
        $input = $this->input();
        $error = $this->validate($input);

        if ($error !== null) {
            Session::putOldInput($input);
            Session::flash('error', $error);
            $this->redirect('/admin/sumup-links');
        }

        try {
            (new SumupLinkRepository())->create($input);
            Session::clearOldInput();
            Session::flash('success', 'Le lien de paiement a été enregistré.');
        } catch (\Throwable $e) {
            logger('error', 'Admin payment link create failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', 'Impossible d’enregistrer le lien de paiement.');
        }

        $this->redirect('/admin/sumup-links');
    }

    public function update(string $id): void
    {
        $input = $this->input();
        $error = $this->validate($input);
        $linkId = (int) $id;

        if ($error !== null) {
            Session::putOldInput($input);
            Session::flash('error', $error);
            $this->redirect('/admin/sumup-links/' . $linkId . '/edit');
        }

        try {
            (new SumupLinkRepository())->update($linkId, $input);
            Session::clearOldInput();
            Session::flash('success', 'Le lien de paiement a été mis à jour.');
        } catch (\Throwable $e) {
            logger('error', 'Admin payment link update failed', ['error' => $e->getMessage(), 'id' => $linkId]);
            Session::putOldInput($input);
            Session::flash('error', 'Impossible de mettre à jour le lien de paiement.');
            $this->redirect('/admin/sumup-links/' . $linkId . '/edit');
        }

        $this->redirect('/admin/sumup-links');
    }

    public function delete(string $id): void
    {
        try {
            (new SumupLinkRepository())->deactivate((int) $id);
            Session::flash('success', 'Le lien de paiement a été désactivé.');
        } catch (\Throwable $e) {
            logger('error', 'Admin payment link deactivate failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Impossible de désactiver le lien de paiement.');
        }

        $this->redirect('/admin/sumup-links');
    }

    private function renderIndex(?int $editId = null): void
    {
        $repository = new SumupLinkRepository();
        $links = [];
        $editLink = null;

        try {
            $links = $repository->all();
            if ($editId !== null) {
                $editLink = $repository->find($editId);
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin payment links load failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Impossible de charger les liens de paiement.');
        }

        $this->view('admin/sumup_links/index', [
            'pageTitle' => 'Liens de paiement',
            'links' => $links,
            'editLink' => $editLink,
        ]);
    }

    private function input(): array
    {
        return [
            'label' => trim((string) $this->request->post('label', '')),
            'amount' => trim((string) $this->request->post('amount', '')),
            'url' => trim((string) $this->request->post('url', '')),
            'is_active' => isset($_POST['is_active']) ? '1' : '0',
        ];
    }

    private function validate(array $input): ?string
    {
        if ((string) $input['label'] === '') {
            return 'Le libellé est obligatoire.';
        }

        if (!is_numeric($input['amount']) || (float) $input['amount'] <= 0) {
            return 'Le montant doit être supérieur à 0.';
        }

        if ((string) $input['url'] === '' || filter_var($input['url'], FILTER_VALIDATE_URL) === false) {
            return 'L’URL du lien de paiement est obligatoire et doit être valide.';
        }

        return null;
    }
}
