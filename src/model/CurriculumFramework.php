<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class CurriculumFramework extends DataObject
{
    private static $table_name = 'kadpop_curriculumframework';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Version' => 'Varchar(100)',
        'Description' => 'HTMLText'
    ];

    private static $has_many = [
        'CurriculumCodes' => CurriculumCode::class,
        'CourseCodes' => CourseCode::class
    ];
}
