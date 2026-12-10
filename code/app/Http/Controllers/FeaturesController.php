<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeaturesController extends Controller
{
    private $feature_en = [
        'shift-schedule',
        'calendar-with-reminders',
        'phone-switchboard-for-automatic-reservations',
        'orders-and-cash-register',
        'loyalty-card',
        'customers-management-and-marketing',
        'bookings',
        'gift-card',
        'ai-assistant',
        'kitchen-display-system',
        'supplier-orders-and-shopping-list',
        'customer-orders',
        'customer-surveys',
        'statistics',
        'takeaway-orders',
        'tables-and-rooms-management',
        'staff-time-tracking',
    ];

    private $feature_de = [
        'dienstplan',
        'kalender-mit-erinnerungen',
        'telefonanlage-mit-automatische-reservierungen',
        'bestellungen-und-kassensystem',
        'treuekarte',
        'kunden-und-marketing',
        'reservierungen',
        'geschenkgutschein',
        'ki-assistent',
        'kitchen-display-system',
        'lieferantenbestellungen-und-einkaufsliste',
        'kundenbestellungen',
        'kundenumfragen',
        'statistiken',
        'takeaway-bestellungen',
        'tisch-und-raumverwaltung',
        'mitarbeiter-zeiterfassung',
    ];

    public function moduleLoader(string $locale, string $module, Request $request)
    {

        return view('pages.' . $locale . '.' . $module);

    }

    public function featuresHome(string $locale, string $featureshome, Request $request)
    {
        return view('pages.' . $locale . '.' . $featureshome);
    }

    public function featurePage(string $locale, string $featureshome, ?string $feature, Request $request)
    {

        if ($feature && $locale === 'en' && !in_array($feature, $this->feature_en)) {
            abort(404);
        }

        if ($feature && $locale === 'de' && !in_array($feature, $this->feature_de)) {
            abort(404);
        }

        if ($feature) {
            return view('pages.' . $locale . '.modules.' . $feature);
        } else {
            return view('pages.' . $locale . '.' . $featureshome);
        }

    }
}
