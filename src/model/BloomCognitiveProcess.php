<?php

namespace stabbytmp\kadpop\model;

use SilverStripe\ORM\DataObject;

class BloomCognitiveProcess extends DataObject
{
    private static $table_name = 'kadpop_bloomcognitiveprocess';

    private static $db = [
        'Title' => 'Varchar(100)',
        'Description' => 'HTMLText',
        'SortOrder' => 'Int'
    ];

    private static $has_many = [
        'BloomTaxonomyLinks' => BloomTaxonomyLink::class,
        'VerbBanks' => VerbBank::class
    ];

    private static $default_sort = 'SortOrder ASC';
}
