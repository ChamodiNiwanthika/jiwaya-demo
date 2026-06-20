<?php

namespace App\Http\Controllers;

use App\Models\ElectronicHealthRecord;
use App\Models\User;
use App\Models\SystemAdmin;
use App\Models\BloodGroup;
use App\Models\Donor;
use App\Http\Requests\StoreElectronicHealthRecordRequest;
use App\Http\Requests\UpdateElectronicHealthRecordRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ElectronicHealthRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $ehr = (new ElectronicHealthRecord())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 5 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_ehr = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.system_admin_id");
        }

        $listdata = DB::table($ehr, " ehr")
        ->when(auth()->user()->user_role_id == 5 && !empty($user_ehr) , function ($q)use($user_ehr) {
            $q->where('ehr.system_admin_id', $user_ehr);
        })
        ->get();
        return view("ehr.index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(int $donor_id)
    {
        //
        $donor = (new Donor())->getTable();
        $bloodgroup = BloodGroup::all();
        $user = (new User())->getTable();
        $donor_rec = DB::table($user, "user")
        ->join($donor.' AS donor', 'donor.donor_id', 'user.relation_id')
        ->where('user.id', $donor_id)
        ->get()->first();

        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_system_admin_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.system_admin_id");

        return view("ehr.create", compact("donor_rec", "bloodgroup", "user_system_admin_id"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreElectronicHealthRecordRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreElectronicHealthRecordRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create
            $ehr = new ElectronicHealthRecord();
            $ehr->date = $request->get('date');
            $ehr->blood_pressure = $request->get('blood_pressure');
            $ehr->weight = $request->get('weight');
            $ehr->blood_density_status = $request->get('blood_density_status');
            $ehr->patient_examination_note = $request->get('patient_examination_note');
            $ehr->system_admin_id = $request->get('system_admin_id');
            $ehr->donor_id = $request->get('donor_id');
            $ehr->created_by = Auth::user()->id;
            $ehr->status = 1;
            $ehr->save();

            DB::commit();
            return redirect()->route("ehr.index")->with('success_msg', 'Successful!');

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
     * @param  \App\Models\ElectronicHealthRecord  $electronicHealthRecord
     * @return \Illuminate\Http\Response
     */
    public function show(ElectronicHealthRecord $electronicHealthRecord)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ElectronicHealthRecord  $electronicHealthRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(ElectronicHealthRecord $electronicHealthRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateElectronicHealthRecordRequest  $request
     * @param  \App\Models\ElectronicHealthRecord  $electronicHealthRecord
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateElectronicHealthRecordRequest $request, ElectronicHealthRecord $electronicHealthRecord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ElectronicHealthRecord  $electronicHealthRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(ElectronicHealthRecord $electronicHealthRecord)
    {
        //
    }
}
