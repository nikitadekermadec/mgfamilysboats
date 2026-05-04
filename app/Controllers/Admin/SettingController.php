<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Services\SettingService;

class SettingController extends Controller
{
    public function index(): void
    {
        $settings = [];

        try {
            $settings = (new SettingService())->all();
        } catch (\Throwable $e) {
            logger('error', 'Admin settings load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/settings/index', [
            'pageTitle' => 'Paramètres',
            'settings' => $settings,
        ]);
    }

    public function update(): void
    {
        $settings = $this->request->only([
            'company_name',
            'company_email',
            'company_phone',
            'company_whatsapp',
            'departure_port',
            'business_hours',
            'reservation_rules',
            'payment_bank_iban',
            'payment_bank_bic',
            'payment_bank_account_holder',
            'payment_bank_instructions',
            'payment_sumup_300_amount',
            'payment_sumup_300_label',
            'payment_sumup_300_url',
            'payment_sumup_300_active',
            'payment_sumup_420_amount',
            'payment_sumup_420_label',
            'payment_sumup_420_url',
            'payment_sumup_420_active',
        ]);
        $settings['payment_sumup_300_active'] = isset($_POST['payment_sumup_300_active']) ? '1' : '0';
        $settings['payment_sumup_420_active'] = isset($_POST['payment_sumup_420_active']) ? '1' : '0';

        try {
            (new SettingService())->updateMany($settings);
            Session::flash('success', 'Paramètres enregistrés.');
        } catch (\Throwable $e) {
            logger('error', 'Admin settings update failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Enregistrement impossible.');
        }

        $this->redirect('/admin/settings');
    }
}
