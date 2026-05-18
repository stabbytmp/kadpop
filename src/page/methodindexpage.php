<?php

namespace stabbytmp\kadpop\page;

use Page;
use SilverStripe\Control\HTTPRequest;
use stabbytmp\kadpop\model\Method;

class methodindexpage extends Page
{
    private static $allowed_actions = [
        'view'
    ];

    public function Methods()
    {
        return Method::get()->sort('Title ASC');
    }

    public function view(HTTPRequest $request)
    {
        $id = (int)$request->param('ID');
        $method = Method::get()->byID($id);
        if (!$method) {
            return $this->httpError(404);
        }
        return $this->customise(['CurrentMethod' => $method])->renderWith(['method_detail', 'Page']);
    }
}
