<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Submission;
use App\Services\OpenAiExtractor;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    // ----- WEB -----
    public function createForm()
    {
        return view('submissions.create');
    }

    public function index()
    {
        $items = \App\Models\Submission::latest()->get([
            'email','first_name','last_name','address','gender','age','height','weight','created_at'
        ]);

        return view('submissions.index', compact('items'));
    }

    public function store(StoreSubmissionRequest $request, OpenAiExtractor $ai)
    {
        $desc = (string) $request->input('description');
        $p = $ai->extract($desc);

        if (empty($p['first_name']) || empty($p['last_name']) || empty($p['address'])) {
            $msg = 'Please add first name, last name, and address to your description.';
            return $request->expectsJson()
                ? response()->json(['error' => $msg], 422)
                : back()->withInput()->withErrors(['description' => $msg]);
        }

        \App\Models\Submission::create([
            'email'            => (string) $request->input('email'),
            'description'      => $desc,
            'description_hash' => hash('sha256', $desc),
            'first_name'       => $p['first_name'],
            'last_name'        => $p['last_name'],
            'address'          => $p['address'],
            'gender'           => $p['gender'],
            'age'              => $p['age'],
            'height'           => $p['height'],
            'weight'           => $p['weight'],
        ]);

        return $request->expectsJson()
            ? response()->json(['status' => 'ok'], 201)
            : redirect()->route('submissions.index');
    }

    // ----- API helper richiesto -----
    public function promptValidation(OpenAiExtractor $ai)
    {
        return response()->json([
            'message' => $ai->promptTemplate(),
        ]);
    }
}
