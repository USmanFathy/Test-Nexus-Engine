<?php

namespace Nexus\BulkImports\Contracts;

use Nexus\BulkImports\Data\FileInspection;
use Nexus\BulkImports\Data\SourceRow;

interface SourceReader
{
    public function supports(string $extension, ?string $mimeType = null): bool;

    public function inspect(string $disk, string $path, ?string $worksheet = null): FileInspection;

    /** @return iterable<SourceRow> */
    public function rows(string $disk, string $path, ?string $worksheet = null): iterable;
}
