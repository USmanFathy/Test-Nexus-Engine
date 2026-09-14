<?php

namespace Nexus\BulkImports\Enums;

enum IdempotencyStrategy: string
{
    case REJECT = 'reject';
    case RETURN_EXISTING = 'return_existing';
    case ALLOW = 'allow';
}
