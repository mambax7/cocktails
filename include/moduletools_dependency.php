<?php declare(strict_types=1);

use Xoops\ModuleTools\Module\ConsumerRuntime;

if (!function_exists('cocktails_moduletools_dependency_error')) {
    /**
     * Thin shim that also works without the library. All version-check and message logic lives in
     * {@see ConsumerRuntime}; this only guards the case where ModuleTools is missing
     * entirely (a class inside it cannot report its own non-existence).
     */
    function cocktails_moduletools_dependency_error(): string
    {
        if (!class_exists(ConsumerRuntime::class)) {
            return 'The XOOPS ModuleTools library is missing. Repair or update XOOPS (2.7.5 or later has it).';
        }

        return ConsumerRuntime::dependencyError('1.0.0', '1.2.0');
    }
}
