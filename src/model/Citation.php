<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class Citation extends DataObject
{
    private static $table_name = 'kadpop_citation';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Author' => 'Varchar(255)',
        'Year' => 'Varchar(20)',
        'Publisher' => 'Varchar(255)',
        'SourceType' => 'Varchar(100)',
        'URL' => 'Varchar(500)',
        'AccessedDate' => 'Date',
        'APACitation' => 'Text',
        'Notes' => 'HTMLText'
    ];

    private static $belongs_many_many = [
        'UnitPlans' => UnitPlan::class,
        'LessonPlans' => LessonPlan::class,
        'Methods' => Method::class,
        'Assessments' => Assessment::class,
        'AnnotatedExemplars' => AnnotatedExemplar::class
    ];

    private static $summary_fields = [
        'Title' => 'Title',
        'Author' => 'Author',
        'Year' => 'Year',
        'SourceType' => 'Source type'
    ];
}
