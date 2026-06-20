<?php

namespace App\Http\Controllers;

use App\Models\BloodBank;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreBloodBankRequest;
use App\Http\Requests\UpdateBloodBankRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class BloodBankController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $bloodbank = (new BloodBank())->getTable();
        $hospital = (new Hospital())->getTable();
        $listdata = DB::table($bloodbank, "bloodbank")
        ->join($hospital. ' as hospital', 'hospital.hospital_id', 'bloodbank.hospital_id')
        ->get();
        return view("bloodbank.index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
       $hospitals = Hospital::all();
       return view("bloodbank.create", compact("hospitals"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBloodBankRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBloodBankRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create blood bank
            $bloodbank = new BloodBank();
            $bloodbank->bank_name = $request->get('bank_name');
            $bloodbank->contact_number = $request->get('contact_number');
            $bloodbank->email = $request->get('email');
            $bloodbank->address = $request->get('address');
            $bloodbank->hospital_id = $request->get('hospital_name');
            $bloodbank->created_by = Auth::user()->id;
            $bloodbank->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Registration Successfully!');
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
     * @param  \App\Models\BloodBank  $bloodBank
     * @return \Illuminate\Http\Response
     */
    public function show(BloodBank $bloodBank)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BloodBank  $bloodBank
     * @return \Illuminate\Http\Response
     */
    public function edit(BloodBank $bloodBank)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBloodBankRequest  $request
     * @param  \App\Models\BloodBank  $bloodBank
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBloodBankRequest $request, BloodBank $bloodBank)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BloodBank  $bloodBank
     * @return \Illuminate\Http\Response
     */
    public function destroy(BloodBank $bloodBank)
    {
        //
    }
}
