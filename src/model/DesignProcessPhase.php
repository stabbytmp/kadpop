<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class DesignProcessPhase extends DataObject
{
    private static $table_name = 'kadpop_designprocessphase';

    private static $db = [
        'Title' => 'Varchar(100)',
        'Description' => 'HTMLText',
        'SortOrder' => 'Int'
    ];

    private static $belongs_many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title' => 'Title',
        'SortOrder' => 'Sort order'
    ];
}
