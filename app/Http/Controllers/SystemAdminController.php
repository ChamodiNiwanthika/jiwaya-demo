<?php

namespace App\Http\Controllers;

use App\Mail\RegisterMail;
use App\Models\SystemAdmin;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserRole;
use App\Models\BloodBank;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreSystemAdminRequest;
use App\Http\Requests\UpdateSystemAdminRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class SystemAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, "user")
        ->join($admin. ' as admin', 'admin.system_admin_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->where('user.is_active', 1)
        ->where('user.user_role_id', '!=', 1)->where('user.user_role_id', '!=', 2)
        ->get();
        return view("admin.index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $user_roles = UserRole::all();
        $blood_banks = BloodBank::all();
        return view("admin.create", compact("user_roles", "blood_banks"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSystemAdminRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSystemAdminRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create admin
            $admin = new SystemAdmin();
            $admin->name = $request->get('name');
            $admin->contact_number = $request->get('contact_number');
            $admin->email = $request->get('email');
            $admin->user_role_id = $request->get('user_role');
            if($request->get('bank_name') != 0){
                $admin->blood_bank_id = $request->get('bank_name');
            }
            $admin->created_by = Auth::user()->id;
            $admin->is_active = 1;
            $admin->save();

            //Create user
            $generated_password = Str::random(12);

            $user = new User();
            $user->name  = $request->get('name');
            $user->email  = $request->get('email');
            $user->contact_number = $request->get('contact_number');
            $user->user_role_id = $request->get('user_role');
            $user->password = Hash::make($generated_password);
            $user->relation_id = $admin->system_admin_id;
            $user->is_active = 1;
            $user->save();

            DB::commit();
            Mail::to($user->email)->send(new RegisterMail($user->email, $generated_password));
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
     * @param  \App\Models\SystemAdmin  $systemAdmin
     * @return \Illuminate\Http\Response
     */
    public function show(SystemAdmin $systemAdmin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function edit(int $system_admin_id)
    {
        //
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();
        $admin = DB::table($user, " user")
        ->join($admin.' AS admin', 'admin.system_admin_id', 'user.relation_id')
        ->where('user.id', $system_admin_id)
        ->get()->first();

        return view("admin.edit", compact("admin"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSystemAdminRequest $request
     * @param  \App\Models\SystemAdmin $systemAdmin
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSystemAdminRequest $request, $system_admin_id)
    {
        //
        try{
            //Update User Details
            DB::beginTransaction();
            $user = User::find($system_admin_id);
            $user->name = $request->get('name');
            $user->email = $request->get('email');
            $user->contact_number = $request->get('contact_number');
            $user->updated_by = $system_admin_id;
            $user->save();

            //Update details
            $admin = SystemAdmin::find($user->relation_id);
            $admin->name = $request->get('name');
            $admin->contact_number = $request->get('contact_number');
            $admin->email = $request->get('email');
            $admin->save();
            DB::commit();

            return redirect()->back()->with('success_msg', 'Update Successfully!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SystemAdmin $systemAdmin
     * @return \Illuminate\Http\Response
     */
    public function destroy(SystemAdmin $systemAdmin)
    {
        //
    }

    public function inactive()
    {
        //Return Inactive Admins
        $admin = (new SystemAdmin())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, "user")
        ->join($admin. ' as admin', 'admin.system_admin_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->where('user.is_active', 2)
        ->where('user.user_role_id', '!=', 1)->where('user.user_role_id', '!=', 2)
        ->get();
        return view("admin.index", compact("listdata"));
    }

    public function update_status($system_admin_id, $status)
    {
        try
        {
            $user = User::find($system_admin_id);
            $admin = SystemAdmin::find($user->relation_id);
            $user->is_active = $status;
            $user->save();

            $admin->is_active = $status;
            $admin->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

}
