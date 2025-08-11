<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Diary;

use App\Http\Controllers\Controller;

class DiaryController extends Controller
{
    public function showAllDiaries()
    {
        $diaries = Diary::all();
        return response()->json($diaries);
    }

    public function showOneDiary(string $id)
    {
        $diary = Diary::find($id);

        if (!$diary) {
            return response()->json(['message' => 'Diary not found'], 404);
        }

        return response()->json($diary);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'day_description' => 'required|string',
            'day_status' => 'required|in:0,1',
            'user_id' => 'required|exists:users,id'
        ]);

        $diary = new Diary();
        $diary->day_description = $validated['day_description'];
        $diary->day_status = $validated['day_status'];
        $diary->user_id = $validated['user_id']; 
        $diary->save();

        return response()->json($diary, 201);
    }

    public function update(Request $request, string $id)
    {
        $diary = Diary::find($id);

        if (!$diary) {
            return response()->json(['message' => 'Diary not found'], 404);
        }

        $validated = $request->validate([
            'day_description' => 'required|string',
            'day_status' => 'required|in:0,1'
        ]);

        $diary->day_description = $validated['day_description'];
        $diary->day_status = $validated['day_status'];
        $diary->save();

        return response()->json($diary);
    }

    public function showUserDiaries(string $user_id)
{
    $diaries = Diary::where('user_id', $user_id)->get();

    if ($diaries->isEmpty()) {
        return response()->json(['message' => 'No diaries found for this user'], 404);
    }

    return response()->json($diaries);
}

}
