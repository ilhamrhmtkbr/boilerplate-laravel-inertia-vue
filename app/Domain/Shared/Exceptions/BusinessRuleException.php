<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/** Aturan bisnis dilanggar (HTTP 422). */
final class BusinessRuleException extends BusinessException {}
