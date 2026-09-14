<?php

namespace Nexus\BulkImports\Contracts;

interface CurrentContext
{
    /** Trusted server-derived tenant context, never request input. */
    public function get(): array;
}
