<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class CourseCode extends DataObject
{
    private static $table_name = 'kadpop_coursecode';

    private static $db = [
        'Code' => 'Varchar(100)',
        'Title' => 'Varchar(255)',
        'AreaOfStudy' => 'Varchar(255)',
        'Outcome' => 'Varchar(255)',
        'Descriptor' => 'HTMLText'
    ];

    private static $has_one = [
        'CurriculumFramework' => CurriculumFramework::class
    ];

    private static $belongs_many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class
    ];
}
