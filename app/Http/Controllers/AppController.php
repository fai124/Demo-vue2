<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppRequest;
use App\Http\Requests\StatusRequest;
use App\Models\App;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppController extends Controller
{
    public function application_room($id)
    {
        $course = Course::find($id);

        return ['course' => $course];
    }

    public function application_addform(AppRequest $request)
    {
        $application = new App;
        $application->user_id = Auth::id();
        $application->course_id = $request->course_id;
        $application->date = $request->date;
        $application->payment = $request->payment;
        $application->status = 'new';
        $application->save();

        return ['id' => $application->id];
    }

    public function application_admin(Request $request)
    {
        $applications = App::with(['user', 'course'])->orderBy('created_at', 'desc');

        if ($request->status) {
            $applications->where('status', $request->status);
        }

        $applications = $applications->paginate(10);

        return $applications;
    }

    public function application_update_status(StatusRequest $request, App $application)
    {

        $application->status = $request->status;
        $application->save();

        return ['message' => 'ok'];
    }

    public function application_list()
    {
        $applications = App::where('user_id', Auth::id())->with(['user', 'course'])->orderBy('created_at', 'desc')->get();

        return $applications;
    }

    public function application_review(Request $request, App $application)
    {
        $application->comment = $request->comment;
        $application->save();

        return ['message' => 'ok'];
    }

    public function create()
    {
        //
    }

    public function edit(App $application)
    {
        //
    }
}
