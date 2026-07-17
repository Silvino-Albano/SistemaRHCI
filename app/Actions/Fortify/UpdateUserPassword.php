<?php

namespace App\Actions\Fortify;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;

class UpdateUserPassword implements UpdatesUserPasswords
{
    /**
     * Validate no update password user nian.
     *
     * @param  array<string, string>  $input
     */
    public function update($user, array $input): void
    {
        Validator::make($input, [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'current_password' => 'password atual',
            'password'          => 'password foun',
        ])->validateWithBag('updatePassword');

        // IMPORTANTE: uza "password_hash" (kolona real ita-nian),
        // la'ós "password" (default Fortify nian).
        $user->forceFill([
            'password_hash' => Hash::make($input['password']),
        ])->save();
    }
}
