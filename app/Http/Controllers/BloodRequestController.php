<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\BloodGroup;
use App\Models\BloodBank;
use App\Models\SystemAdmin;
use App\Models\User;
use App\Http\Requests\StoreBloodRequestRequest;
use App\Http\Requests\UpdateBloodRequestRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BloodRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $bloodrequest = (new BloodRequest())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $user_table = (new User())->getTable();
        $bloodgroup = (new BloodGroup())->getTable();
        if(auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
        }

        $listdata = DB::table($bloodrequest, " bloodrequest")
        ->join($bloodbank. ' as bloodbank', 'bloodbank.blood_bank_id', 'bloodrequest.blood_bank_id')
        ->leftjoin($bloodbank.' AS ASBT', 'bloodrequest.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->join($bloodgroup. ' as bloodgroup', 'bloodgroup.blood_group_id', 'bloodrequest.blood_group_id')
        ->when(auth()->user()->user_role_id == 3 && !empty($user_blood_bnk_id) , function ($q)use($user_blood_bnk_id) {
            $q->where('bloodrequest.blood_bank_id', $user_blood_bnk_id);
        })
        ->select('bloodrequest.*', 'bloodgroup.*', 'bloodbank.bank_name AS req_bloodbank', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        $showbtn=false;
        return view("bloodrequest.index", compact("listdata", "showbtn"));
    }

    public function assign_index()
    {
        //
        $bloodrequest = (new BloodRequest())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $user_table = (new User())->getTable();
        $bloodgroup = (new BloodGroup())->getTable();
        if(auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
        }

        $listdata = DB::table($bloodrequest, " bloodrequest")
        ->join($bloodbank. ' as bloodbank', 'bloodbank.blood_bank_id', 'bloodrequest.blood_bank_id')
        ->leftjoin($bloodbank.' AS ASBT', 'bloodrequest.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->join($bloodgroup. ' as bloodgroup', 'bloodgroup.blood_group_id', 'bloodrequest.blood_group_id')
        ->when(auth()->user()->user_role_id == 3 && !empty($user_blood_bnk_id) , function ($q)use($user_blood_bnk_id) {
            $q->where('bloodrequest.assigned_bloodbank_id', $user_blood_bnk_id);
        })
        ->select('bloodrequest.*', 'bloodgroup.*', 'bloodbank.bank_name AS req_bloodbank', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        $showbtn=true;
        return view("bloodrequest.index", compact("listdata", "showbtn"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $bloodgroup = BloodGroup::all();
        $blood_banks = BloodBank::all();
        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_blood_bnk_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.blood_bank_id");

        return view("bloodrequest.create", compact("bloodgroup", "blood_banks", "user_blood_bnk_id"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBloodRequestRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBloodRequestRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create
            $bloodrequest = new BloodRequest();
            $bloodrequest->blood_group_id = $request->get('blood_type');
            $bloodrequest->request_date = $request->get('request_date');
            $bloodrequest->quantity = $request->get('quantity');
            $bloodrequest->blood_bank_id = $request->get('blood_bank_id');
            $bloodrequest->created_by = Auth::user()->id;
            $bloodrequest->status = 0;
            $bloodrequest->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Successful!');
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($blood_request_id)
    {
        //
        $bloodrequest_tbl = (new BloodRequest())->getTable();
        $bld_grp_tbl = (new BloodGroup())->getTable();
        $bld_bnk_tbl = (new BloodBank())->getTable();
        $bld_req = DB::table($bloodrequest_tbl, "BRT")
        ->join($bld_grp_tbl.' AS BIG', 'BRT.blood_group_id', 'BIG.blood_group_id')
        ->join($bld_bnk_tbl.' AS BBT', 'BRT.blood_bank_id', 'BBT.blood_bank_id')
        ->where('BRT.blood_request_id', "=", $blood_request_id)
        ->get()->first();
        $bld_bnk_list = BloodBank::whereNotIn('blood_bank_id', [$bld_req->blood_bank_id])->get();

        return view("bloodrequest.show", compact("bld_req", 'bld_bnk_list'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BloodRequest  $bloodRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(BloodRequest $bloodRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBloodRequestRequest $request, $blood_request_id)
    {
        //

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BloodRequest  $bloodRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(BloodRequest $bloodRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function assign_bnk(Request $request)
    {
        //
        try{
            $bloodrequest = BloodRequest::find($request->blood_request_id);
            $bloodrequest->assigned_bloodbank_id = $request->get('bank_name');
            $bloodrequest->updated_by = Auth::user()->id;
            $bloodrequest->status = 1;
            $bloodrequest->save();
            DB::commit();
            return redirect()->route("bloodrequest.index", ["blood_request_id" => $request->blood_request_id])->with('success_msg', 'Assign updated.');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    public function update_status($blood_request_id, $status)
    {
        try
        {
            $bloodrequest = BloodRequest::find($blood_request_id);
            $bloodrequest->status = $status;
            $bloodrequest->save();
            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }
}
