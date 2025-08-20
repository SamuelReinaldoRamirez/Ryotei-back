<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Admin\Faq;

class ChatbotController extends Controller
{
    public function getAnswer(Request $request)
    {
        $userQuestion = strtolower($request->input('question'));

        $faq = Faq::whereRaw('LOWER(question) LIKE ?', ["%$userQuestion%"])->first();

        if ($faq) {
            return response()->json(['answer' => $faq->answer]);
        }

        return response()->json(['answer' => "Sorry, I couldn't find an answer. Please rephrase your question."]);
    }
}
