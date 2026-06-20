<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BloodBank;
use App\Models\BloodGroup;
use App\Models\Donor;
use App\Models\User;
use App\Models\SystemAdmin;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $appointment = (new Appointment())->getTable();
        $blood_bank = (new BloodBank())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 1 || auth()->user()->user_role_id == 4){
            $donor = (new Donor())->getTable();
            $user_appointment = DB::table($user_table, " USR")
            ->join($donor. ' as donor', 'USR.relation_id', 'donor.donor_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("donor.donor_id");
        }

        $listdata = DB::table($appointment, " appointment")
        ->join($blood_bank. ' as blood_bank', 'blood_bank.blood_bank_id', 'appointment.blood_bank_id')
        ->leftjoin($blood_bank.' AS ASBT', 'appointment.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->when(auth()->user()->user_role_id == 1 && !empty($user_appointment) , function ($q)use($user_appointment) {
            $q->where('appointment.donor_id', $user_appointment);
        })
        ->select('appointment.*', 'blood_bank.bank_name AS req_bloodbank', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        return view("appointment.index", compact("listdata"));

    }

    public function assign_index()
    {
        //
        $appointment = (new Appointment())->getTable();
        $bloodbank = (new BloodBank())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 3 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_blood_bnk_id = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.blood_bank_id");
        }

        $listdata = DB::table($appointment, " appointment")
        ->join($bloodbank. ' as bloodbank', 'bloodbank.blood_bank_id', 'appointment.blood_bank_id')
        ->leftjoin($bloodbank.' AS ASBT', 'appointment.assigned_bloodbank_id', 'ASBT.blood_bank_id')
        ->when(auth()->user()->user_role_id == 3 && !empty($user_blood_bnk_id) , function ($q)use($user_blood_bnk_id) {
            $q->where('appointment.assigned_bloodbank_id', $user_blood_bnk_id);
        })
        ->select('appointment.*', 'bloodbank.bank_name AS req_bloodbank', 'ASBT.bank_name AS assign_bloodbank')
        ->get();
        return view("appointment.index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(int $donor_id)
    {
        //
        $bld_bnk_tbl = BloodBank::all();

        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $donor_rec = DB::table($user, "user")
        ->join($donor.' AS donor', 'donor.donor_id', 'user.relation_id')
        ->where('user.id', $donor_id)
        ->get()->first();

        return view("appointment.create", compact("bld_bnk_tbl", "donor_rec"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAppointmentRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAppointmentRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            $appointment = new Appointment();
            $appointment->blood_bank_id = $request->get('bank_name');
            $appointment->date = $request->get('date');
            $appointment->time = $request->get('time');
          //  $appointment->donor_id = Auth::user()->relation_id;
            $appointment->donor_id = $request->get('donor_id');
            $appointment->created_by = Auth::user()->id;
            $appointment->status = 0;
            $appointment->save();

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
    public function show($appointment_id)
    {
        //
        $appointment_tbl = (new Appointment())->getTable();
        $bld_bnk_tbl = (new BloodBank())->getTable();
        $bld_appointment = DB::table($appointment_tbl, "BAT")
        ->join($bld_bnk_tbl.' AS BBT', 'BAT.blood_bank_id', 'BBT.blood_bank_id')
        ->where('BAT.appointment_id', "=", $appointment_id)
        ->get()->first();
        $bld_bnk_tbl = BloodBank::all();
        return view("appointment.show", compact("bld_appointment", "bld_bnk_tbl"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAppointmentRequest  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Appointment $appointment)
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
            $appointment = Appointment::find($request->appointment_id);
            $appointment->assigned_bloodbank_id = $request->get('bank_name');
            $appointment->updated_by = Auth::user()->id;
            $appointment->status = 1;
            $appointment->save();
            DB::commit();
            return redirect()->route("appointment.index", ["appointment_id" => $request->appointment_id])->with('success_msg', 'Assign updated.');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    public function update_status($appointment_id, $status)
    {
        try
        {
            $appointment = Appointment::find($appointment_id);
            $appointment->status = $status;
            $appointment->save();
            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }
}
