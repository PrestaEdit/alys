<?php

namespace App\Livewire;

use App\Models\Setting;
use App\Services\NotificationScheduler;
use Ikromjon\LocalNotifications\Facades\LocalNotifications;
use Livewire\Component;
use App\Support\Platform;

class Settings extends Component
{
    /**
     * Constructeurs dont la surcouche bloque les alarmes d'une app fermée,
     * même avec l'exemption d'optimisation de batterie standard d'Android.
     */
    private const AGGRESSIVE_VENDORS = [
        'xiaomi', 'redmi', 'poco', 'oppo', 'oneplus', 'realme', 'huawei', 'honor', 'vivo',
    ];

    /** Aide « rappels en retard » propre au constructeur. */
    public bool $showVendorHelp = false;

    public function setLocale(string $locale): void
    {
        if (! in_array($locale, ['fr', 'en'], true)) {
            return;
        }

        Setting::set('locale', $locale);

        // Recharger pour que le middleware SetLocale ré-applique la langue.
        $this->redirect(route('settings'), navigate: false);
    }

    public function toggleHaptics(): void
    {
        $enabled = Setting::get('haptics_enabled', '1') === '1';
        $next    = $enabled ? '0' : '1';
        Setting::set('haptics_enabled', $next);

        // Met à jour window.alysHapticsEnabled côté client sans reload.
        $this->dispatch('haptics-changed', enabled: $next === '1');
    }

    public function enableNotifications(NotificationScheduler $scheduler): void
    {
        $check  = LocalNotifications::checkPermission();
        $status = $check['status'] ?? 'unknown';

        if ($status === 'granted') {
            $scheduler->rescheduleAll();
            $this->requestBatteryUnrestricted();
            $this->dispatch('toast', message: __('settings.toast_already_granted'));
            return;
        }

        $result  = LocalNotifications::requestPermission();
        $granted = ($result['granted'] ?? false) || (($result['status'] ?? '') === 'granted');

        if ($granted) {
            $scheduler->rescheduleAll();
            $this->requestBatteryUnrestricted();
            $this->dispatch('toast', message: __('settings.toast_granted'));
        } else {
            $this->dispatch('toast', message: __('settings.toast_denied', ['status' => $status]));
        }
    }

    private function requestBatteryUnrestricted(): void
    {
        // Exemption batterie : Android uniquement
        if (! function_exists('nativephp_call') || ! Platform::isAndroid()) {
            return;
        }

        $result = nativephp_call('Battery.CheckStatus', '{}');
        $this->offerVendorHelp((string) ($result['manufacturer'] ?? ''));

        if (($result['unrestricted'] ?? false) === true) {
            return; // déjà exempt
        }

        nativephp_call('Battery.RequestUnrestricted', '{}');
    }

    /**
     * Sur Xiaomi, Oppo… l'exemption standard ne suffit pas : sans « démarrage
     * automatique » et sans « pas de restriction », les rappels n'arrivent qu'à
     * l'ouverture de l'app. On affiche la marche à suivre.
     */
    private function offerVendorHelp(string $manufacturer): void
    {
        // Une seule fois : l'état des réglages constructeur n'est pas lisible,
        // on ne harcèle donc pas l'utilisateur qui a déjà fait la manip.
        if (Setting::get('vendor_help_done', '0') === '1') {
            return;
        }
        if (in_array(strtolower(trim($manufacturer)), self::AGGRESSIVE_VENDORS, true)) {
            $this->showVendorHelp = true;
        }
    }

    public function openVendorSettings(string $target): void
    {
        if (! in_array($target, ['autostart', 'battery'], true)) {
            return;
        }
        if (! function_exists('nativephp_call') || ! Platform::isAndroid()) {
            return;
        }

        nativephp_call('Battery.OpenVendorSettings', json_encode(['target' => $target]));
    }

    public function closeVendorHelp(): void
    {
        Setting::set('vendor_help_done', '1');
        $this->showVendorHelp = false;
    }

    public function diagNotifications(): void
    {
        $hasCall = function_exists('nativephp_call') ? 'oui' : 'non';
        $hasCan  = function_exists('nativephp_can')  ? 'oui' : 'non';

        $canSchedule = function_exists('nativephp_can')
            ? (nativephp_can('LocalNotifications.Schedule') ? 'oui' : 'non')
            : 'n/a';

        $raw = function_exists('nativephp_call')
            ? nativephp_call('LocalNotifications.CheckPermission', '{}')
            : '(non disponible)';

        $this->dispatch('toast', message:
            "nativephp_call={$hasCall} | nativephp_can={$hasCan} | can.Schedule={$canSchedule} | raw=" . ($raw ?: 'vide')
        );
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.settings')
            ->layout('layouts.app', ['title' => __('nav.settings')]);
    }
}
