<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $fillable = ['code', 'name', 'type', 'is_purchase_payment_account', 'parent_id'];
    protected $casts = [
        'is_purchase_payment_account' => 'boolean',
    ];

    /**
     *
     * @return BelongsTo<ChartOfAccount, ChartOfAccount>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    /**
     *
     * @return HasMany<ChartOfAccount, ChartOfAccount>
     */
    public function children(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    /**
     *
     * @return HasMany<ChartOfAccount, ChartOfAccount>
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }
}
