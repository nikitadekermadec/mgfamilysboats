<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Exceptions\BusinessRuleException;
use App\Repositories\AvailabilityRepository;
use App\Repositories\BoatRepository;
use App\Services\AvailabilityService;

class AvailabilityController extends Controller
{
    public function index(): void
    {
        $availabilities = [];
        $boats = [];

        try {
            $availabilityRepo = new AvailabilityRepository();
            $boatRepo = new BoatRepository();

            $availabilities = $availabilityRepo->findAll('date ASC, start_time ASC');
            $boats = $boatRepo->findAll('name ASC');
        } catch (\Throwable $e) {
            logger('error', 'Admin availabilities load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/availabilities/index', [
            'pageTitle' => 'Disponibilités',
            'availabilities' => $availabilities,
            'boats' => $boats,
        ]);
    }

    public function store(): void
    {
        $input = $this->request->only(['boat_id', 'date', 'status', 'block_reason']);

        $validation = Validator::validate($input, [
            'boat_id' => 'required|integer',
            'date' => 'required|date',
            'status' => 'required|in:available,blocked,unavailable',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger les champs de la disponibilité.');
            $this->redirect('/admin/availabilities');
        }

        try {
            (new AvailabilityService())->createDayAvailability($input, (int) Session::get('admin.id'));

            Session::flash('success', 'Disponibilité journée créée.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability create failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Création impossible.');
        }

        $this->redirect('/admin/availabilities');
    }

    public function update(string $id): void
    {
        $input = $this->request->only(['status', 'block_reason']);
        $validation = Validator::validate($input, [
            'status' => 'required|in:available,blocked,unavailable',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger le statut de la disponibilité.');
            $this->redirect('/admin/availabilities');
        }

        try {
            (new AvailabilityService())->updateManualAvailability((int) $id, $input);

            Session::flash('success', 'Disponibilité mise à jour.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Mise à jour impossible.');
        }

        $this->redirect('/admin/availabilities');
    }

    public function delete(string $id): void
    {
        try {
            (new AvailabilityService())->deleteAvailability((int) $id);
            Session::flash('success', 'Disponibilité supprimée.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability delete failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Suppression impossible.');
        }

        $this->redirect('/admin/availabilities');
    }
}
