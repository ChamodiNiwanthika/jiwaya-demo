<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\district;
use App\Models\Province;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreHospitalRequest;
use App\Http\Requests\UpdateHospitalRequest;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $hospital = (new Hospital())->getTable();
        $district = (new District())->getTable();
        $province = (new Province())->getTable();
        $listdata = DB::table($hospital, "hospital")
        ->join($province. ' as province', 'province.province_id', 'hospital.province_id')
        ->join($district. ' as district', 'district.district_id', 'hospital.district_id')
        ->get();
        return view("hospital.index", compact("listdata"));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $provinces = Province::whereNotIn('province_id', [1])->get();
        return view("hospital.create", compact("provinces"));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreHospitalRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreHospitalRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create
            $hospital = new Hospital();
            $hospital->hospital_name = $request->get('hospital_name');
            $hospital->province_id = $request->get('province');
            $hospital->district_id = $request->get('district');
            $hospital->created_by = Auth::user()->id;
            $hospital->save();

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
     * @param  \App\Models\Hospital  $hospital
     * @return \Illuminate\Http\Response
     */
    public function show(Hospital $hospital)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return \Illuminate\Http\Response
     */
    public function edit(Hospital $hospital)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateHospitalRequest  $request
     * @param  \App\Models\Hospital  $hospital
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateHospitalRequest $request, Hospital $hospital)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return \Illuminate\Http\Response
     */
    public function destroy(Hospital $hospital)
    {
        //
    }
}
