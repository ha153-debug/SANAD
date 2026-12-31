<?php

namespace App\Http\Controllers;

use App\Support\Assistant;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index()
    {
        return view('assistant');
    }

    /** JSON for the page's Ajax request; the same page with the answer when JavaScript is off. */
    public function ask(Request $request, Assistant $assistant)
    {
        $data = $request->validate(['question' => 'required|string|max:200'], [], ['question' => 'السؤال']);
        $answer = $assistant->answer($data['question']);

        return $request->expectsJson()
            ? response()->json($answer)
            : view('assistant', ['question' => $data['question'], 'answer' => $answer]);
    }
}
