<?php

namespace Nexus\BulkImports\Tests\Support;

use Nexus\BulkImports\Contracts\AtomicCommitter;
use Nexus\BulkImports\Enums\DuplicateStrategy;
use Nexus\BulkImports\Enums\ImportMode;
use Nexus\BulkImports\Examples\Imports\StudentsImport;
use Nexus\BulkImports\Services\EloquentAtomicCommitter;

final class AtomicErrorStudentsImport extends StudentsImport
{
    public function mode(): ImportMode
    {
        return ImportMode::ATOMIC;
    }

    public function duplicateStrategy(): DuplicateStrategy
    {
        return DuplicateStrategy::ERROR;
    }

    public function atomicCommitter(): AtomicCommitter
    {
        return app(EloquentAtomicCommitter::class);
    }
}
