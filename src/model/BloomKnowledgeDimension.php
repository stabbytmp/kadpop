<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class BloomKnowledgeDimension extends DataObject
{
    private static $table_name = 'kadpop_bloomknowledgedimension';

    private static $db = [
        'Title' => 'Varchar(100)',
        'Description' => 'HTMLText',
        'SortOrder' => 'Int'
    ];

    private static $has_many = [
        'BloomTaxonomyLinks' => BloomTaxonomyLink::class
    ];

    private static $default_sort = 'SortOrder ASC';
}
