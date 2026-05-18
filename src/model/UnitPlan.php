<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class UnitPlan extends DataObject
{
    private static $table_name = 'kadpop_unitplan';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Overview' => 'HTMLText',
        'Duration' => 'Varchar(100)',
        'SubjectArea' => 'Varchar(150)',
        'SortOrder' => 'Int',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'YearLevel' => YearLevel::class
    ];

    private static $has_many = [
        'LessonPlans' => LessonPlan::class
    ];

    private static $many_many = [
        'DesignProcessPhases' => DesignProcessPhase::class,
        'CurriculumCodes' => CurriculumCode::class,
        'CourseCodes' => CourseCode::class,
        'Assessments' => Assessment::class,
        'AssessmentCriteria' => AssessmentCriterion::class,
        'Methods' => Method::class,
        'Resources' => ResourceItem::class,
        'Citations' => Citation::class
    ];

    private static $summary_fields = [
        'Title' => 'Title',
        'YearLevel.Title' => 'Year level',
        'SubjectArea' => 'Subject area',
        'Duration' => 'Duration'
    ];

    private static $default_sort = 'SortOrder ASC, Title ASC';
}
