<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class CurriculumCode extends DataObject
{
    private static $table_name = 'kadpop_curriculumcode';

    private static $db = [
        'Code' => 'Varchar(100)',
        'Title' => 'Varchar(255)',
        'Strand' => 'Varchar(255)',
        'Substrand' => 'Varchar(255)',
        'YearBand' => 'Varchar(100)',
        'Descriptor' => 'HTMLText'
    ];

    private static $has_one = [
        'CurriculumFramework' => CurriculumFramework::class
    ];

    private static $belongs_many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class,
        'AnnotatedExemplars' => AnnotatedExemplar::class
    ];

    private static $summary_fields = [
        'Code' => 'Code',
        'Title' => 'Title',
        'YearBand' => 'Year band',
        'CurriculumFramework.Title' => 'Framework'
    ];
}
