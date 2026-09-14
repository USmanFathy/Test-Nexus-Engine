<?php

namespace Nexus\BulkImports\Contracts;

use Nexus\BulkImports\Models\Export;
use Nexus\BulkImports\Models\Import;

interface NotificationRecipientResolver
{
    /** Resolve only a stored creator or server-verified recipient, under the restored context. */
    public function resolve(Import|Export $operation): ?object;
}
