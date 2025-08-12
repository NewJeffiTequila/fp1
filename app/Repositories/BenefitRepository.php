<?php

namespace App\Repositories;

use App\Models\Benefit;


class BenefitRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
    ];
    
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model()
    {
        return Benefit::class;
    }
}
