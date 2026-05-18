<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class MethodCategory extends DataObject
{
    private static $table_name = 'kadpop_methodcategory';

    private static $db = [
        'Title' => 'Varchar(150)',
        'Description' => 'HTMLText',
        'SortOrder' => 'Int'
    ];

    private static $has_many = [
        'Methods' => Method::class
    ];

    private static $default_sort = 'SortOrder ASC, Title ASC';
}
