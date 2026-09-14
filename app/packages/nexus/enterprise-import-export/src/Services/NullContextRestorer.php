<?php

namespace Nexus\BulkImports\Services;

use Closure;
use Nexus\BulkImports\Contracts\ContextRestorer;

final class NullContextRestorer implements ContextRestorer
{
    public function run(array $context, Closure $callback): mixed
    {
        return $callback();
    }
}
