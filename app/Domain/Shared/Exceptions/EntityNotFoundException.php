<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

use Illuminate\Http\Request;
use Throwable;

/**
 * Raised when a Command needs to load an aggregate that does not exist.
 * This is a genuine domain invariant ("you cannot act on something that
 * isn't there"), which is why it lives in the Domain layer and is thrown
 * by Repository implementations — not a technical/HTTP concern.
 *
 * It implements Laravel's renderable-exception convention purely as a
 * boundary courtesy so unhandled cases still degrade to a proper 404
 * instead of a 500; call sites that want custom handling (e.g. the
 * Inertia controllers in this skeleton) can still catch it explicitly.
 */
final class EntityNotFoundException extends \DomainException
{
    public static function forId(string $entityName, int $id, ?Throwable $previous = null): self
    {
        return new self("{$entityName} with ID {$id} was not found.", 404, $previous);
    }

    public function render(Request $request): mixed
    {
        abort(404, $this->getMessage());
    }
}
