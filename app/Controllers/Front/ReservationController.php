<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Exceptions\BusinessRuleException;
use App\Services\AvailabilityService;
use App\Services\BoatService;
use App\Services\ReservationService;
use DateTimeImmutable;

class ReservationController extends Controller
{
    public function create(): void
    {
        $boats = [];
        $selectedBoatId = (int) $this->request->query('boat_id', old('boat_id', 0));

        try {
            $boats = (new BoatService())->getActiveBoats();
        } catch (\Throwable $e) {
            logger('error', 'Reservation create load failed', ['error' => $e->getMessage()]);
        }

        $selectedBoat = null;

        if ($selectedBoatId === 0 && count($boats) === 1) {
            $selectedBoatId = (int) $boats[0]['id'];
        }

        foreach ($boats as $boat) {
            if ((int) $boat['id'] === $selectedBoatId) {
                $selectedBoat = $boat;
                break;
            }
        }

        $this->view('front/reservations/create', [
            'boats' => $boats,
            'selectedBoatId' => $selectedBoatId,
            'selectedBoat' => $selectedBoat,
            'reservationCalendarConfig' => [
                'today' => date('Y-m-d'),
                'locale' => 'fr-FR',
                'monthStart' => date('Y-m-01'),
                'endpoint' => '/reservation/availabilities',
            ],
            'pageTitle' => 'Réserver un bateau',
        ]);
    }

    public function availabilities(): void
    {
        $input = [
            'boat_id' => $this->request->query('boat_id'),
            'month' => $this->request->query('month'),
        ];

        $validation = Validator::validate($input, [
            'boat_id' => 'required|integer',
            'month' => 'required',
        ]);

        if (!$validation['valid']) {
            Response::json([
                'message' => 'Paramètres invalides.',
                'errors' => $validation['errors'],
            ], 422);
        }

        $month = (string) $input['month'];
        $monthDate = DateTimeImmutable::createFromFormat('!Y-m', $month);
        $monthErrors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($monthErrors) ? (int) ($monthErrors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($monthErrors) ? (int) ($monthErrors['error_count'] ?? 0) : 0;

        if (
            !$monthDate instanceof DateTimeImmutable
            || $monthDate->format('Y-m') !== $month
            || $warningCount > 0
            || $errorCount > 0
        ) {
            Response::json([
                'message' => 'Le paramètre month doit être au format YYYY-MM.',
                'errors' => [
                    'month' => ['Format de mois invalide.'],
                ],
            ], 422);
        }

        try {
            $dateFrom = $monthDate->format('Y-m-01');
            $dateTo = $monthDate->modify('last day of this month')->format('Y-m-d');

            $payload = (new AvailabilityService())->buildCalendarPayload(
                (int) $input['boat_id'],
                $dateFrom,
                $dateTo
            );

            Response::json([
                'today' => $payload['today'],
                'month' => $month,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'days' => $payload['days'],
            ]);
        } catch (\Throwable $e) {
            logger('error', 'Reservation availabilities load failed', [
                'error' => $e->getMessage(),
                'boat_id' => $input['boat_id'],
                'month' => $month,
            ]);

            Response::json([
                'message' => 'Impossible de charger les journées disponibles.',
            ], 500);
        }
    }

    public function store(): void
    {
        $input = $this->request->only([
            'boat_id',
            'availability_id',
            'slot_date',
            'start_time',
            'end_time',
            'participants_count',
            'first_name',
            'last_name',
            'email',
            'phone',
            'country',
            'special_requests',
        ]);

        $validation = Validator::validate($input, [
            'availability_id' => 'required|integer',
            'participants_count' => 'required|integer',
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|max:190',
            'phone' => 'required|max:30',
        ]);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', 'Merci de corriger les erreurs du formulaire.');
            Session::flash('form_errors', $validation['errors']);
            $this->redirect('/reservation');
        }

        try {
            $reservationService = new ReservationService();
            $reservationService->createReservationRequest([
                'availability_id' => (int) $input['availability_id'],
                'participants_count' => (int) $input['participants_count'],
                'special_requests' => $input['special_requests'],
                'client' => [
                    'first_name' => (string) $input['first_name'],
                    'last_name' => (string) $input['last_name'],
                    'email' => (string) $input['email'],
                    'phone' => (string) $input['phone'],
                    'country' => (string) ($input['country'] ?? ''),
                    'language' => 'fr',
                ],
            ]);

            Session::clearOldInput();
            $this->redirect('/reservation/success');
        } catch (BusinessRuleException $e) {
            Session::putOldInput($input);
            $message = $e->getMessage();

            if ($message === "Ce créneau n'est plus disponible.") {
                $message = "Cette journée n'est plus disponible.";
            }

            if ($message === "Cette date n'est plus réservable.") {
                $message = "Cette journée n'est plus réservable.";
            }

            Session::flash('error', $message);
            $this->redirect('/reservation');
        } catch (\Throwable $e) {
            logger('error', 'Reservation store failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', "Une difficulté technique est survenue. Avant de réessayer, vérifiez si votre demande n'a pas déjà été envoyée.");
            $this->redirect('/reservation');
        }
    }

    public function success(): void
    {
        $this->view('front/reservations/success', [
            'pageTitle' => 'Demande envoyée',
        ]);
    }
}
