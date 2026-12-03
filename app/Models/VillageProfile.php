<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'village',
    'district',
    'regency',
    'province',
    'address',
    'postal_code',
    'maps',
    'phone',
    'email',
    'website',
    'youtube',
    'tiktok',
    'instagram',
    'facebook',
    'logo_path',
    'photo_path',
    'description',
    'history',
    'vision',
    'mission',
])]
class VillageProfile extends Model
{
    /** @use HasFactory<\Database\Factories\VillageProfileFactory> */
    use HasFactory;

    public static function defaultProfile(): static
    {
        return new static([
            'code' => null,
            'village' => 'Desa',
            'district' => '-',
            'regency' => '-',
            'province' => '-',
            'address' => '-',
            'postal_code' => '',
            'maps' => '',
            'phone' => null,
            'email' => null,
            'website' => null,
            'youtube' => null,
            'tiktok' => null,
            'instagram' => null,
            'facebook' => null,
            'logo_path' => null,
            'photo_path' => null,
            'description' => '',
            'history' => '',
            'vision' => '',
            'mission' => '',
        ]);
    }
}
