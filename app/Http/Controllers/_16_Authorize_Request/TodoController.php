<?php

namespace App\Http\Controllers\_16_Authorize_Request;

use App\Http\Controllers\Controller;
use App\Models\_14_Policies\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        $this->authorize("create", Todo::class);

        return response()->json([
            "message" => "success"
        ]);
    }
}
