<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/** Data tidak ditemukan (HTTP 404). */
class EntityNotFoundException extends BusinessException {}
