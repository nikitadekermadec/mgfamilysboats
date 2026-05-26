<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Exceptions\BusinessRuleException;
use App\Repositories\ReservationRepository;
use App\Services\AvailabilityService;
use App\Services\BoatService;
use App\Services\ReservationService;
use DateTimeImmutable;

class ReservationController extends Controller
{
    private const DEFAULT_PUBLIC_PAYMENT_METHOD = 'payment_link';

    public function create(): void
    {
        $boats = [];
        $sailingHours = $this->publicSailingHours();
        $selectedBoatId = (int) $this->request->query('boat_id', old('boat_id', 0));
        $selectedDate = (string) old('slot_date', '');
        $queryDate = (string) $this->request->query('date', '');

        if ($selectedDate === '' && $this->isIsoDate($queryDate)) {
            $selectedDate = $queryDate;
        }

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
            'selectedDate' => $selectedDate,
            'selectedBoat' => $selectedBoat,
            'reservationCalendarConfig' => [
                'today' => date('Y-m-d'),
                'locale' => (string) (locale_info()['intl'] ?? 'fr-FR'),
                'monthStart' => $selectedDate !== '' ? substr($selectedDate, 0, 7) . '-01' : date('Y-m-01'),
                'endpoint' => '/reservation/availabilities',
                'datesEndpoint' => '/reservation/availability-dates',
                'boatsEndpoint' => '/reservation/available-boats',
                'displayHours' => $sailingHours['label'],
                'displayStartTime' => $sailingHours['start_time'],
                'displayEndTime' => $sailingHours['end_time'],
            ],
            'sailingHours' => $sailingHours,
            'pageTitle' => t('meta.reservation.title'),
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
                'message' => t('js.load_impossible'),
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
                'message' => t('js.load_impossible'),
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
                'message' => t('js.display_days_error'),
            ], 500);
        }
    }

    public function availabilityDates(): void
    {
        $input = [
            'month' => $this->request->query('month'),
        ];

        $validation = Validator::validate($input, [
            'month' => 'required',
        ]);

        if (!$validation['valid']) {
            Response::json([
                'message' => t('js.load_impossible'),
                'errors' => $validation['errors'],
            ], 422);
        }

        $month = (string) $input['month'];
        $monthDate = $this->parseMonth($month);

        if (!$monthDate) {
            Response::json([
                'message' => t('js.load_impossible'),
                'errors' => [
                    'month' => ['Format de mois invalide.'],
                ],
            ], 422);
        }

        try {
            $dateFrom = $monthDate->format('Y-m-01');
            $dateTo = $monthDate->modify('last day of this month')->format('Y-m-d');
            $payload = (new AvailabilityService())->buildGlobalCalendarPayload($dateFrom, $dateTo);

            Response::json([
                'today' => $payload['today'],
                'month' => $month,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'days' => $payload['days'],
            ]);
        } catch (\Throwable $e) {
            logger('error', 'Reservation global availability dates load failed', [
                'error' => $e->getMessage(),
                'month' => $month,
            ]);

            Response::json([
                'message' => t('js.display_days_error'),
            ], 500);
        }
    }

    public function availableBoats(): void
    {
        $input = [
            'date' => $this->request->query('date'),
        ];

        $validation = Validator::validate($input, [
            'date' => 'required|date',
        ]);

        if (!$validation['valid']) {
            Response::json([
                'message' => t('js.load_impossible'),
                'errors' => $validation['errors'],
            ], 422);
        }

        $date = (string) $input['date'];

        try {
            $boats = (new AvailabilityService())->getAvailableBoatsForDate($date);
            $sailingHours = $this->publicSailingHours();

            Response::json([
                'date' => $date,
                'boats' => array_map(static function (array $boat) use ($sailingHours): array {
                    $media = boat_media([
                        'name' => $boat['name'] ?? '',
                        'cover_image' => $boat['cover_image'] ?? null,
                        'cover_alt' => $boat['cover_alt'] ?? null,
                    ]);

                    return [
                        'id' => (int) $boat['boat_id'],
                        'availability_id' => (int) $boat['availability_id'],
                        'name' => (string) $boat['name'],
                        'slug' => (string) $boat['slug'],
                        'capacity' => (int) $boat['capacity'],
                        'short_description' => localized_boat_field([
                            'slug' => (string) ($boat['slug'] ?? ''),
                            'short_description' => (string) ($boat['short_description'] ?? ''),
                        ], 'short_description'),
                        'engine_power' => (string) ($boat['engine_power'] ?? ''),
                        'price_full_day' => $boat['price_full_day'] !== null ? (string) $boat['price_full_day'] : '',
                        'start_time' => substr((string) $boat['start_time'], 0, 5),
                        'end_time' => substr((string) $boat['end_time'], 0, 5),
                        'display_start_time' => $sailingHours['start_time'],
                        'display_end_time' => $sailingHours['end_time'],
                        'display_hours' => $sailingHours['label'],
                        'image' => $media,
                    ];
                }, $boats),
            ]);
        } catch (\Throwable $e) {
            logger('error', 'Reservation available boats load failed', [
                'error' => $e->getMessage(),
                'date' => $date,
            ]);

            Response::json([
                'message' => t('js.display_boats_error'),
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
            'privacy_consent',
        ]);

        $validation = Validator::validate($input, [
            'boat_id' => 'required|integer',
            'slot_date' => 'required|date',
            'participants_count' => 'required|integer',
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'email' => 'required|email|max:190',
            'phone' => 'required|max:30',
            'privacy_consent' => 'required|in:1',
        ]);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', t('reservation.flash.invalid'));
            Session::flash('form_errors', $validation['errors']);
            $this->redirect(localized_path('/reservation'));
        }

        try {
            $availability = (new AvailabilityService())->findAvailableSelection(
                (int) $input['boat_id'],
                (string) $input['slot_date']
            );

            if (!$availability) {
                throw new BusinessRuleException("Cette journée n'est plus disponible.");
            }

            $reservationService = new ReservationService();
            $reservationId = $reservationService->createReservationRequest([
                'availability_id' => (int) $availability['id'],
                'participants_count' => (int) $input['participants_count'],
                'requested_payment_method' => self::DEFAULT_PUBLIC_PAYMENT_METHOD,
                'special_requests' => $input['special_requests'],
                'client' => [
                    'first_name' => (string) $input['first_name'],
                    'last_name' => (string) $input['last_name'],
                    'email' => (string) $input['email'],
                    'phone' => (string) $input['phone'],
                    'country' => (string) ($input['country'] ?? ''),
                    'language' => current_locale(),
                ],
            ]);

            $reservation = (new ReservationRepository())->findByIdWithRelations($reservationId);
            if ($reservation) {
                if (empty($reservation['requested_payment_method'])) {
                    $reservation['requested_payment_method'] = self::DEFAULT_PUBLIC_PAYMENT_METHOD;
                }

                if (empty($reservation['payment_status'])) {
                    $reservation['payment_status'] = 'pending';
                }

                Session::flash('reservation_success_payment', $reservationService->paymentSummaryForReservation($reservation));
            }

            Session::flash('reservation_success_client', [
                'first_name' => trim((string) $input['first_name']),
                'last_name' => trim((string) $input['last_name']),
            ]);
            Session::clearOldInput();
            $this->redirect(localized_path('/reservation/success'));
        } catch (BusinessRuleException $e) {
            Session::putOldInput($input);
            $message = $e->getMessage();

            if ($message === "Ce créneau n'est plus disponible.") {
                $message = t('reservation.flash.unavailable');
            }

            if ($message === "Cette date n'est plus réservable.") {
                $message = t('reservation.flash.not_bookable');
            }

            Session::flash('error', $message);
            $this->redirect(localized_path('/reservation'));
        } catch (\Throwable $e) {
            logger('error', 'Reservation store failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', t('reservation.flash.tech_error'));
            $this->redirect(localized_path('/reservation'));
        }
    }

    public function success(): void
    {
        $this->view('front/reservations/success', [
            'pageTitle' => t('meta.reservation_success.title'),
        ]);
    }

    private function parseMonth(string $month): ?DateTimeImmutable
    {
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
            return null;
        }

        return $monthDate;
    }

    private function isIsoDate(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $dateErrors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($dateErrors) ? (int) ($dateErrors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($dateErrors) ? (int) ($dateErrors['error_count'] ?? 0) : 0;

        return $parsedDate instanceof DateTimeImmutable
            && $parsedDate->format('Y-m-d') === $date
            && $warningCount === 0
            && $errorCount === 0;
    }

    private function publicSailingHours(): array
    {
        $label = trim((string) site_setting('business_hours', config('front.offer.full_day_hours', '09h30 - 16h00')));
        if ($label === '') {
            $label = (string) config('front.offer.full_day_hours', '09h30 - 16h00');
        }

        $normalized = str_replace(['–', '—'], '-', $label);
        preg_match_all('/(\d{1,2})\s*[h:]\s*(\d{2})/', $normalized, $matches, PREG_SET_ORDER);

        $startTime = '09:30';
        $endTime = '16:00';

        if (isset($matches[0])) {
            $startTime = str_pad((string) $matches[0][1], 2, '0', STR_PAD_LEFT) . ':' . $matches[0][2];
        }

        if (isset($matches[1])) {
            $endTime = str_pad((string) $matches[1][1], 2, '0', STR_PAD_LEFT) . ':' . $matches[1][2];
        }

        return [
            'label' => $label,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }
}
