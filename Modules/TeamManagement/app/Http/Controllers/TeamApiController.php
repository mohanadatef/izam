<?php

namespace Modules\TeamManagement\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\TeamManagement\App\UseCases\CreateTeamMemberUseCase;
use Modules\TeamManagement\App\Data\TeamMemberData;
use Modules\TeamManagement\App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class TeamApiController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected CreateTeamMemberUseCase $createMember
    ) {}

    public function store(TeamMemberData $data): JsonResponse
    {
        try {
            $user = $this->createMember->execute($data);
            
            return $this->successResponse(
                $user->load('roles'),
                'Team member created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
