<?php

namespace Nexus\BulkImports\Services;

use Nexus\BulkImports\Contracts\CurrentContext;

final class EmptyCurrentContext implements CurrentContext
{
    public function get(): array
    {
        return [];
    }
}
