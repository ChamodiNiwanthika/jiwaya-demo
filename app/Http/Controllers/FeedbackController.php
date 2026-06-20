<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\FeedbackRating;
use App\Models\Donor;
use App\Models\User;
use App\Http\Requests\StoreFeedbackRequest;
use App\Http\Requests\UpdateFeedbackRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $feedback = (new Feedback())->getTable();
        $donor = (new Donor())->getTable();
        $listdata = DB::table($feedback, "feedback")
        ->join($donor. ' as donor', 'donor.donor_id', 'feedback.donor_id')
        ->get();
        return view("feedback.index", compact("listdata", "donor"));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(int $donor_id, $date)
    {
        //
        $feedbacks = FeedbackRating::all();
        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $donor_rec = DB::table($user, "user")
        ->join($donor.' AS donor', 'donor.donor_id', 'user.relation_id')
        ->where('user.id', $donor_id)
        ->get()->first();

       return view("feedback.create", compact("feedbacks", "donor_rec", "date"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreFeedbackRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreFeedbackRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create
            $feedback = new Feedback();
            $feedback->system_service = $request->get('system_service');
            $feedback->date = $request->get('date');
            $feedback->attentiveness = $request->get('attentiveness');
            $feedback->service_during_donation = $request->get('service_during_donation');
            $feedback->service_after_donation = $request->get('service_after_donation');
            $feedback->comments = $request->get('comments');
            $feedback->donor_id = $request->get('donor_id');
            $feedback->created_by = Auth::user()->id;
            $feedback->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Thank you for feedback!');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function show(Feedback $feedback)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function edit(Feedback $feedback)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateFeedbackRequest  $request
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateFeedbackRequest $request, Feedback $feedback)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Feedback  $feedback
     * @return \Illuminate\Http\Response
     */
    public function destroy(Feedback $feedback)
    {
        //
    }
}
