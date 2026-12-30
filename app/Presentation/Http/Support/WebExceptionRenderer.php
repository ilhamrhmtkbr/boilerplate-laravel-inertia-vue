<?php

declare(strict_types=1);

namespace App\Presentation\Http\Support;

use App\Domain\Shared\Exceptions\BusinessException;
use App\Domain\Shared\Exceptions\ConflictException;
use App\Domain\Shared\Exceptions\EntityNotFoundException;
use App\Domain\Shared\Exceptions\ServiceUnavailableException;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;

/**
 * Menerjemahkan penolakan bisnis menjadi respons web: form dikembalikan dengan
 * $errors->first('general'). Hanya pesan BusinessException yang ditampilkan;
 * error lain ditangani Laravel seperti biasa (detail tersembunyi saat APP_DEBUG=false).
 */
final class WebExceptionRenderer
{
    public static function register(Application $app): void
    {
        $handler = $app->make(ExceptionHandler::class);

        if (! method_exists($handler, 'renderable')) {
            return;
        }

        $handler->renderable(function (BusinessException $e, Request $request) {
            $status = match (true) {
                $e instanceof EntityNotFoundException => 404,
                $e instanceof ConflictException => 409,
                $e instanceof ServiceUnavailableException => 503,
                default => 422,
            };

            // Diterjemahkan lewat lang/<bahasa>.json (kalimat Inggris = kunci).
            $message = __($e instanceof EntityNotFoundException ? 'Resource not found.' : $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], $status);
            }

            // GET tidak dikembalikan ke halaman sebelumnya (bisa berputar tanpa henti).
            if ($status === 404 || $request->isMethodSafe()) {
                return response(e($message), $status);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['general' => $message]);
        });
    }
}
