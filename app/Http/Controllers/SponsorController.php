<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreSponsorRequest;
use App\Http\Requests\UpdateSponsorRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class SponsorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $sponsor = (new Sponsor())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, "user")
        ->join($sponsor. ' as sponsor', 'sponsor.sponsor_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->where('user.is_active', 1)
        ->where('user.user_role_id', 2)
        ->get();
        return view("sponsor.index", compact("listdata"));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view("sponsor.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSponsorRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSponsorRequest $request)
    {
        //

        try{
            DB::beginTransaction();
            //create sponsor
            $sponsor = new Sponsor();
            $sponsor->name = $request->get('name');
            $sponsor->contact_number = $request->get('contact_number');
            $sponsor->email = $request->get('email');
            $sponsor->is_active = 0;
            $sponsor->save();

            $user = new User();
            $user->name  = $request->get('name');
            $user->email  = $request->get('email');
            $user->contact_number = $request->get('contact_number');
            $user->password  = Hash::make($request->get('password'));
            $user->user_role_id = $request->get('user_role');
            $user->relation_id = $sponsor->sponsor_id;
            $user->user_role_id  = 2;
            $user->is_active = 0;

            $user->save();
            DB::commit();
            return redirect()->route("login")->with('success_msg', 'Registration Successful!');

        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    public function inactive()
    {
        //Return Inactive
        $sponsor = (new Sponsor())->getTable();
        $user = (new User())->getTable();
        $user_role = (new UserRole())->getTable();
        $listdata = DB::table($user, "user")
        ->join($sponsor. ' as sponsor', 'sponsor.sponsor_id', 'user.relation_id')
        ->join($user_role.' as user_role', 'user_role.user_role_id', 'user.user_role_id')
        ->where('user.is_active', 0)
        ->orwhere('user.is_active', 2)
        ->where('user.user_role_id', 2)
        ->get();
        return view("sponsor.index", compact("listdata"));
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function show(Sponsor $sponsor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function edit(int $sponsor_id)
    {
        //
        $sponsor = (new Sponsor())->getTable();
        $user = (new User())->getTable();
        $sponsor = DB::table($user, " user")
        ->join($sponsor.' AS sponsor', 'sponsor.sponsor_id', 'user.relation_id')
        ->where('user.id', $sponsor_id)
        ->get()->first();

        return view("sponsor.edit", compact("sponsor"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSponsorRequest  $request
     * @param  \App\Models\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSponsorRequest $request, $sponsor_id)
    {
        //
        try{
            //Update User Details
            DB::beginTransaction();
            $user = User::find($sponsor_id);
            $user->name  = $request->get('name');
            $user->email  = $request->get('email');
            $user->contact_number = $request->get('contact_number');
            $user->updated_by = $sponsor_id;
            $user->save();

            //Update donor details
            $sponsor = Sponsor::find($user->relation_id);
            $sponsor->name = $request->get('name');
            $sponsor->contact_number = $request->get('contact_number');
            $sponsor->email = $request->get('email');

            $sponsor->save();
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
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Sponsor  $sponsor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sponsor $sponsor)
    {
        //
    }

    public function update_status($sponsor_id, $status)
    {
        try
        {
            $user = User::find($sponsor_id);
            $sponsor = Sponsor::find($user->relation_id);
            $user->is_active = $status;
            $user->save();

            $sponsor->is_active = $status;
            $sponsor->save();

            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }
}
