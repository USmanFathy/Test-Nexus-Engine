<?php

namespace Nexus\BulkImports\Models\Concerns;

trait UsesBulkImportConnection
{
    public function getConnectionName(): ?string
    {
        return config('bulk-imports.database.connection') ?: parent::getConnectionName();
    }
}
