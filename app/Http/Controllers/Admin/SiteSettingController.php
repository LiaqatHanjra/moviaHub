<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;

class SiteSettingController extends Controller
{

    public function settings()
    {
        return view("settings.settings", [
            'rentalPrice' => SiteSetting::rentalPrice(),
            'seriesRentalPrice' => SiteSetting::rentalPrice('tvshow'),
            'whatsappNumber' => SiteSetting::whatsappNumber(),
        ]);
    }

    public function updateRentalPrice(Request $request)
    {
        return $this->saveRentalPrice($request, 'rental_price', SiteSetting::RENTAL_PRICE_SLUG, 'Movie');
    }

    public function updateSeriesRentalPrice(Request $request)
    {
        return $this->saveRentalPrice($request, 'series_rental_price', SiteSetting::SERIES_RENTAL_PRICE_SLUG, 'Series');
    }

    private function saveRentalPrice(Request $request, string $field, string $slug, string $label)
    {
        $validated = $request->validate([
            $field => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:10000'],
        ]);

        SiteSetting::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $label . ' Rental Price',
                'position' => 0,
                'value' => ['amount' => number_format((float) $validated[$field], 2, '.', '')],
            ]
        );
        $request->attributes->remove(SiteSetting::RENTAL_PRICE_SLUG);
        $request->attributes->remove(SiteSetting::SERIES_RENTAL_PRICE_SLUG);

        return redirect()->route('admin.settings')->with('success', $label . ' rental price updated successfully.');
    }

    public function updateWhatsappNumber(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'regex:/^[1-9][0-9]{6,14}$/'],
        ], [
            'whatsapp_number.regex' => 'Enter 7 to 15 digits, including the country code, without a plus sign or leading zero.',
        ]);

        SiteSetting::updateOrCreate(
            ['slug' => SiteSetting::WHATSAPP_NUMBER_SLUG],
            [
                'name' => 'WhatsApp Number',
                'position' => 0,
                'value' => ['number' => $validated['whatsapp_number']],
            ]
        );

        return redirect()->route('admin.settings')->with('success', 'WhatsApp number updated successfully.');
    }

    public function addSettingValues(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|not_in:' . SiteSetting::RENTAL_PRICE_SLUG . ',' . SiteSetting::SERIES_RENTAL_PRICE_SLUG . ',' . SiteSetting::WHATSAPP_NUMBER_SLUG,
            'position' => 'nullable|integer',
            'value' => 'nullable|array',
            'value.*' => 'integer',
        ]);

        $slug = $request->input('slug');
        $value = array_values(array_map('intval', $request->input('value', [])));
        $position = $request->input('position');

        if ($position === null || $position === '') {
            $position = $this->defaultPosition($slug);
        }

        $setting = SiteSetting::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $request->input('name'),
                'slug' => $slug,
                'position' => (int) $position,
                'value' => $value,
            ]
        );

        return response()->json([
            'message' => 'Saved successfully.',
            'setting' => $setting,
        ], 200);
    }

    private function defaultPosition(string $slug): int
    {
        return match ($slug) {
            'top-10' => 1,
            'latest-movies' => 2,
            'popular-movies' => 3,
            'popular-tv-shows' => 4,
            default => 0,
        };
    }

    public function getSettingBySlug($slug)
    {
        $setting = SiteSetting::where('slug', $slug)->first();

        if (!$setting) {
            return response()->json(null, 404);
        }

        return response()->json($setting, 200);
    }


}
