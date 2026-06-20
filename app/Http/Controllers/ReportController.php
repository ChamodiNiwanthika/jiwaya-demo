<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodStock;
use App\Models\BloodCamp;
use App\Models\DonationRecord;
use App\Http\Requests\StoreBloodStockRequest;
use App\Http\Requests\UpdateBloodStockRequest;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bloodcamp = (new BloodCamp())->getTable();
        $bld_camp_tbl = BloodCamp::where('status', [2])->get();
        $donationrecord = (new DonationRecord())->getTable();
        $total_donors = DonationRecord::where('status', 1)->get()->count();
        $total_male = DonationRecord::where('gender', 'Male')->get()->count();
        $total_female = DonationRecord::where('gender', 'Female')->get()->count();
        $total_A_positive = DonationRecord::where('blood_group_id', 2)->get()->count();
        $total_A_nagative = DonationRecord::where('blood_group_id', 3)->get()->count();
        $total_B_positive = DonationRecord::where('blood_group_id', 4)->get()->count();
        $total_B_nagative = DonationRecord::where('blood_group_id', 5)->get()->count();
        $total_AB_positive = DonationRecord::where('blood_group_id', 6)->get()->count();
        $total_AB_nagative = DonationRecord::where('blood_group_id', 7)->get()->count();
        $total_O_positive = DonationRecord::where('blood_group_id', 8)->get()->count();
        $total_O_nagative = DonationRecord::where('blood_group_id', 9)->get()->count();

        $current_stats = collect(['total_A_positive'=> $total_A_positive,
        'total_A_nagative'=> $total_A_nagative,
        'total_donors'=> $total_donors,
        'total_male'=> $total_male,
        'total_female'=> $total_female,
        'total_B_positive'=> $total_B_positive,
        'total_B_nagative'=> $total_B_nagative,
        'total_AB_positive'=> $total_AB_positive,
        'total_AB_nagative'=> $total_AB_nagative,
        'total_O_positive'=> $total_O_positive,
        'total_O_nagative'=> $total_O_nagative]);

        return view("report.index", compact("current_stats", "bld_camp_tbl"));
    }
}
