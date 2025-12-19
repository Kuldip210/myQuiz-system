<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\Mcq;
use App\Models\User;
use App\Models\Record;
use App\Models\MCQ_Record;
use App\Mail\VerifyUser;
use App\Mail\UserForgotPassword;

class UserController extends Controller
{
    /* ================================
     |  Home Page
     =================================*/
    public function welcome()
    {
        $categories = Category::withCount('quizzes')->orderBy('quizzes_count','desc')->take(5)->get();

        $quizData = Quiz::withCount('Records')->orderBy('records_count','desc')->take(5)->get();
        return view('welcome', ['categories' => $categories,'quizData'=>$quizData]);
    }

    /* ================================
     |  Show All Quizzes by Category
     =================================*/
    public function userQuizList($id, $category)
    {
        $quizData = Quiz::withCount('Mcq')->where('category_id', $id)->get();
        return view('user-quiz-list', [
            'quizData' => $quizData,
            'category' => urldecode($category)
        ]);
    }

    /* ================================
     |  Start Quiz
     =================================*/
    public function startQuiz($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $quizCount = Mcq::where('quiz_id', $quizId)->count();
        $mcqs = Mcq::where('quiz_id', $quizId)->get();

        Session::put('firstMCQ', $mcqs[0]);
        $quizName = $quiz->name;

        return view('start-quiz', [
            'quizName' => urldecode($quizName),
            'quizCount' => $quizCount
        ]);
    }

    /* ================================
     |  User Signup
     =================================*/
    public function userSignup(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $link = Crypt::encryptString($user->email);
        $link = url('/verify-user/' . $link);

        Mail::to($user->email)->send(new VerifyUser($link));

        Session::put('user', $user);

        if (Session::has('quiz-url')) {
            $url = Session::get('quiz-url');
            Session::forget('quiz-url');
            return redirect($url)->with('message-success', "User registered successfully, please check your email to verify account.");
        }

        return redirect('/')->with('message-success', "User registered successfully, please check your email to verify account.");
    }

    /* ================================
     |  User Logout
     =================================*/
    public function userLogout()
    {
        Session::forget('user');
        return redirect('/');
    }

    /* ================================
     |  Signup During Quiz
     =================================*/
    public function userSignupQuiz()
    {
        Session::put('quiz-url', url()->previous());
        return view('user-signup');
    }

    /* ================================
     |  User Login
     =================================*/
    public function userLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login_error' => 'Invalid email or password'])->withInput();
        }

        Session::put('user', $user);

        if (Session::has('quiz-url')) {
            $url = Session::get('quiz-url');
            Session::forget('quiz-url');
            return redirect($url);
        }

        return redirect('/');
    }

    /* ================================
     |  Login During Quiz
     =================================*/
    public function userLoginQuiz()
    {
        Session::put('quiz-url', url()->previous());
        return view('user-login');
    }

    /* ================================
     |  MCQ Handling
     =================================*/
    public function mcq($id, $name)
    {
        $record = new Record();
        $record->user_id = Session::get('user')->id;
        $record->quiz_id = Session::get('firstMCQ')->quiz_id;
        $record->status = 1;

        if ($record->save()) {
            $currentQuiz = [
                'totalMcq' => MCQ::where('quiz_id', Session::get('firstMCQ')->quiz_id)->count(),
                'currentMcq' => 1,
                'quizName' => $name,
                'quizId' => Session::get('firstMCQ')->quiz_id,
                'recordId' => $record->id,
            ];

            Session::put('currentQuiz', $currentQuiz);

            $mcqData = MCQ::find($id);
            return view('mcq-page', ['quizName' => $name, 'mcqData' => $mcqData]);
        }

        return "Something went wrong...! Please try again.";
    }

    public function submitAndNext(Request $request, $id)
    {
        $currentQuiz = Session::get('currentQuiz');
        $currentQuiz['currentMcq'] += 1;

        $mcqData = MCQ::where([
            ['id', '>', $id],
            ['quiz_id', '=', $currentQuiz['quizId']]
        ])->first();

        $isExist = MCQ_Record::where([
            ['record_id', '=', $currentQuiz['recordId']],
            ['mcq_id', '=', $request->id],
        ])->count();

        if ($isExist < 1) {
            $mcq_record = new MCQ_Record();
            $mcq_record->record_id = $currentQuiz['recordId'];
            $mcq_record->user_id = Session::get('user')->id;
            $mcq_record->mcq_id = $request->id;
            $mcq_record->select_answer = $request->option;
            $mcq_record->is_correct = $request->option == MCQ::find($request->id)->correct_ans ? 1 : 0;
            $mcq_record->save();
        }

        Session::put('currentQuiz', $currentQuiz);

        if ($mcqData) {
            return view('mcq-page', [
                'quizName' => $currentQuiz['quizName'],
                'mcqData' => $mcqData
            ]);
        } else {
            $resultData = MCQ_Record::withMCQ()
                ->where('record_id', $currentQuiz['recordId'])
                ->get();

            $correctAnswers = MCQ_Record::where([
                ['record_id', $currentQuiz['recordId']],
                ['is_correct', '=', 1],
            ])->count();

            $record = Record::find($currentQuiz['recordId']);
            if ($record) {
                $record->status = 2;
                $record->update();
            }

            return view('quiz-result', [
                'resultData' => $resultData,
                'correctAnswers' => $correctAnswers
            ]);
        }
    }

    /* ================================
     |  User Details
     =================================*/
    public function userDetails()
    {
        $quizRecord = Record::withQuiz()
            ->where('user_id', Session::get('user')->id)
            ->get();

        return view('user-details', ['quizRecord' => $quizRecord]);
    }

    /* ================================
     |  Search Quiz
     =================================*/
    public function searchQuiz(Request $request)
    {
        $quizData = Quiz::withCount('Mcq')
            ->where('name', 'Like', '%' . $request->search . '%')
            ->get();

        return view('quiz-search', [
            'quizData' => $quizData,
            'quiz' => $request->search
        ]);
    }

    /* ================================
     |  Show Quiz Result
     =================================*/
    public function showQuizResult($recordId)
    {
        $record = Record::findOrFail($recordId);

         // ✅ Restore session so certificate works
    Session::put('currentQuiz', [
        'quizName' => $record->quiz->name,
        'recordId' => $record->id,
        'quizId' => $record->quiz_id,
        'totalMcq' => MCQ::where('quiz_id', $record->quiz_id)->count(),
        'currentMcq' => $record->status == 2 ? 'completed' : 0,
    ]);


        $attempts = MCQ_Record::with('mcq')
            ->where('record_id', $recordId)
            ->get();

        $correctAnswers = $attempts->where('is_correct', true)->count();

        $resultData = $attempts->map(function ($attempt) {
            return (object)[
                'question' => $attempt->mcq->question ?? 'Question not found',
                'is_correct' => (bool)$attempt->is_correct,
            ];
        });

        return view('quiz-result', [
            'correctAnswers' => $correctAnswers,
            'resultData' => $resultData,
        ]);
    }

    /* ================================
     |  Reattempt Quiz
     =================================*/
    public function reattemptQuiz($quizId)
{
    $user = session('user');

    // Delete old record
    Record::where('user_id', $user->id)
        ->where('quiz_id', $quizId)
        ->delete();

    MCQ_Record::whereHas('record', function ($query) use ($user, $quizId) {
        $query->where('user_id', $user->id)
            ->where('quiz_id', $quizId);
    })->delete();

    // ✅ Restore currentQuiz session so certificate never breaks
    $quiz = Quiz::find($quizId);
    Session::put('currentQuiz', [
        'quizName' => $quiz->name,
        'quizId' => $quizId,
        'recordId' => null, // New quiz, no record yet*
        'totalMcq' => Mcq::where('quiz_id', $quizId)->count(),
        'currentMcq' => 0,
    ]);

    return redirect('start-quiz/' . $quizId);
}


    /* ================================
     |  Verify User via Email
     =================================*/
    public function verifyUser($email)
    {
        try {
            $orgEmail = Crypt::decryptString($email);
            $user = User::where('email', $orgEmail)->first();

            if (!$user) {
                return redirect('/')->with('error', 'User not found.');
            }

            if ($user->active == 2) {
                return redirect('/')->with('message', 'Account already verified.');
            }

            $user->active = 2;
            $user->save();

            return redirect('/')->with('message-success', 'Your account has been successfully verified!');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Invalid or expired verification link.');
        }
    }

    /* ================================
     |  Forgot Password - Send Mail
     =================================*/
   public function UserForgotPassword(Request $request)
{
    // Validate email input
    $request->validate([
        'email' => 'required|email',
    ]);

    // Check if email exists in database
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        // Return error if no user found
        return back()->withErrors(['email' => 'No account found with this email address.'])->withInput();
    }

    // Generate encrypted link
    $link = Crypt::encryptString($request->email);
    $link = url('/user-forgot-password/' . $link);

    // Send forgot password email
    Mail::to($user->email)->send(new UserForgotPassword($link));

    // Redirect with success message
    return redirect('/')->with('success', 'A password reset link has been sent to your registered email address.');
}

    /* ================================
     |  Forgot Password - Reset Form
     =================================*/
    public function userResetForgotPassword($email)
    {
        $orgEmail = Crypt::decryptString($email);
        return view('user-set-forgot-password', ['email' => $orgEmail]);
    }

    /* ================================
     |  Forgot Password - Update Password
     =================================*/
    public function userSetForgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:3|confirmed',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->withErrors(['user' => 'User not found']);
    }

    $user->password = Hash::make($request->password);
    $user->save();

    return redirect('user-login')->with('message-success','Password updated successfully! Please login with your new password.');
}

function userCategories()
{
      $categories = Category::withCount('quizzes')->orderBy('quizzes_count','desc')->orderBy('id', 'asc')->paginate(5);
    return view('user-categories',['categories' => $categories]);
}

function certificate(){

     $currentQuiz = Session::get('currentQuiz');

    if (!$currentQuiz) {
        return redirect('/user-details')->with('error', 'Quiz session not found. Please open the quiz result again.');
    }

    $data['quiz'] = urldecode(Session::get('currentQuiz')['quizName']);
    $data['name'] = Session::get('user')['name'];

    // ✅ Pass recordId to view so back button knows where to go
    $data['recordId'] = Session::get('currentQuiz')['recordId'];

    return view('certificate',['data'=>$data]);
}

// public function downloadCertificate()
// {
//     ini_set('max_execution_time', 300);

//     $data = [
//         'quiz' => urldecode(Session::get('currentQuiz')['quizName']),
//         'name' => Session::get('user')['name'],
//         'recordId' => Session::get('currentQuiz')['recordId'],
//     ];

//     $html = view('certificate', ['data' => $data])->render();

//     return response(
//         Browsershot::html($html)
//             ->noSandbox()
//             ->disableJavascript()

//             // MOST IMPORTANT — force Browsershot to use its internal Chromium
//             ->setChromePath(base_path('vendor/spatie/browsershot/bin/chrome.exe'))

//             // VERY IMPORTANT — do NOT wait for anything
//             ->waitUntilNetworkIdle(false)
//             ->waitUntilNone()

//             ->showBackground()
//             ->format('A4')

//             ->addChromiumArguments([
//                 '--no-sandbox',
//                 '--disable-gpu',
//                 '--disable-dev-shm-usage',
//                 '--disable-setuid-sandbox',
//             ])

//             ->timeout(60)
//             ->savePdf($path = storage_path('app/certificate.pdf'))
//     )->withHeaders([
//         'Content-Type' => 'application/pdf',
//         'Content-Disposition' => 'attachment; filename="certificate.pdf"',
//     ])->setContent(file_get_contents($path));
// }


function downloadCertificate(){
    $data = [] ;
    $data['quiz'] = urldecode(Session::get('currentQuiz')['quizName']);
    $data['name'] = Session::get('user')['name'];

     $html=  view('download-certificate',['data'=>$data])->render();
     return response(
        Browsershot::html($html)->pdf()
     )
     ->withHeaders(
        [
            'Content-Type'=>"application/pdf",
            'Content-disposition'=>"attachment;filename=certificate.pdf"
        ]
        );
}


}
