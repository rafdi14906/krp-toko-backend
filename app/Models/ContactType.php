<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ContactType extends Model
{
    protected $fillable = ['code','name'];

    /**
     *
     * @return BelongsToMany<Contact, ContactType, Pivot>
     */
    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'contact_contact_types')
                    ->withPivot(['assigned_by','assigned_at'])
                    ->withTimestamps();
    }

    /**
     *
     * @return HasManyThrough<PurchaseOrder, Contact, ContactType>
     */
    public function purchaseOrders(): HasManyThrough
    {
        return $this->hasManyThrough(
            PurchaseOrder::class,
            Contact::class,
            'id', // Foreign key on contacts table
            'supplier_id', // Foreign key on purchase_orders table
            'id', // Local key on contact_types table
            'id' // Local key on contacts table
        );
    }
}
