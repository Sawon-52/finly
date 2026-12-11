<?php

declare(strict_types=1);

namespace App\Core;

final class Autoloader
{

    private array $prefixes = [];

    public static function register(): self
    {
        $loader = new self();
        $rootDir = dirname(__DIR__, 2);

        $loader->addNamespace('App\\', $rootDir . DIRECTORY_SEPARATOR . 'app');

        spl_autoload_register([$loader, 'loadClass']);

        return $loader;
    }

    public function addNamespace(string $prefix, string $baseDir): void
    {
        $normalizedPrefix = trim($prefix, '\\') . '\\';
        $normalizedDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        $this->prefixes[$normalizedPrefix] = $normalizedDir;
    }

    public function loadClass(string $className): void
    {
        foreach ($this->prefixes as $prefix => $baseDir) {
            if (!str_starts_with($className, $prefix)) {
                continue;
            }

            $relativeClass = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }
}