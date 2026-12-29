<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Exceptions;

use Illuminate\Http\RedirectResponse;
use RuntimeException;

/**
 * Refuses deleting a user whose records the database would delete with them.
 * The message reaches the users list (which shows an exception's message), and a
 * plain request goes back with it as an error.
 */
class UserHasRecordsException extends RuntimeException
{
    public function render(): RedirectResponse
    {
        return back()->with('error', $this->getMessage());
    }
}
