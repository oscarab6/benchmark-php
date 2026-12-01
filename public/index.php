<?php

declare(strict_types=1);

use App\Http\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

AppFactory::create()->run();
