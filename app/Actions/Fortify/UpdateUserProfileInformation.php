<?php

namespace App\Actions\Fortify;

use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate no update naran/email user nian.
     * IMPORTANTE: naran/email rai iha tabela "employees" (la'ós "users"),
     * entaun update liu husi relasaun $user->employee, la'ós $user rasik.
     *
     * @param  array<string, string>  $input
     */
    public function update($user, array $input): void
    {
        Validator::make($input, [
            'full_name' => ['required', 'string', 'max:150'],
            'email'     => [
                'required', 'string', 'email', 'max:150',
                \Illuminate\Validation\Rule::unique('employees', 'email')->ignore($user->employee_id),
            ],
        ])->validateWithBag('updateProfileInformation');

        $user->employee->forceFill([
            'full_name' => $input['full_name'],
            'email'     => $input['email'],
        ])->save();
    }
}
