<?php

namespace App\Http\Controllers;

use App\Models\DonationRecord;
use App\Models\BloodStock;
use App\Models\ElectronicHealthRecord;
use App\Models\User;
use App\Models\Donor;
use App\Models\SystemAdmin;
use App\Models\BloodGroup;
use App\Models\BloodBank;
use App\Models\BloodCamp;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreDonationRecordRequest;
use App\Http\Requests\UpdateDonationRecordRequest;
use Illuminate\Support\Facades\Auth;

class DonationRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $donationrecord = (new DonationRecord())->getTable();
        $bloodcamp = (new BloodCamp())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 5 || auth()->user()->user_role_id == 4){
            $admin_table = (new SystemAdmin())->getTable();
            $user_donation = DB::table($user_table, " USR")
            ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("ADM.system_admin_id");
        }

        $listdata = DB::table($donationrecord, "donationrecord")
        ->leftJoin($bloodcamp. ' as bloodcamp', 'donationrecord.camp_id', 'bloodcamp.camp_id')
        ->when(auth()->user()->user_role_id == 5 && !empty($user_donation) , function ($q)use($user_donation) {
            $q->where('donationrecord.system_admin_id', $user_donation);
        })
        ->select('donationrecord.date', 'donationrecord.time', 'donationrecord.ehr_id', 'donationrecord.camp_id', 'bloodcamp.camp_name', 'donationrecord.donation_record_id')
        ->get();
        return view("donationrecord.index", compact("listdata", "bloodcamp"));
    }

    public function donor_index()
    {
        //
        $donationrecord = (new DonationRecord())->getTable();
        $bloodcamp = (new BloodCamp())->getTable();
        $user_table = (new User())->getTable();
        if(auth()->user()->user_role_id == 1 || auth()->user()->user_role_id == 4){
            $donor = (new Donor())->getTable();
            $user_donation = DB::table($user_table, " USR")
            ->join($donor. ' as donor', 'USR.relation_id', 'donor.donor_id')
            ->where('USR.id', auth()->user()->id)
            ->pluck("donor.donor_id");
        }

        $listdata = DB::table($donationrecord, " donationrecord")
        ->leftJoin($bloodcamp. ' as bloodcamp', 'donationrecord.camp_id', 'bloodcamp.camp_id')
        ->when(auth()->user()->user_role_id == 1 && !empty($user_donation) , function ($q)use($user_donation) {
            $q->where('donationrecord.donor_id', $user_donation);
        })
        ->select('donationrecord.date', 'donationrecord.time', 'donationrecord.ehr_id', 'donationrecord.camp_id', 'bloodcamp.camp_name', 'donationrecord.donation_record_id')

        ->get();
        return view("donationrecord.index", compact("listdata", "bloodcamp"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(int $donor_id, int $ehr_id, $date, int $system_admin_id)
    {
        $bld_bnk_tbl = BloodBank::all();
        $bld_camp_tbl = BloodCamp::where('status', [2])->get();
        $bld_grp_tbl = (new BloodGroup())->getTable();

        $donor = (new Donor())->getTable();
        $donor_rec = DB::table($donor, "donor")
        ->join($bld_grp_tbl.' AS BIG', 'BIG.blood_group_id', 'donor.blood_group_id')
        ->where('donor.donor_id', "=", $donor_id)
        ->get()->first();

        return view("donationrecord.create", compact("donor_rec", "bld_bnk_tbl", "bld_camp_tbl", "bld_grp_tbl", "ehr_id", "date", "system_admin_id"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreDonationRecordRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDonationRecordRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            $donationrecord = new DonationRecord();
            $donationrecord->date = $request->get('date');
            $donationrecord->time = $request->get('time');
            $donationrecord->donor_id = $request->get('donor_id');
            $donationrecord->ehr_id = $request->get('ehr_id');
            $donationrecord->gender = $request->get('gender_id');
            $donationrecord->blood_group_id = $request->get('blood_group_id');
            $donationrecord->blood_bank_id = $request->get('bank_name');
            if($request->get('camp_name') != 0){
                $donationrecord->camp_id = $request->get('camp_name');
            }
            $donationrecord->system_admin_id = $request->get('system_admin_id');
            $donationrecord->created_by = Auth::user()->id;
            $donationrecord->save();

            $bloodstock = new BloodStock();
            $bloodstock->date = $request->get('date');
            $bloodstock->blood_group_id = $request->get('blood_group_id');
            $bloodstock->blood_bank_id = $request->get('bank_name');
            $bloodstock->created_by = Auth::user()->id;
            $bloodstock->save();

            DB::commit();
            return redirect()->route("donationrecord.index")->with('success_msg', 'Successful!');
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
    public function show($ehr_id)
    {
        $bld_bnk_tbl = BloodBank::all();
        $bld_camp_tbl = BloodCamp::all();
        $bld_grp_tbl = (new BloodGroup())->getTable();

        $donor = (new Donor())->getTable();
        $ehr = (new ElectronicHealthRecord())->getTable();
        $ehr_rec = DB::table($ehr, "ehr")
        ->join($donor. ' as donor', 'donor.donor_id', 'ehr.donor_id')
        ->join($bld_grp_tbl.' AS BIG', 'BIG.blood_group_id', 'donor.blood_group_id')
        ->where('ehr.ehr_id', "=", $ehr_id)
        ->get()->first();
        return view("donationrecord.show", compact("ehr_rec", "ehr", "bld_bnk_tbl", "bld_camp_tbl", "bld_grp_tbl"));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function certificate_show($donation_record_id)
    {
        $donor = (new Donor())->getTable();
        $donationRecord = (new DonationRecord())->getTable();
        $certificate_rec = DB::table($donationRecord, "donationRecord")
        ->join($donor. ' as donor', 'donor.donor_id', 'donationRecord.donor_id')
        ->where('donationRecord.donation_record_id', "=", $donation_record_id)
        ->get()->first();

        return view("donationcertificate.certificateshow", compact("certificate_rec", "donor"));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DonationRecord  $donationRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(DonationRecord $donationRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDonationRecordRequest  $request
     * @param  \App\Models\DonationRecord  $donationRecord
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDonationRecordRequest $request, DonationRecord $donationRecord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\DonationRecord  $donationRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(DonationRecord $donationRecord)
    {
        //
    }
}
