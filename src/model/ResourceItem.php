<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\Assets\File;
use SilverStripe\ORM\DataObject;

class ResourceItem extends DataObject
{
    private static $table_name = 'kadpop_resourceitem';

    private static $db = [
        'Title' => 'Varchar(255)',
        'ResourceType' => 'Varchar(150)',
        'ExternalLink' => 'Varchar(500)',
        'Description' => 'HTMLText',
        'TeacherOnly' => 'Boolean',
        'Printable' => 'Boolean'
    ];

    private static $has_one = [
        'File' => File::class
    ];

    private static $belongs_many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class
    ];
}
