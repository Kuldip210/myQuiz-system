<?php

namespace App\Http\Controllers;
use App\Models\Mcq;
use App\Models\Quiz;
use Illuminate\Http\Request;

class McqController extends Controller
{
    //
 public function edit($id)
{
    $mcq = Mcq::find($id);
    $quizId = $mcq->quiz_id;
    $quizName = Quiz::where('id', $quizId)->value('name');

    return view('edit-mcq', compact('mcq', 'quizId', 'quizName'));
}

public function update(Request $request, $id)
{
    $mcq = Mcq::find($id);

    $mcq->question = $request->question;
    $mcq->a = $request->a;
    $mcq->b = $request->b;
    $mcq->c = $request->c;
    $mcq->d = $request->d;
    $mcq->correct_ans = $request->correct_ans;
    $mcq->save();

    return redirect("/show-quiz/{$request->quiz_id}/" . urlencode($request->quizName))
        ->with('success', 'MCQ updated successfully!');
}


}
