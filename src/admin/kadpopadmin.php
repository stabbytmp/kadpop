<?php

namespace stabbytmp\kadpop\admin;

use SilverStripe\Admin\ModelAdmin;
use stabbytmp\kadpop\model\UnitPlan;
use stabbytmp\kadpop\model\LessonPlan;
use stabbytmp\kadpop\model\Method;
use stabbytmp\kadpop\model\MethodCategory;
use stabbytmp\kadpop\model\MethodExemplar;
use stabbytmp\kadpop\model\AnnotatedExemplar;
use stabbytmp\kadpop\model\CurriculumFramework;
use stabbytmp\kadpop\model\CurriculumCode;
use stabbytmp\kadpop\model\CourseCode;
use stabbytmp\kadpop\model\Assessment;
use stabbytmp\kadpop\model\AssessmentCriterion;
use stabbytmp\kadpop\model\BloomCognitiveProcess;
use stabbytmp\kadpop\model\BloomKnowledgeDimension;
use stabbytmp\kadpop\model\BloomTaxonomyLink;
use stabbytmp\kadpop\model\VerbBank;
use stabbytmp\kadpop\model\WordBank;
use stabbytmp\kadpop\model\ResourceItem;
use stabbytmp\kadpop\model\Citation;
use stabbytmp\kadpop\model\YearLevel;
use stabbytmp\kadpop\model\DesignProcessPhase;

class kadpopadmin extends ModelAdmin
{
    private static $menu_title = 'kadpop';

    private static $url_segment = 'kadpop';

    private static $managed_models = [
        UnitPlan::class,
        LessonPlan::class,
        Method::class,
        MethodCategory::class,
        MethodExemplar::class,
        AnnotatedExemplar::class,
        CurriculumFramework::class,
        CurriculumCode::class,
        CourseCode::class,
        Assessment::class,
        AssessmentCriterion::class,
        BloomCognitiveProcess::class,
        BloomKnowledgeDimension::class,
        BloomTaxonomyLink::class,
        VerbBank::class,
        WordBank::class,
        ResourceItem::class,
        Citation::class,
        YearLevel::class,
        DesignProcessPhase::class
    ];
}
