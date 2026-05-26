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
            'company_phone',
            'company_whatsapp',
            'departure_port',
            'business_hours',
        ]);
        $settings['company_email'] = 'contact@mgfamilysboats.fr';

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
