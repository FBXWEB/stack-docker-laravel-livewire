
<?php

use Doctum\Doctum;
use Symfony\Component\Finder\Finder;

require_once __DIR__ . '/../../vendor/autoload.php';

$basePath = dirname(__DIR__, 2);
setlocale(LC_TIME, 'pt_BR.UTF-8');
date_default_timezone_set('America/Sao_Paulo');

$finder = Finder::create()
    ->files()
    ->name('*.php')
    ->in($basePath . '/app');

return new Doctum($finder, [
    'title' => 'FBXWEB - Documentação Técnica',
    'build_dir' => $basePath . '/developer/html',
    'cache_dir' => $basePath . '/developer/cache',
    'default_opened_level' => 1,
]);
