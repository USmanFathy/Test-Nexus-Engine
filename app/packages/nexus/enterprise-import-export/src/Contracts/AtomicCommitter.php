<?php

namespace Nexus\BulkImports\Contracts;

use Nexus\BulkImports\Data\BatchWriteResult;
use Nexus\BulkImports\Data\ImportContext;
use Nexus\BulkImports\Definitions\ImportDefinition;
use Nexus\BulkImports\Models\Import;

interface AtomicCommitter
{
    public function connectionName(ImportDefinition $definition, ImportContext $context): ?string;

    /**
     * Commit all staged rows. The caller verifies that connectionName() is the
     * metadata connection, opens the transaction there, and includes the final
     * import state update in that same transaction.
     */
    public function commit(Import $import, ImportDefinition $definition, ImportContext $context): BatchWriteResult;
}
