<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class LessonPlan extends DataObject
{
    private static $table_name = 'kadpop_lessonplan';

    private static $db = [
        'Title' => 'Varchar(255)',
        'SequenceOrder' => 'Int',
        'Duration' => 'Varchar(100)',
        'LearningIntentions' => 'HTMLText',
        'SuccessCriteria' => 'HTMLText',
        'ActivatePriorKnowledge' => 'HTMLText',
        'ExplicitInstruction' => 'HTMLText',
        'StudentActivity' => 'HTMLText',
        'CheckForUnderstanding' => 'HTMLText',
        'ReviewAndReflection' => 'HTMLText',
        'HomeworkExtension' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'UnitPlan' => UnitPlan::class
    ];

    private static $many_many = [
        'Methods' => Method::class,
        'DesignProcessPhases' => DesignProcessPhase::class,
        'Resources' => ResourceItem::class,
        'CurriculumCodes' => CurriculumCode::class,
        'CourseCodes' => CourseCode::class,
        'AssessmentCriteria' => AssessmentCriterion::class,
        'VerbBanks' => VerbBank::class,
        'WordBanks' => WordBank::class,
        'AnnotatedExemplars' => AnnotatedExemplar::class,
        'Citations' => Citation::class
    ];

    private static $default_sort = 'SequenceOrder ASC, Title ASC';

    private static $summary_fields = [
        'Title' => 'Title',
        'UnitPlan.Title' => 'Unit plan',
        'SequenceOrder' => 'Order',
        'Duration' => 'Duration'
    ];
}
