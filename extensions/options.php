<?php

use Kirby\Cms\App;

return [
    'app_path' => 'app',
    'blaze' => true,
    'bootstrap' => true,
    'directives' => [],
    'ifs' => [],
    'views' => fn (): string => App::instance()->roots()->cache().'/views',
];
