<?php

namespace App\Models;

use Database\Factories\WasteAddressFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $postcode
 * @property int $house_number
 * @property string|null $addition
 */
#[Fillable(['postcode', 'house_number', 'addition'])]
class WasteAddress extends Model
{
    /** @use HasFactory<WasteAddressFactory> */
    use HasFactory;

    public static function ofHousehold(): ?self
    {
        return self::query()->first();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'house_number' => 'integer',
        ];
    }
}
