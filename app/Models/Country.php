<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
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
     * @return HasMany<Province, Country>
     */
    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class, 'country_code', 'code');
    }
}
