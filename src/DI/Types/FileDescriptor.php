<?php

declare(strict_types=1);

namespace PhpOpcua\Nodeset\DI\Types;

use PhpOpcua\Nodeset\DI\Enums;

/**
 * DTO for the FileDescriptor structured data type.
 *
 * @generated
 */
readonly class FileDescriptor
{
    public function __construct(
        public Enums\FileType|int $FileType,
        public ?string $FileName,
        public ?string $MimeType,
        public ?string $Language,
    ) {
    }
}
