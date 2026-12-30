<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

/** Layanan pihak ketiga belum dikonfigurasi atau sedang tidak bisa dihubungi (HTTP 503). */
final class ServiceUnavailableException extends BusinessException {}
