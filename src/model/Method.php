<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class Method extends DataObject
{
    private static $table_name = 'kadpop_method';

    private static $db = [
        'Title' => 'Varchar(255)',
        'ShortDescription' => 'Text',
        'TeacherExplanation' => 'HTMLText',
        'StudentExplanation' => 'HTMLText',
        'WhenToUse' => 'HTMLText',
        'Procedure' => 'HTMLText',
        'Materials' => 'HTMLText',
        'DifferentiationNotes' => 'HTMLText',
        'TeacherNotes' => 'HTMLText'
    ];

    private static $has_one = [
        'MethodCategory' => MethodCategory::class
    ];

    private static $has_many = [
        'MethodExemplars' => MethodExemplar::class,
        'AnnotatedExemplars' => AnnotatedExemplar::class
    ];

    private static $many_many = [
        'LessonPlans' => LessonPlan::class,
        'UnitPlans' => UnitPlan::class,
        'DesignProcessPhases' => DesignProcessPhase::class,
        'CurriculumCodes' => CurriculumCode::class,
        'CourseCodes' => CourseCode::class,
        'AssessmentCriteria' => AssessmentCriterion::class,
        'BloomTaxonomyLinks' => BloomTaxonomyLink::class,
        'VerbBanks' => VerbBank::class,
        'WordBanks' => WordBank::class,
        'Resources' => ResourceItem::class,
        'Citations' => Citation::class
    ];

    private static $summary_fields = [
        'Title' => 'Title',
        'MethodCategory.Title' => 'Category',
        'ShortDescription' => 'Short description'
    ];
}
