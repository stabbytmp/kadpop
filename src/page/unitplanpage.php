<?php

namespace stabbytmp\kadpop\page;

use Page;
use SilverStripe\Control\HTTPRequest;
use stabbytmp\kadpop\model\UnitPlan;
use stabbytmp\kadpop\model\LessonPlan;

class unitplanpage extends Page
{
    private static $db = [];

    private static $has_one = [
        'UnitPlan' => UnitPlan::class
    ];

    private static $allowed_actions = [
        'lesson'
    ];

    public function lesson(HTTPRequest $request)
    {
        $id = (int)$request->param('ID');
        $lesson = LessonPlan::get()->byID($id);
        if (!$lesson || $lesson->UnitPlanID !== $this->UnitPlanID) {
            return $this->httpError(404);
        }
        return $this->customise(['CurrentLesson' => $lesson])->renderWith(['lessonplan_detail', 'Page']);
    }
}
