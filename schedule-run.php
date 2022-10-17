<?php
//// On simule l'appel à `artisan schedule:run`
//$_SERVER['argv'] = [
//    'artisan',
//    'schedule:run',
//];
//
//// On lance artisan
//require __DIR__.'/artisan';

#!/usr/bin/env php
//<?php

define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$input = new Symfony\Component\Console\Input\ArrayInput([
    'artisan',
    'schedule:run',
]);

$status = $kernel->handle(
    $input,
    new Symfony\Component\Console\Output\ConsoleOutput
);

$kernel->terminate($input, $status);
exit($status);
