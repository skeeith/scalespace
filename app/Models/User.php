<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\FilterEntrust;
use App\Traits\FilterRelationships;
use App\Traits\Filtering;
use App\Traits\HasEntrust;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Filtering;
    use FilterEntrust;
    use FilterRelationships;
    use HasEntrust;
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasUuid;
    use Notifiable;
    use SoftDeletes;

    /**
     * Users table.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'business_id',
        'userable_from_type', 'userable_from_id',
        'name', 'email',
        'password', 'security_pin',
        'mobile_number', 'telephone_number',
        'address', 'city', 'province', 'zip_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'security_pin',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'security_pin' => 'hashed',
        ];
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * The user belongs to a business.
     *
     * @return object
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * The user is a cost center.
     *
     * @return array object
     */
    public function costCenterable(): MorphOne
    {
        return $this->morphOne(CostCenter::class, 'cost_centerable');
    }

    /**
     * The user is created by a user.
     *
     * @return object
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    /**
     * The user belongs to many roles.
     *
     * @return array object | App\Models\Role
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * The user belongs to either a warehouse or a branch.
     *
     * @return object
     */
    public function userableFrom(): MorphTo
    {
        return $this->morphTo()->withDefault([
            'name' => 'All Location',
        ]);
    }

    /**
     * The user is updated by a user.
     *
     * @return object
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
}
