<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class Assessment extends DataObject
{
    private static $table_name = 'kadpop_assessment';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Description' => 'HTMLText',
        'AssessmentType' => 'Varchar(150)'
    ];

    private static $has_many = [
        'AssessmentCriteria' => AssessmentCriterion::class
    ];

    private static $many_many = [
        'UnitPlans' => UnitPlan::class,
        'Citations' => Citation::class
    ];
}
