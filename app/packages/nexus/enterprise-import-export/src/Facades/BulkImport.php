<?php

namespace Nexus\BulkImports\Facades;

use Illuminate\Support\Facades\Facade;
use Nexus\BulkImports\PendingImport;

/** @method static PendingImport make(string $definition) */
final class BulkImport extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'bulk-imports';
    }
}
