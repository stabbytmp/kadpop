<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class YearLevel extends DataObject
{
    private static $table_name = 'kadpop_yearlevel';

    private static $db = [
        'Title' => 'Varchar(100)',
        'SortOrder' => 'Int'
    ];

    private static $has_many = [
        'UnitPlans' => UnitPlan::class,
        'MethodExemplars' => MethodExemplar::class
    ];

    private static $default_sort = 'SortOrder ASC';

    private static $summary_fields = [
        'Title' => 'Title',
        'SortOrder' => 'Sort order'
    ];

    public function getTitle()
    {
        return $this->Title;
    }
}
