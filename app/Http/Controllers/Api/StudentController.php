<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StudentService;
use App\Http\Resources\StudentResource;
class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected StudentService $studentService
    )
    {
        //
    }
    public function index()
    {
        //
    }
    //tra cứu sinh viên theo mssv
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request)
    {
       $validated = $request->validate([
            'mssv' => ['required', 'string', 'max:20'],
        ]);

        $student = $this->studentService->findByMssv(
            trim($validated['mssv'])
        );

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sinh viên.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tìm thấy sinh viên.',
            'data' => new StudentResource($student),
        ]);
    }
}
