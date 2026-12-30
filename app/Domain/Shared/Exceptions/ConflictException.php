<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/** Bentrok dengan keadaan data saat ini, mis. duplikat (HTTP 409). */
final class ConflictException extends BusinessException {}
