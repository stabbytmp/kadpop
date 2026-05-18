<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class MethodExemplar extends DataObject
{
    private static $table_name = 'kadpop_methodexemplar';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Scenario' => 'HTMLText',
        'ExampleContent' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'Method' => Method::class,
        'YearLevel' => YearLevel::class,
        'DesignProcessPhase' => DesignProcessPhase::class
    ];
}
