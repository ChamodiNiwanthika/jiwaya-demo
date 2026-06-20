<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\BloodStock;
use App\Models\BloodOutStock;
use App\Models\DonationRecord;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    //
    public function district_by_province(Request $request)
    {

        $listdata = array();
        if(!empty($request->province_id)){
            $listdata = District::select(["district_id","province_id","district"])->where("province_id", "like", $request->province_id)->get();
        }
        return response()->json($listdata);
    }

    public function blood_count_by_bld_bnk(Request $request)
    {
        $current_stats = array();
        if($request->blood_bank_id == 0){
            $total_A_positive = BloodStock::where('blood_group_id', 2)->get()->count()- BloodOutStock::where('blood_group_id', 2)->get()->count();
            $total_A_nagative = BloodStock::where('blood_group_id', 3)->get()->count()- BloodOutStock::where('blood_group_id', 3)->get()->count();
            $total_B_positive = BloodStock::where('blood_group_id', 4)->get()->count()- BloodOutStock::where('blood_group_id', 4)->get()->count();
            $total_B_nagative = BloodStock::where('blood_group_id', 5)->get()->count()- BloodOutStock::where('blood_group_id', 5)->get()->count();
            $total_AB_positive = BloodStock::where('blood_group_id', 6)->get()->count()- BloodOutStock::where('blood_group_id', 6)->get()->count();
            $total_AB_nagative = BloodStock::where('blood_group_id', 7)->get()->count()- BloodOutStock::where('blood_group_id', 7)->get()->count();
            $total_O_positive = BloodStock::where('blood_group_id', 8)->get()->count()- BloodOutStock::where('blood_group_id', 8)->get()->count();
            $total_O_nagative = BloodStock::where('blood_group_id', 9)->get()->count()- BloodOutStock::where('blood_group_id', 9)->get()->count();
        }
        else
        {
            $total_A_positive = BloodStock::where('blood_group_id', 2)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 2)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_A_nagative = BloodStock::where('blood_group_id', 3)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 3)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_B_positive = BloodStock::where('blood_group_id', 4)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 4)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_B_nagative = BloodStock::where('blood_group_id', 5)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 5)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_AB_positive = BloodStock::where('blood_group_id', 6)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 6)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_AB_nagative = BloodStock::where('blood_group_id', 7)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 7)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_O_positive = BloodStock::where('blood_group_id', 8)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 8)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
            $total_O_nagative = BloodStock::where('blood_group_id', 9)->where('blood_bank_id', $request->blood_bank_id)->get()->count()- BloodOutStock::where('blood_group_id', 9)->where('blood_bank_id', $request->blood_bank_id)->get()->count();
        }
        $current_stats = collect(['total_A_positive'=> $total_A_positive,
        'total_A_nagative'=> $total_A_nagative,
        'total_B_positive'=> $total_B_positive,
        'total_B_nagative'=> $total_B_nagative,
        'total_AB_positive'=> $total_AB_positive,
        'total_AB_nagative'=> $total_AB_nagative,
        'total_O_positive'=> $total_O_positive,
        'total_O_nagative'=> $total_O_nagative]);

        return response()->json($current_stats);
    }


    public function blood_count_by_bld_stock(Request $request)
    {
        $current_stats = array();
        if(!empty($request->camp_id == 0)){
            $total_donors = DonationRecord::where('status', 1)->where('camp_id', $request->camp_id)->get()->count();
            $total_male = DonationRecord::where('gender', 'Male')->where('camp_id', $request->camp_id)->get()->count();
            $total_female = DonationRecord::where('gender', 'Female')->where('camp_id', $request->camp_id)->get()->count();
            $total_A_positive = DonationRecord::where('blood_group_id', 2)->where('camp_id', $request->camp_id)->get()->count();
            $total_A_nagative = DonationRecord::where('blood_group_id', 3)->where('camp_id', $request->camp_id)->get()->count();
            $total_B_positive = DonationRecord::where('blood_group_id', 4)->where('camp_id', $request->camp_id)->get()->count();
            $total_B_nagative = DonationRecord::where('blood_group_id', 5)->where('camp_id', $request->camp_id)->get()->count();
            $total_AB_positive = DonationRecord::where('blood_group_id', 6)->where('camp_id', $request->camp_id)->get()->count();
            $total_AB_nagative = DonationRecord::where('blood_group_id', 7)->where('camp_id', $request->camp_id)->get()->count();
            $total_O_positive = DonationRecord::where('blood_group_id', 8)->where('camp_id', $request->camp_id)->get()->count();
            $total_O_nagative = DonationRecord::where('blood_group_id', 9)->where('camp_id', $request->camp_id)->get()->count();
        }
        else
        {
            $total_donors = DonationRecord::where('status', 1)->where('camp_id', $request->camp_id)->get()->count();
            $total_male = DonationRecord::where('gender', 'Male')->where('camp_id', $request->camp_id)->get()->count();
            $total_female = DonationRecord::where('gender', 'Female')->where('camp_id', $request->camp_id)->get()->count();
            $total_A_positive = DonationRecord::where('blood_group_id', 2)->where('camp_id', $request->camp_id)->get()->count();
            $total_A_nagative = DonationRecord::where('blood_group_id', 3)->where('camp_id', $request->camp_id)->get()->count();
            $total_B_positive = DonationRecord::where('blood_group_id', 4)->where('camp_id', $request->camp_id)->get()->count();
            $total_B_nagative = DonationRecord::where('blood_group_id', 5)->where('camp_id', $request->camp_id)->get()->count();
            $total_AB_positive = DonationRecord::where('blood_group_id', 6)->where('camp_id', $request->camp_id)->get()->count();
            $total_AB_nagative = DonationRecord::where('blood_group_id', 7)->where('camp_id', $request->camp_id)->get()->count();
            $total_O_positive = DonationRecord::where('blood_group_id', 8)->where('camp_id', $request->camp_id)->get()->count();
            $total_O_nagative = DonationRecord::where('blood_group_id', 9)->where('camp_id', $request->camp_id)->get()->count();

        }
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

        return response()->json($current_stats);
    }
}
