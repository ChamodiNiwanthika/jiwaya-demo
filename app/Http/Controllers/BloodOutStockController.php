<?php

namespace App\Http\Controllers;

use App\Models\BloodOutStock;
use App\Models\BloodBank;
use App\Models\SystemAdmin;
use App\Models\User;
use App\Models\BloodGroup;
use App\Http\Requests\StoreBloodOutStockRequest;
use App\Http\Requests\UpdateBloodOutStockRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BloodOutStockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $admin_table = (new SystemAdmin())->getTable();
        $user_table = (new User())->getTable();
        $user_blood_bnk_id = DB::table($user_table, " USR")
        ->join($admin_table. ' as ADM', 'USR.relation_id', 'ADM.system_admin_id')
        ->where('USR.id', auth()->user()->id)
        ->value("ADM.blood_bank_id");

        $bloodgroup = BloodGroup::all();
        return view("bloodoutstock.create", compact("bloodgroup", "user_blood_bnk_id"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBloodOutStockRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBloodOutStockRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            $bloodoutstock = new BloodOutStock();
            $bloodoutstock->date = $request->get('date');
            $bloodoutstock->blood_group_id = $request->get('blood_type');
            $bloodoutstock->quantity = $request->get('quantity');
            $bloodoutstock->blood_bank_id = $request->get('blood_bank_id');
            $bloodoutstock->created_by = Auth::user()->id;
            $bloodoutstock->save();

            DB::commit();
            return redirect()->route("bloodoutstock.create")->with('success_msg', 'Successful!');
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
     * @param  \App\Models\BloodOutStock  $bloodOutStock
     * @return \Illuminate\Http\Response
     */
    public function show(BloodOutStock $bloodOutStock)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BloodOutStock  $bloodOutStock
     * @return \Illuminate\Http\Response
     */
    public function edit(BloodOutStock $bloodOutStock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBloodOutStockRequest  $request
     * @param  \App\Models\BloodOutStock  $bloodOutStock
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBloodOutStockRequest $request, BloodOutStock $bloodOutStock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BloodOutStock  $bloodOutStock
     * @return \Illuminate\Http\Response
     */
    public function destroy(BloodOutStock $bloodOutStock)
    {
        //
    }
}
