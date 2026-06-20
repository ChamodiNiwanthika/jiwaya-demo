<?php

namespace App\Http\Controllers;

use App\Models\BloodCamp;
use App\Models\UserRole;
use App\Models\BloodBank;
use App\Models\Sponsor;
use App\Models\User;
use App\Models\Province;
use App\Models\District;
use App\Models\SystemAdmin;
use App\Http\Requests\StoreBloodCampRequest;
use App\Http\Requests\UpdateBloodCampRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class BloodCampController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $bloodcamp = (new BloodCamp())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $user = (new User())->getTable();
        if(auth()->user()->user_role_id == 2 || auth()->user()->user_role_id == 4){
            $sponsor = (new Sponsor())->getTable();
            $user_blood_camp = DB::table($user, " user")
            ->join($sponsor. ' as sponsor', 'user.relation_id', 'sponsor.sponsor_id')
            ->where('user.id', auth()->user()->id)
            ->pluck("sponsor.sponsor_id");
        }

        $listdata = DB::table($bloodcamp, " bloodcamp")
        ->join($province. ' as province', 'province.province_id', 'bloodcamp.province_id')
        ->join($district. ' as district', 'district.district_id', 'bloodcamp.district_id')
        ->join($sponsor. ' as sponsor', 'sponsor.sponsor_id', 'bloodcamp.sponsor_id')
        ->leftjoin($bloodbank.' AS ASBT', 'bloodcamp.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->when(auth()->user()->user_role_id == 2 && !empty($user_blood_camp) , function ($q)use($user_blood_camp) {
            $q->where('bloodcamp.sponsor_id', $user_blood_camp);
        })
        ->select('bloodcamp.*', 'province.*', 'district.*', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        return view("bloodcamp.index", compact("listdata"));
    }

    public function bnkindex()
    {
        $bloodcamp = (new BloodCamp())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
        }

        $listdata = DB::table($bloodcamp, " bloodcamp")
        ->join($bloodbank. ' as bloodbank', 'bloodbank.blood_bank_id', 'bloodcamp.blood_bank_id')
        ->join($province. ' as province', 'province.province_id', 'bloodcamp.province_id')
        ->join($district. ' as district', 'district.district_id', 'bloodcamp.district_id')
        ->when(auth()->user()->user_role_id == 3 && !empty($user_blood_bnk_id) , function ($q)use($user_blood_bnk_id) {
            $q->where('bloodcamp.blood_bank_id', $user_blood_bnk_id);
        })
        ->select('bloodcamp.*', 'province.*', 'district.*')
        ->get();
        return view("bloodcamp.bnkindex", compact("listdata"));
    }

    public function assign_index()
    {
        //
        $bloodcamp = (new BloodCamp())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
        }

        $listdata = DB::table($bloodcamp, " bloodcamp")
        ->join($bloodbank. ' as bloodbank', 'bloodbank.blood_bank_id', 'bloodcamp.assigned_bloodbank_id')
        ->join($province. ' as province', 'province.province_id', 'bloodcamp.province_id')
        ->join($district. ' as district', 'district.district_id', 'bloodcamp.district_id')
        ->leftjoin($bloodbank.' AS ASBT', 'bloodcamp.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->when(auth()->user()->user_role_id == 3 && !empty($user_blood_bnk_id) , function ($q)use($user_blood_bnk_id) {
            $q->where('bloodcamp.assigned_bloodbank_id', $user_blood_bnk_id);
        })
        ->select('bloodcamp.*', 'province.*', 'district.*', 'bloodbank.bank_name AS req_bloodbank', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        return view("bloodcamp.index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(int $sponsor_id)
    {
        //
        $sponsor = (new Sponsor())->getTable();
        $province = Province::whereNotIn('province_id', [1])->get();
        $district = District::whereNotIn('district_id', [1])->get();
        $user = (new User())->getTable();
        $sponsor_rec = DB::table($user, " user")
        ->join($sponsor.' AS sponsor', 'sponsor.sponsor_id', 'user.relation_id')
        ->where('user.id', $sponsor_id)
        ->get()->first();

        return view("bloodcamp.create", compact("sponsor_rec", "province", "district"));
    }

    public function bnkcreate()
    {
        //

        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_blood_bnk_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.blood_bank_id");
        $province = Province::whereNotIn('province_id', [1])->get();
        $district = District::whereNotIn('district_id', [1])->get();
        return view("bloodcamp.bnkcreate", compact("user_blood_bnk_id", "province", "district"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBloodCampRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBloodCampRequest $request)
    {
        //
        // dd($request);
        try{
            DB::beginTransaction();
            $bloodcamp = new BloodCamp();
            $bloodcamp->camp_name = $request->get('camp_name');
            $bloodcamp->date = $request->get('date');
            $bloodcamp->address = $request->get('address');
            $bloodcamp->start_time = $request->get('start_time');
            $bloodcamp->end_time = $request->get('end_time');
            $bloodcamp->province_id = $request->get('province');
            $bloodcamp->district_id = $request->get('district');
            $bloodcamp->sponsor_id = $request->get('sponsor_id');
            if($request->get('blood_bank_id') != 0){
                $bloodcamp->blood_bank_id = $request->get('blood_bank_id');;
            }
            $bloodcamp->created_by = Auth::user()->id;
            $bloodcamp->status = 0;
            $bloodcamp->save();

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
    public function show($camp_id)
    {
        //
        $bloodcamp = (new BloodCamp())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $bld_camp = DB::table($bloodcamp, "BCT")
        ->join($bloodbank.' AS bloodbank', 'bloodbank.blood_bank_id', 'bloodbank.blood_bank_id')
        ->join($province. ' as province', 'province.province_id', 'BCT.province_id')
        ->join($district. ' as district', 'district.district_id', 'BCT.district_id')
        ->where('BCT.camp_id', "=", $camp_id)
        ->get()->first();
        $bloodbank = BloodBank::all();
        return view("bloodcamp.show", compact("bld_camp", 'bloodbank', "province", "district"));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BloodCamp  $bloodCamp
     * @return \Illuminate\Http\Response
     */
    public function edit(BloodCamp $bloodCamp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBloodCampRequest  $request
     * @param  \App\Models\BloodCamp  $bloodCamp
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBloodCampRequest $request, BloodCamp $bloodCamp)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BloodCamp  $bloodCamp
     * @return \Illuminate\Http\Response
     */
    public function destroy(BloodCamp $bloodCamp)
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
        // dd($request);
        try{
            $bloodcamp = BloodCamp::find($request->camp_id);
            $bloodcamp->assigned_bloodbank_id = $request->get('bank_name');
            $bloodcamp->updated_by = Auth::user()->id;
            $bloodcamp->status = 1;
            $bloodcamp->save();
            DB::commit();
            return redirect()->route("bloodcamp.index", ["camp_id" => $request->camp_id])->with('success_msg', 'Assign updated.');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }


    public function update_status($camp_id, $status)
    {
        try
        {
            $bloodrequest = BloodCamp::find($camp_id);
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
