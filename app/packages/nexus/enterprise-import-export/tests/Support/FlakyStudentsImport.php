<?php

namespace Nexus\BulkImports\Tests\Support;

use Nexus\BulkImports\Data\BatchWriteResult;
use Nexus\BulkImports\Data\ImportContext;
use Nexus\BulkImports\Examples\Imports\StudentsImport;
use RuntimeException;

final class FlakyStudentsImport extends StudentsImport
{
    public static bool $failNextBatch = true;

    public function handleBatch(array $rows, ImportContext $context): BatchWriteResult
    {
        if (self::$failNextBatch) {
            self::$failNextBatch = false;
            throw new RuntimeException('Simulated database disconnect.');
        }

        return parent::handleBatch($rows, $context);
    }
}
