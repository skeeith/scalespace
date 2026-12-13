<?php

namespace App\Repositories;

use App\Models\Business;

class BusinessRepository extends Repository
{
    /**
     * Business model.
     *
     * App\Models\Business
     */
    protected $business;

    /**
     * Create new instance of business repository.
     *
     * @param Business  $business  Business model
     */
    public function __construct(Business $business)
    {
        parent::__construct($business);

        $this->business = $business;
    }
}
