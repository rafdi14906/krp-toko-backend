<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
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
     * @return BelongsTo<District, Village>
     */
    public function district()
    {
        return $this->belongsTo(District::class, 'district_code', 'code');
    }
}
