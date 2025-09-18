<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;

    /**
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'code';
    }

    /**
     *
     * @return BelongsTo<Country, Province>
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code', 'code');
    }

    /**
     *
     * @return HasMany<Province, Province>
     */
    public function regencies(): HasMany
    {
        return $this->hasMany(Regency::class, 'province_code', 'code');
    }
}
