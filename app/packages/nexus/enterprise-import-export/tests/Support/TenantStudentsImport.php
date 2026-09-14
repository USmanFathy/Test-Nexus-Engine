<?php

namespace Nexus\BulkImports\Tests\Support;

use Nexus\BulkImports\Data\ImportContext;
use Nexus\BulkImports\Data\ResolvedReferences;
use Nexus\BulkImports\Definitions\EloquentTarget;
use Nexus\BulkImports\Definitions\ImportDefinition;
use Nexus\BulkImports\Enums\DuplicateStrategy;

final class TenantStudentsImport extends ImportDefinition
{
    public function columns(): array
    {
        return ['student_code', 'name'];
    }

    public function rules(): array
    {
        return ['student_code' => ['required', 'string'], 'name' => ['required', 'string']];
    }

    public function uniqueBy(): array
    {
        return ['student_code'];
    }

    public function targetUniqueBy(): array
    {
        return ['organization_id', 'student_code'];
    }

    public function duplicateStrategy(): DuplicateStrategy
    {
        return DuplicateStrategy::UPSERT;
    }

    public function target(): EloquentTarget
    {
        return EloquentTarget::for(TenantStudent::class, ['name', 'updated_at']);
    }

    public function transform(
        array $row,
        ResolvedReferences $references,
        ImportContext $context,
    ): array {
        $row['organization_id'] = (int) $context->contextValue('organization_id');

        return $row;
    }
}
