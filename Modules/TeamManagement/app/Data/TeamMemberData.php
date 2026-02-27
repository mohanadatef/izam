<?php

namespace Modules\TeamManagement\App\Data;

use Spatie\LaravelData\Data;
use Illuminate\Validation\Rule;

class TeamMemberData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $password,
        public array $roles = [],
    ) {}

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,name'],
        ];
    }
}
