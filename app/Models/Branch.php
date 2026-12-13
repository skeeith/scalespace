<?php

namespace App\Models;

use App\Traits\FilterRelationships;
use App\Traits\Filtering;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    /** @use HasFactory<\Database\Factories\BranchFactory> */
    use Filtering;
    use FilterRelationships;
    use HasFactory;
    use SoftDeletes;

    /**
     * Branches table.
     *
     * @var string
     */
    protected $table = 'branches';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'created_by_id', 'updated_by_id', 'business_id',
        'name', 'telephone_number',
        'address',
        'city', 'province', 'zip_code',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * The branch has many bills.
     *
     * @return array object
     */
    public function bills(): MorphMany
    {
        return $this->morphMany(Bill::class, 'billable');
    }

    /**
     * The branch belongs to a business.
     *
     * @return object
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * The branch is created by a user.
     *
     * @return object
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * The branch is a cost center.
     *
     * @return array object
     */
    public function costCenterable(): MorphOne
    {
        return $this->morphOne(CostCenter::class, 'cost_centerable');
    }

    /**
     * The branch has many invoices.
     *
     * @return array object
     */
    public function invoices(): MorphMany
    {
        return $this->morphMany(Invoice::class, 'invoiceable');
    }

    /**
     * The branch has many journals.
     *
     * @return object
     */
    public function journal(): MorphMany
    {
        return $this->morphMany(Journal::class, 'journable_from');
    }

    /**
     * The branch has many purchase orders.
     *
     * @return array object
     */
    public function purchaseOrderableFrom(): MorphMany
    {
        return $this->morphMany(PurchaseOrder::class, 'purchase_orderable_from');
    }

    /**
     * The branch has many stocks.
     *
     * @return object
     */
    public function stocks(): MorphMany
    {
        return $this->morphMany(Stock::class, 'stockable');
    }

    /**
     * The branch has many stock receive from.
     *
     * @return array object
     */
    public function stockReceiveFrom(): MorphMany
    {
        return $this->morphMany(StockReceive::class, 'stock_receivable_from');
    }

    /**
     * The branch has many stock receive to.
     *
     * @return array object
     */
    public function stockReceiveTo(): MorphMany
    {
        return $this->morphMany(StockReceive::class, 'stock_receivable_to');
    }

    /**
     * The branch has many stock request from.
     *
     * @return array object
     */
    public function stockRequestFrom(): MorphMany
    {
        return $this->morphMany(StockRequest::class, 'stock_requestable_from');
    }

    /**
     * The branch has many stock request to.
     *
     * @return array object
     */
    public function stockRequestTo(): MorphMany
    {
        return $this->morphMany(StockRequest::class, 'stock_requestable_to');
    }

    /**
     * The branch has many stock transfer from.
     *
     * @return array object
     */
    public function stockTransferableFrom(): MorphMany
    {
        return $this->morphMany(StockTransferable::class, 'stock_transferable_from');
    }

    /**
     * The branch has many stock transfer to.
     *
     * @return array object
     */
    public function stockTransferableTo(): MorphMany
    {
        return $this->morphMany(StockTransferable::class, 'stock_transferable_to');
    }

    /**
     * The branch is updated by a user.
     *
     * @return object
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
}
