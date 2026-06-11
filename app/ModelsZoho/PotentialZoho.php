<?php

namespace App\ModelsZoho;

use App\Models\Potential;
use ZohoCrmSDK\ModelsZoho\PotentialZohoModel;

class PotentialZoho extends PotentialZohoModel
{
    protected $modelDB = Potential::class;

    protected $systemSubformsNames = [
        'Stage_History'
    ];
}
