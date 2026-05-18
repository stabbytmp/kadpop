<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class WordBank extends DataObject
{
    private static $table_name = 'kadpop_wordbank';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Terms' => 'HTMLText',
        'StudentFriendlyDefinitions' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $many_many = [
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class
    ];
}
