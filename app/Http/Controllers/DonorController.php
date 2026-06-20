<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\UserRole;
use App\Models\User;
use App\Models\district;
use App\Models\Province;
use App\Models\BloodGroup;
use App\Models\SystemAdmin;
use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $bloodgroup = (new BloodGroup())->getTable();
        $listdata = DB::table($user, "user")
        ->join($donor. ' as donor', 'donor.donor_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->join($province. ' as province', 'province.province_id', 'donor.province_id')
        ->join($district. ' as district', 'district.district_id', 'donor.district_id')
        ->join($bloodgroup. ' as bloodgroup', 'bloodgroup.blood_group_id', 'donor.blood_group_id')
        ->where('user.is_active', 1)
        ->where('user.user_role_id', 1)
        ->get();
        return view("donor.index", compact("listdata"));
    }

    public function inactive()
    {
        //
        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $bloodgroup = (new BloodGroup())->getTable();
        $listdata = DB::table($user, "user")
        ->join($donor. ' as donor', 'donor.donor_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->join($province. ' as province', 'province.province_id', 'donor.province_id')
        ->join($district. ' as district', 'district.district_id', 'donor.district_id')
        ->join($bloodgroup. ' as bloodgroup', 'bloodgroup.blood_group_id', 'donor.blood_group_id')
        ->where('user.is_active', 0)
        ->orwhere('user.is_active', 2)
        ->where('user.user_role_id', 1)
        ->get();
        return view("donor.index", compact("listdata"));

    }

    public function conditions()
    {
        //
        return view("donor.conditions");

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
     * @param  \App\Http\Requests\StoreDonorRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDonorRequest $request)
    {
        //

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Donor  $donor
     * @return \Illuminate\Http\Response
     */
    public function show(Donor $donor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function edit(int $donor_id)
    {
        //
        //dd($donor_id);
        $bloodgroup = BloodGroup::all();
        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $donor = DB::table($user, "user")
        ->join($donor.' AS donor', 'donor.donor_id', 'user.relation_id')
        ->join($province. ' as province', 'province.province_id', 'donor.province_id')
        ->join($district. ' as district', 'district.district_id', 'donor.district_id')
        ->where('user.id', $donor_id)
        ->get()->first();

        $province = Province::whereNotIn('province_id', [1])->get();

        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_system_admin_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.system_admin_id");

        return view("donor.edit", compact("donor", "province", "district", "bloodgroup", "user_system_admin_id"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateDonorRequest  $request
     * @param  int  $donor_id
     * @param  \App\Models\Donor  $donor
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDonorRequest $request, $donor_id)
    {
        //
        //dd($request);
        try{
            //Update User Details
            DB::beginTransaction();
            $user = User::find($donor_id);
            $user->name  = $request->get('name');
            $user->email  = $request->get('email');
            $user->contact_number = $request->get('contact_number');
            $user->save();

            //Update donor details
            $donor = Donor::find($user->relation_id);
            $donor->name = $request->get('name');
            $donor->contact_number = $request->get('contact_number');
            $donor->email = $request->get('email');
            $donor->address = $request->get('address');
            $donor->province_id = $request->get("province");
            $donor->district_id = $request->get("district");

            $donor->save();
            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');

        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function editgroup(int $donor_id)
    {
        //
        $bloodgroup = BloodGroup::all();
        $donor = (new Donor())->getTable();
        $user = (new User())->getTable();
        $donor = DB::table($user, "user")
        ->join($donor.' AS donor', 'donor.donor_id', 'user.relation_id')
        ->where('user.id', $donor_id)
        ->get()->first();

        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_system_admin_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.system_admin_id");

        return view("donor.editgroup", compact("donor", "bloodgroup", "user_system_admin_id"));
    }

    /**
     * Store the incoming blog post.
     *
     * @param  Request  $request
     * @return Response
     */
    public function updategroup(Request $request, $donor_id)
    {
        $this->validate($request, [
            'blood_type' => ['required', 'max:15'],
        ]);

        try{
            DB::beginTransaction();
            $user = User::find($donor_id);
            $donor = Donor::find($user->relation_id);
            $donor->blood_group_id = $request->get('blood_type');
            $donor->updated_by = $request->get('system_admin_id');
            $donor->save();
            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');

        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Donor  $donor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Donor $donor)
    {
        //
    }

    public function update_status($donor_id, $status)
    {
        try
        {
            $user = User::find($donor_id);
            $donor = Donor::find($user->relation_id);
            $user->is_active = $status;
            $user->save();

            $donor->is_active = $status;
            $donor->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }
}
