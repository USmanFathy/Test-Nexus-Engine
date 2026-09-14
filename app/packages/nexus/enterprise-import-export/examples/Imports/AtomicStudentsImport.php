<?php

namespace Nexus\BulkImports\Examples\Imports;

use Nexus\BulkImports\Contracts\AtomicCommitter;
use Nexus\BulkImports\Enums\ImportMode;
use Nexus\BulkImports\Services\EloquentAtomicCommitter;

final class AtomicStudentsImport extends StudentsImport
{
    public function mode(): ImportMode
    {
        return ImportMode::ATOMIC;
    }

    public function atomicCommitter(): AtomicCommitter
    {
        return app(EloquentAtomicCommitter::class);
    }
}
