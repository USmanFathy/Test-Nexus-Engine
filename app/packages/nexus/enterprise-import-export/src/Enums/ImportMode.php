<?php

namespace Nexus\BulkImports\Enums;

enum ImportMode: string
{
    case PARTIAL = 'partial';
    case ATOMIC = 'atomic';
}
