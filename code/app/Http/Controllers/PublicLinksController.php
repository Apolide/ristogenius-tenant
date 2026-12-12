<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\DigitalMenu;
use App\Models\FidelityProgram;
use App\Models\MarketingCampaign;
use App\Models\MarketingForm;
use App\Services\CustomerLanguageService;
use App\Services\Personnel\PersonnelPermissionsService;
use App\Services\PublicOrders\OrderingSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicLinksController extends Controller
{
    public function __invoke(Request $request, CustomerLanguageService $languages, OrderingSettings $orders, PersonnelPermissionsService $permissions): View
    {
        $languages = $languages->enabled();
        $codes = array_keys($languages);
        $sections = [];
        $add = function (string $section, string $title, array $enabled, string $route, array $params = []) use (&$sections, $codes) {
            $links = [];
            foreach (array_intersect($codes, $enabled) as $code) {
                $links[$code] = route($route, ['language' => $code] + $params);
            }
            if ($links) {
                $sections[$section][] = compact('title', 'links');
            }

            return $links;
        };

        $ordering = $orders->get()['enabled'];
        foreach (DigitalMenu::where('is_published', true)->where('is_visible', true)->orderBy('position')->get() as $menu) {
            $add('menu.management.all_menus', $menu->translatedName(), $menu->enabled_languages, 'menu.public', ['menu' => $menu->slug]);
            if ($ordering) {
                $add('menu.management.ordering_menu', $menu->translatedName(), $menu->enabled_languages, 'public-orders.menu', ['menu' => $menu->slug]);
            }
        }

        $forms = $coupons = [];
        foreach (MarketingForm::where('is_active', true)->orderBy('slug')->get() as $form) {
            $forms[$form->id] = $add('marketing_forms.title', $form->title(app()->getLocale()) ?: $form->title(), $form->enabled_languages,
                'marketing.forms.public', ['form' => $form->slug]);
        }
        foreach (Coupon::where('is_active', true)->orderBy('name')->get() as $coupon) {
            if ($coupon->claimable()) {
                $coupons[$coupon->id] = $add('marketing.coupons', $coupon->title(), $coupon->enabled_languages, 'coupons.public', ['coupon' => $coupon->slug]);
            }
        }

        if ($permissions->can($request->user(), PersonnelPermissionsService::MARKETING)) {
            foreach (MarketingCampaign::where('archived', false)->orderBy('name')->get() as $campaign) {
                // Reuse shareable destinations without tracking a recipient.
                $links = match ($campaign->type) {
                    'booking' => $forms[$campaign->marketing_form_id] ?? [],
                    'coupon', 'coupon_booking' => $coupons[$campaign->coupon_id] ?? [],
                    default => [],
                };
                $links = array_intersect_key($links, array_flip($campaign->enabled_languages));
                if (in_array($campaign->type, ['link', 'information'], true)
                    && array_intersect($codes, $campaign->enabled_languages)
                    && validator(['url' => $campaign->target_url], ['url' => 'required|url:http,https'])->passes()) {
                    $links = ['' => $campaign->target_url];
                }
                if ($links) {
                    $sections['marketing.campaigns'][] = ['title' => $campaign->name, 'links' => $links];
                }
            }
        }

        if (FidelityProgram::whereKey(1)->where('active', true)->exists()) {
            $add('fidelity.title', __('fidelity.subscribe'), $codes, 'fidelity.subscribe');
        }
        $add('gift_cards.title', __('gift_cards.public_title'), $codes, 'gift-cards.public');
        $add('marketing_forms.privacy_policy', '', array_filter($codes, fn ($code) => view()->exists("legal.privacy-policy-$code")), 'privacy-policy');

        return view('public-links', compact('sections', 'languages'));
    }
}
