<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use First\SimpleTodo\SimpleTodoServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    SimpleTodoServiceProvider::class,
];
