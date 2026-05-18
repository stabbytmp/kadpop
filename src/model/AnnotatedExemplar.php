<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class AnnotatedExemplar extends DataObject
{
    private static $table_name = 'kadpop_annotatedexemplar';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Context' => 'HTMLText',
        'AnnotationNotes' => 'HTMLText',
        'StudentFacingNotes' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'Method' => Method::class
    ];

    private static $many_many = [
        'LessonPlans' => LessonPlan::class,
        'AssessmentCriteria' => AssessmentCriterion::class,
        'CurriculumCodes' => CurriculumCode::class,
        'Citations' => Citation::class
    ];
}
