<?php

namespace Nexus\BulkImports\Tests\Support;

use Nexus\BulkImports\Enums\DuplicateStrategy;
use Nexus\BulkImports\Examples\Imports\StudentsImport;

final class ErrorOnDuplicateStudentsImport extends StudentsImport
{
    public function duplicateStrategy(): DuplicateStrategy
    {
        return DuplicateStrategy::ERROR;
    }
}
