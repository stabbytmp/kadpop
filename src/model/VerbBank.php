<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class VerbBank extends DataObject
{
    private static $table_name = 'kadpop_verbbank';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Verbs' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'CognitiveProcess' => BloomCognitiveProcess::class
    ];

    private static $many_many = [
        'BloomTaxonomyLinks' => BloomTaxonomyLink::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class
    ];
}
