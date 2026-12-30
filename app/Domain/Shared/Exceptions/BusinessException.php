<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

use RuntimeException;

/**
 * Induk semua penolakan aturan bisnis. Domain tidak tahu apa pun tentang HTTP;
 * pemetaan ke status code ada di App\Presentation\Http\Support\ApiExceptionRenderer.
 */
abstract class BusinessException extends RuntimeException {}
