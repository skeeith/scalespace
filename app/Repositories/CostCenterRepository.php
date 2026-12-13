<?php

namespace App\Repositories;

use App\Models\CostCenter;

class CostCenterRepository extends Repository
{
    /**
     * Cost center model.
     *
     * App\Models\CostCenter
     */
    protected $costCenter;

    /**
     * Create new instance of cost center repository.
     *
     * @param CostCenter  $costCenter  Cost center model
     */
    public function __construct(CostCenter $costCenter)
    {
        parent::__construct($costCenter);

        $this->costCenter = $costCenter;
    }
}
