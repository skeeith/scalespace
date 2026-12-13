<?php

namespace App\Models;

use App\Traits\FilterRelationships;
use App\Traits\Filtering;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CostCenter extends Model
{
    /** @use HasFactory<\Database\Factories\CostCenterFactory> */
    use Filtering;
    use FilterRelationships;
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /**
     * Cost center table.
     *
     * @var string
     */
    protected $table = 'cost_centers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'created_by_id', 'updated_by_id', 'business_id',
        'cost_centerable_id', 'cost_centerable_type',
    ];

    /**
     * Eager load relationships.
     *
     * @var array
     */
    protected $with = ['costCenter'];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * The cost center belongs to a account
     *
     * @return object
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * The cost center belongs to a business.
     *
     * @return object
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * The cost center is created by a user.
     *
     * @return object
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * The cost center belongs to either a contact, branch, department, or warehouse.
     *
     * @return object
     */
    public function costCenterable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'cost_centerable_type', 'cost_centerable_id');
    }

    /**
     * Cost center has many journal entries.
     *
     * @return array object
     */
    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }
}
