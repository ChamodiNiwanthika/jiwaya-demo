<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\Donor;
use App\Models\BloodRequest;
use App\Models\BloodCamp;
use App\Models\Appointment;

class DashboardController extends Controller
{
    //
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $donor_table = (new Donor())->getTable();
        $bloodrequest_table = (new BloodRequest())->getTable();
        $sponsor_table = (new Sponsor())->getTable();
        $bloodcamp_table = (new BloodCamp())->getTable();
        $appointment_tbl = (new Appointment())->getTable();

        $active_male_count = Donor::where('gender', 'Male')->where('is_active', 1)->get()->count();
        $active_female_count = Donor::where('gender', 'Female')->where('is_active', 1)->get()->count();

        $active_donor_count = Donor::where('is_active', 1)->get()->count();
        $active_sponsor_count = Sponsor::where('is_active', 1)->get()->count();

        $total_donors = Donor::get()->count();
        $total_pending_donors = Donor::where('is_active', 0)->get()->count();

        $total_sponsors = Sponsor::get()->count();
        $total_pending_sponsors = Sponsor::where('is_active', 0)->get()->count();

        $total_camps = BloodCamp::get()->count();
        $total_pending_camps = BloodCamp::where('status', 0)->get()->count();

        $total_appointment = Appointment::get()->count();
        $total_pending_appointment = Appointment::where('status', 0)->get()->count();

        $total_rejected_bloodrequest = BloodRequest::where('status', 4)->get()->count();
        $total_pending_bloodrequest = BloodRequest::where('status', 0)->get()->count();

        $current_stats = collect(['active_donors'=> $active_donor_count,
        'active_sponsors'=> $active_sponsor_count,
        'active_males'=> $active_male_count,
        'active_females'=> $active_female_count,
        'total_donors'=> $total_donors,
        'total_pending_donors'=> $total_pending_donors,
        'total_sponsors'=> $total_sponsors,
        'total_pending_sponsors'=> $total_pending_sponsors,
        'total_camps'=> $total_camps,
        'total_pending_camps'=> $total_pending_camps,
        'total_appointment'=> $total_appointment,
        'total_pending_appointment'=> $total_pending_appointment,
        'total_rejected_bloodrequest'=> $total_rejected_bloodrequest,
        'total_pending_bloodrequest'=> $total_pending_bloodrequest]);

        return view("dashboard.index", compact("current_stats"));

    }
}
