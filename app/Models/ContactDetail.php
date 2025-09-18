<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactDetail extends Model
{
    protected $fillable = [
        'contact_id',
        'country_code',
        'province_code',
        'regency_code',
        'district_code',
        'village_code',
        'address',
        'identity_type',
        'identity_number',
        'npwp',
    ];
    /**
     *
     * @return BelongsTo<Contact, ContactDetail>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
