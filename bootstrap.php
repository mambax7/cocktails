<?php declare(strict_types=1);

/**
 * Cocktails module bootstrap.
 *
 * Registers our PSR-4 autoloader, then loads the public ModuleTools bootstrap so we can
 * consume the shared Xoops\ModuleTools\* classes without reaching into ModuleTools internals.
 */

require_once __DIR__ . '/preloads/autoloader.php';

require_once __DIR__ . '/include/moduletools_dependency.php';
