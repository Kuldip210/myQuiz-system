<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\Facades\Session;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\User;
use App\Models\Mcq;


class AdminController extends Controller
{
    //

    function login(Request $request){
       
      $validation = $request->validate([
        "name"=>"required",
        "password"=>"required",
      ]);

      $admin = Admin::where([
        ['name',"=",$request->name],
        ['password',"=",$request->password],
      ])->first();

      if(!$admin){
       $validation = $request->validate([
        "user"=>"required",
      ],[
        "user.required"=>"User does not exist"
      ]);
    }

      Session::put('admin',$admin);
      return redirect('dashboard');
      
    }

   function dashboard(){
    $admin=Session::get('admin');
    if($admin){
       $users = User::orderBy('id', 'asc')->paginate(5); // ✅ Now using paginator
       return view('dashboard',["name"=>$admin->name, 'users'=>$users]);
    }else{
       return redirect('admin-login');
    }
  }

    function categories(){
    // $categories= Category::get();
    $categories = Category::withCount('quizzes')->orderBy('quizzes_count','desc')->orderBy('id', 'asc')->paginate(5);

    $admin=Session::get('admin');
    if($admin){
       return view('categories',["name"=>$admin->name,"categories"=>$categories]);
    }else{
       return redirect('admin-login');
    }
  }

  function logout(){
    Session::forget('admin');
    return redirect('admin-login');
  }

  function addCategory(Request $request){
    $validation = $request->validate([
      "category"=>"required | min:3 | unique:categories,name"
    ]);
    $admin=Session::get('admin');
    $category= new Category();
    $category->name=$request->category;
    $category->creator=$admin->name;
    if($category->save()){
    Session::flash('category',"Success : Category ".$request->category. " Added.");
    }
    return redirect("admin-categories");
  }

  function deleteCategory($id){
    
    $isDeleted= Category::find($id)->delete();
    if($isDeleted){
      Session::flash('category',"Success : Category Deleted.");
      Session::flash('category_type', "error");
       return redirect("admin-categories");
    }
  }

 function addQuiz() {
    $admin = Session::get('admin');
    $categories = Category::get();
    $totalMCQs = 0;

    if ($admin) {
        // Step 1: Try to recover the quiz from session
        $quiz = Session::get('quizDetails');

        // Step 2: If not in session, try to find last incomplete quiz from DB
        if (!$quiz) {
            $quiz = Quiz::where('admin_id', $admin->id)
                        ->where('status', 'incomplete')
                        ->latest()
                        ->first();

            if ($quiz) {
                Session::put('quizDetails', $quiz);
            }
        }

        // Step 3: If request has quiz data and no quiz already exists
        $quizName = request('quiz');
        $category_id = request('category_id');

        if ($quizName && $category_id && !$quiz) {

            // 🛑 Duplicate check (case-insensitive)
            $existingQuiz = Quiz::whereRaw('LOWER(name) = ?', [strtolower($quizName)])
                                ->where('category_id', $category_id)
                                ->first();

            if ($existingQuiz) {
                return redirect()->back()->with('error', 'A quiz with this name already exists in this category.');
            }

            // If no duplicate found → create new quiz
            $quiz = new Quiz();
            $quiz->name = $quizName;
            $quiz->category_id = $category_id;
            $quiz->admin_id = $admin->id;
            $quiz->status = 'incomplete';
            if ($quiz->save()) {
                Session::put('quizDetails', $quiz);
                return redirect()->back()->with('success', 'Quiz added successfully!');
            }
        }

        // Step 4: Count MCQs if quiz exists
        if ($quiz) {
            $totalMCQs = Mcq::where('quiz_id', $quiz->id)->count();
        }

        return view('add-quiz', [
            "name" => $admin->name,
            "categories" => $categories,
            "totalMCQs" => $totalMCQs
        ]);
    } else {
        return redirect('admin-login');
    }
}



  function addMCQs(Request $request){

  $request->validate([
    "question"=>"required | min:5",
    "a"=>"required",
    "b"=>"required",
    "c"=>"required",
    "d"=>"required",
    "correct_ans"=>"required"
  ]);
   $mcq= new Mcq();
   $quiz= Session::get('quizDetails');
   $admin= Session::get('admin');
   $mcq->question= $request->question;
   $mcq->a= $request->a;
   $mcq->b= $request->b;
   $mcq->c= $request->c;
   $mcq->d= $request->d;
   $mcq->correct_ans= $request->correct_ans;
   $mcq->admin_id= $admin->id;
   $mcq->quiz_id= $quiz->id;
   $mcq->category_id= $quiz->category_id;
   if($mcq->save()){
   if ($request->submit == "add-more") {
    return redirect(url()->previous());
    } else {
    // ✅ Mark quiz as complete
    $quiz->status = 'complete';
    $quiz->save();

    Session::forget('quizDetails');
    return redirect("/admin-categories");
     }

    }
  }
  
//  function showQuiz($id, $name)
// {
//     // Get the current admin session (optional)
//     $admin = Session::get('admin');

//     if ($admin) {
       
//          // Fetch MCQs that belong to the quiz with the given ID
//         $mcqs = Mcq::where('quiz_id', $id)->get();

//         return view('show-quiz',["name"=>$admin->name,"mcqs"=>$mcqs ,'quizName'=>urldecode($name) ]);
//     } else {
//         // If no admin is logged in, redirect to login
//         return redirect('admin-login');
//     }
// }
function showQuiz($id, $name)
{
    $admin = Session::get('admin');

    if ($admin) {
        // ✅ Get the quiz by ID (so we can access category details)
        $quiz = Quiz::with('category')->findOrFail($id);

        // ✅ Get MCQs related to this quiz
        $mcqs = Mcq::where('quiz_id', $id)->get();

        return view('show-quiz', [
            "name" => $admin->name,
            "mcqs" => $mcqs,
            "quizName" => urldecode($name),
            "categoryId" => $quiz->category_id,
            "categoryName" => $quiz->category->name, // uses the relationship
        ]);
    } else {
        return redirect('admin-login');
    }
}
    function quizList($id,$category){
      $admin=Session::get('admin');
    if($admin){
      $quizData= Quiz::where('category_id',$id)->get();
       return view('quiz-list',["name"=>$admin->name,"quizData"=>$quizData,'category'=> urldecode($category)]);
    }else{ 
       return redirect('admin-login');
    }
  }

  function endQuiz(){
    Session::forget('quizDetails');
    return redirect("/admin-categories");
  }

 public function deleteQuiz($id)
{
    $quiz = \App\Models\Quiz::find($id);

    if ($quiz) {
        // Delete all MCQs related to this quiz
        \App\Models\Mcq::where('quiz_id', $quiz->id)->delete();

        // If this quiz is currently open in session, clear it
        if (session()->has('quizDetails') && session('quizDetails')->id == $quiz->id) {
            session()->forget('quizDetails');
        }

        // Delete the quiz
        $quiz->delete();

        return redirect()->back()->with('success', 'Quiz and related MCQs deleted successfully!');
    }

    return redirect()->back()->with('error', 'Quiz not found.');
}

}
