<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class AssessmentCriterion extends DataObject
{
    private static $table_name = 'kadpop_assessmentcriterion';

    private static $db = [
        'Title' => 'Varchar(255)',
        'CriterionNumber' => 'Varchar(100)',
        'Description' => 'HTMLText',
        'StudentFriendlyDescription' => 'HTMLText'
    ];

    private static $has_one = [
        'Assessment' => Assessment::class
    ];

    private static $many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class,
        'AnnotatedExemplars' => AnnotatedExemplar::class,
        'BloomTaxonomyLinks' => BloomTaxonomyLink::class
    ];
}
