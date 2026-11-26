<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use function Laravel\Prompts\task;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->task();

        return response()->json([
            'tasks' => $tasks,
        ]);
    }
}
