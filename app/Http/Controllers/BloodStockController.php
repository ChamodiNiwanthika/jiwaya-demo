<?php

namespace App\Http\Controllers;

use App\Models\BloodStock;
use App\Models\BloodOutStock;
use App\Models\BloodBank;
use App\Models\User;
use App\Models\SystemAdmin;
use App\Http\Requests\StoreBloodStockRequest;
use App\Http\Requests\UpdateBloodStockRequest;
use Illuminate\Support\Facades\DB;

class BloodStockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bld_bnk_tbl = BloodBank::all();
        $bloodbank = (new BloodBank())->getTable();
        $bloodstock = (new BloodStock())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 3){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
            $total_A_positive = BloodStock::where('blood_group_id', 2)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_A_positive = BloodOutStock::where('blood_group_id', 2)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_A_nagative = BloodStock::where('blood_group_id', 3)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_A_nagative = BloodOutStock::where('blood_group_id', 3)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_B_positive = BloodStock::where('blood_group_id', 4)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_B_positive = BloodOutStock::where('blood_group_id', 4)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_B_nagative = BloodStock::where('blood_group_id', 5)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_B_nagative = BloodOutStock::where('blood_group_id', 5)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_AB_positive = BloodStock::where('blood_group_id', 6)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_AB_positive = BloodOutStock::where('blood_group_id', 6)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_AB_nagative = BloodStock::where('blood_group_id', 7)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_AB_nagative = BloodOutStock::where('blood_group_id', 7)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_O_positive = BloodStock::where('blood_group_id', 8)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_O_positive = BloodOutStock::where('blood_group_id', 8)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
            $total_O_nagative = BloodStock::where('blood_group_id', 9)->where('blood_bank_id', $user_blood_bnk_id)->get()->count()-$total_O_nagative = BloodOutStock::where('blood_group_id', 9)->where('blood_bank_id', $user_blood_bnk_id)->get()->count();
        }
        elseif(auth()->user()->user_role_id == 4)
        {
            $total_A_positive = BloodStock::where('blood_group_id', 2)->get()->count()- BloodOutStock::where('blood_group_id', 2)->get()->count();
            $total_A_nagative = BloodStock::where('blood_group_id', 3)->get()->count()- BloodOutStock::where('blood_group_id', 3)->get()->count();
            $total_B_positive = BloodStock::where('blood_group_id', 4)->get()->count()- BloodOutStock::where('blood_group_id', 4)->get()->count();
            $total_B_nagative = BloodStock::where('blood_group_id', 5)->get()->count()- BloodOutStock::where('blood_group_id', 5)->get()->count();
            $total_AB_positive = BloodStock::where('blood_group_id', 6)->get()->count()- BloodOutStock::where('blood_group_id', 6)->get()->count();
            $total_AB_nagative = BloodStock::where('blood_group_id', 7)->get()->count()- BloodOutStock::where('blood_group_id', 7)->get()->count();
            $total_O_positive = BloodStock::where('blood_group_id', 8)->get()->count()- BloodOutStock::where('blood_group_id', 8)->get()->count();
            $total_O_nagative = BloodStock::where('blood_group_id', 9)->get()->count()- BloodOutStock::where('blood_group_id', 9)->get()->count();
        }

        $current_stats = collect(['total_A_positive'=> $total_A_positive,
        'total_A_nagative'=> $total_A_nagative,
        'total_B_positive'=> $total_B_positive,
        'total_B_nagative'=> $total_B_nagative,
        'total_AB_positive'=> $total_AB_positive,
        'total_AB_nagative'=> $total_AB_nagative,
        'total_O_positive'=> $total_O_positive,
        'total_O_nagative'=> $total_O_nagative]);

        return view("bloodstock.index", compact("current_stats", "bld_bnk_tbl"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBloodStockRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBloodStockRequest $request)
    {
        //

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BloodStock  $bloodStock
     * @return \Illuminate\Http\Response
     */
    public function show(BloodStock $bloodStock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BloodStock  $bloodStock
     * @return \Illuminate\Http\Response
     */
    public function edit(BloodStock $bloodStock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBloodStockRequest  $request
     * @param  \App\Models\BloodStock  $bloodStock
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBloodStockRequest $request, BloodStock $bloodStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BloodStock  $bloodStock
     * @return \Illuminate\Http\Response
     */
    public function destroy(BloodStock $bloodStock)
    {
        //
    }
}
