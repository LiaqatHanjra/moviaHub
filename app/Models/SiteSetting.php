<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $table = "site_settings";
    protected $fillable = ['name', 'value', 'slug', 'position'];

    protected $casts = ['value' => 'array'];

    public const RENTAL_PRICE_SLUG = 'rental-price';
    public const WHATSAPP_NUMBER_SLUG = 'whatsapp-number';
    public const DEFAULT_WHATSAPP_NUMBER = '923056914146';

    public static function whatsappNumber(): string
    {
        $setting = self::where('slug', self::WHATSAPP_NUMBER_SLUG)->first();

        return $setting ? $setting->value['number'] : self::DEFAULT_WHATSAPP_NUMBER;
    }

    public static function rentalPrice(): float
    {
        $attributes = request()->attributes;

        if (!$attributes->has(self::RENTAL_PRICE_SLUG)) {
            $setting = self::where('slug', self::RENTAL_PRICE_SLUG)->first();
            $price = $setting ? $setting->value['amount'] : config('services.stripe.movie_rental_price', 50);
            $attributes->set(self::RENTAL_PRICE_SLUG, (float) $price);
        }

        return $attributes->get(self::RENTAL_PRICE_SLUG);
    }

    public static function getValueBySlug($slug)
    {
        $setting = self::where('slug', $slug)->first();

        return $setting ? $setting->value : null;
    }
}
