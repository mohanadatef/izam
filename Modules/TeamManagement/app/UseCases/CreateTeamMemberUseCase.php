<?php

namespace Modules\TeamManagement\App\UseCases;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Data\TeamMemberData;

class CreateTeamMemberUseCase
{
    public function execute(TeamMemberData $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => Hash::make($data->password),
            ]);

            if (!empty($data->roles)) {
                $user->assignRole($data->roles);
            }

            return $user;
        });
    }
}
