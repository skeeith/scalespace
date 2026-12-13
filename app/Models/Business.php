<?php

namespace App\Models;

use App\Traits\FilterRelationships;
use App\Traits\Filtering;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    /** @use HasFactory<\Database\Factories\BusinessFactory> */
    use Filtering;
    use FilterRelationships;
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /**
     * Businesses table.
     *
     * @var string
     */
    protected $table = 'businesses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'description', 'email', 'mobile_number', 'telephone_number',
        'city', 'province', 'address', 'zip_code',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * The business has many accounts.
     *
     * @return array object
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    /**
     * The business has many audit trails.
     *
     * @return array object
     */
    public function auditTrail(): HasMany
    {
        return $this->hasMany(AuditTrail::class);
    }

    /**
     * The business has many branches.
     *
     * @return array object
     */
    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    /**
     * The business has many contacts.
     *
     * @return array object
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * The business has many conversions.
     *
     * @return array object
     */
    public function conversions(): HasMany
    {
        return $this->hasMany(Conversion::class);
    }

    /**
     * The business has many invoices.
     *
     * @return array object
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * The business has many items.
     *
     * @return array object
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * The business has many item classifications.
     *
     * @return array object
     */
    public function itemClassifications(): HasMany
    {
        return $this->hasMany(ItemClassification::class);
    }

    /**
     * The business has many item types.
     *
     * @return array object
     */
    public function itemTypes(): HasMany
    {
        return $this->hasMany(ItemType::class);
    }

    /**
     * The business has many purchase item prices.
     *
     * @return array object
     */
    public function purchaseItemPrices(): HasMany
    {
        return $this->hasMany(PurchaseItemPrice::class);
    }

    /**
     * The business has many purchase orders.
     *
     * @return array object
     */
    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    /**
     * The business has many receive orders.
     *
     * @return array object
     */
    public function receiveOrders(): HasMany
    {
        return $this->hasMany(ReceiveOrder::class);
    }

    /**
     * The business has many sales item prices.
     *
     * @return array object
     */
    public function saleItemPrices(): HasMany
    {
        return $this->hasMany(SalesItemPrice::class);
    }

    /**
     * The business has many stocks.
     *
     * @return array object
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * The business has many unit of measurements.
     *
     * @return array object
     */
    public function unitOfMeasurements(): HasMany
    {
        return $this->hasMany(UnitOfMeasurement::class);
    }

    /**
     * The business has many warehouses.
     *
     * @return array object
     */
    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class);
    }
}
