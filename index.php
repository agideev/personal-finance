<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/vendor/autoload.php';

define('BASE_DIR', __DIR__);

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// tramanto de erros.
if ($_ENV['APP_DEV'] === 'yes') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
}


if (!function_exists('loadRoutesRecursively')) {
    /**
     * Carrega recursivamente todos os arquivos PHP de um diretório de rotas.
     * 
     * @param string $directory Caminho da pasta
     */
    function loadRoutesRecursively(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $iterator = new RecursiveDirectoryIterator($directory);
        $recursiveIterator = new RecursiveIteratorIterator($iterator);

        foreach ($recursiveIterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                require_once $file->getPathname();
            }
        }
    }
}

loadRoutesRecursively(__DIR__ . '/app/Core');
loadRoutesRecursively(__DIR__ . '/app/Models');
loadRoutesRecursively(__DIR__ . '/app/Controllers');
loadRoutesRecursively(__DIR__ . '/app/Middlewares');
loadRoutesRecursively(__DIR__ . '/app/Events');

loadRoutesRecursively(__DIR__ . '/routes');

Router::run();
