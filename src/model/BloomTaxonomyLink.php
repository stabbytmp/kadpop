<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class BloomTaxonomyLink extends DataObject
{
    private static $table_name = 'kadpop_bloomtaxonomylink';

    private static $db = [
        'Title' => 'Varchar(255)',
        'Rationale' => 'HTMLText'
    ];

    private static $has_one = [
        'CognitiveProcess' => BloomCognitiveProcess::class,
        'KnowledgeDimension' => BloomKnowledgeDimension::class
    ];

    private static $belongs_many_many = [
        'Methods' => Method::class,
        'AssessmentCriteria' => AssessmentCriterion::class,
        'VerbBanks' => VerbBank::class
    ];
}
