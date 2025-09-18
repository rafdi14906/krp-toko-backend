<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([BaseObserver::class])]
class Contact extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'saluation',
        'name',
        'company',
        'phone',
        'secondary_phone',
        'fax',
        'email',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_active' => "boolean",
    ];

    const TYPE_SUPPLIER = 'supplier';
    const TYPE_CUSTOMER = 'customer';
    const TYPE_EMPLOYEE = 'employee';
    public function supplier()
    {
        return $this->hasOne(Supplier::class)
            ->where('type', self::TYPE_SUPPLIER);
    }

    /**
     *
     * @return HasOne<ContactDetail, Contact>
     */
    public function detail(): HasOne
    {
        return $this->hasOne(ContactDetail::class);
    }

    /**
     *
     * @return BelongsToMany<ContactType, Contact, Pivot>
     */
    public function types(): BelongsToMany
    {
        return $this->belongsToMany(ContactType::class, 'contact_contact_types')
                    ->withPivot(['assigned_by','assigned_at'])
                    ->withTimestamps();
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeCustomers(Builder $query): Builder
    {
        return $query->whereHas('types', function ($query) {
            $query->where('code', 'customer');
        });
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeEmployees(Builder $query): Builder
    {
        return $query->whereHas('types', function ($query) {
            $query->where('code', 'employee');
        });
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeOthers(Builder $query): Builder
    {
        return $query->whereHas('types', function ($query) {
            $query->where('code', 'other');
        });
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeVendors(Builder $query): Builder
    {
        return $query->whereHas('types', function ($query) {
            $query->where('code', 'vendor');
        });
    }

    // scope: satu tipe (code)
    /**
     *
     * @param mixed $query
     * @param string $typeCode
     * @return mixed
     */
    public function scopeWithType($query, string $typeCode)
    {
        return $query->whereHas('types', fn($q) => $q->where('code', $typeCode));
    }

    // scope: any of types (OR semantics)
    /**
     *
     * @param mixed $query
     * @param array $typeCodes
     * @return mixed
     */
    public function scopeWithAnyTypes($query, array $typeCodes)
    {
        return $query->whereHas('types', fn($q) => $q->whereIn('code', $typeCodes));
    }

    // scope: must have all types (AND semantics)
    /**
     *
     * @param mixed $query
     * @param array $typeCodes
     * @return mixed
     */
    public function scopeWithAllTypes($query, array $typeCodes)
    {
        foreach ($typeCodes as $code) {
            $query->whereHas('types', fn($q) => $q->where('code', $code));
        }
        return $query;
    }

    /**
     *
     * @return HasMany<PurchaseOrder, Contact>
     */
    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'supplier_id', 'id');
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeWithOutstandingPO(Builder $query): Builder
    {
        return $query->whereHas('purchaseOrders', function ($query) {
            $query->whereIn('status', ['partially_received', 'received'])
                  ->where('outstanding', '>', 0);
        });
    }
}
