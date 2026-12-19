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
    public const SERIES_RENTAL_PRICE_SLUG = 'series-rental-price';
    public const WHATSAPP_NUMBER_SLUG = 'whatsapp-number';
    public const DEFAULT_WHATSAPP_NUMBER = '923056914146';

    public static function whatsappNumber(): string
    {
        $setting = self::where('slug', self::WHATSAPP_NUMBER_SLUG)->first();

        return $setting ? $setting->value['number'] : self::DEFAULT_WHATSAPP_NUMBER;
    }

    public static function rentalPrice(string $type = 'movie'): float
    {
        if (!in_array($type, ['movie', 'tvshow'], true)) {
            throw new \InvalidArgumentException("Unsupported rental type: {$type}");
        }

        $slug = $type === 'tvshow' ? self::SERIES_RENTAL_PRICE_SLUG : self::RENTAL_PRICE_SLUG;
        $attributes = request()->attributes;

        if (!$attributes->has($slug)) {
            $setting = self::where('slug', $slug)->first();
            $price = $setting
                ? $setting->value['amount']
                : ($type === 'tvshow' ? self::rentalPrice() : config('services.stripe.movie_rental_price', 50));
            $attributes->set($slug, (float) $price);
        }

        return $attributes->get($slug);
    }

    public static function getValueBySlug($slug)
    {
        $setting = self::where('slug', $slug)->first();

        return $setting ? $setting->value : null;
    }
}
