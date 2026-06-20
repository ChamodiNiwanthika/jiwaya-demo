<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\User;
use App\Models\Donor;
use App\Http\Requests\StoreAdvertisementRequest;
use App\Http\Requests\UpdateAdvertisementRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class AdvertisementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $advertisement  = (new Advertisement())->getTable();
        $listdata = DB::table($advertisement, "advertisement")
        ->where('advertisement.is_active', 1)
        ->get();
        return view("advertisement.index", compact("listdata"));
    }

    public function show_index()
    {
        //
        $advertisement  = (new Advertisement())->getTable();
        $listdata = DB::table($advertisement, "advertisement")
        ->where('advertisement.is_active', 1)
        ->get();
        return view("advertisement.show_index", compact("listdata"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view("advertisement.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAdvertisementRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAdvertisementRequest $request)
    {
        //
        try{
            DB::beginTransaction();
            //create add
            $advertisement = new Advertisement();
            $advertisement->title = $request->get('title');
            $advertisement->date = $request->get('date');
            $advertisement->image = Storage::disk("public")->putFile("ads", $request->file('add_image'));
            $advertisement->created_by = Auth::user()->id;
            $advertisement->save();
            DB::commit();

            return redirect()->route("advertisement.index")->with('success_msg', 'Successful!');
        }
        catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    public function inactive()
    {
        //Return Inactive Ads
        $advertisement  = (new Advertisement())->getTable();
        $listdata = DB::table($advertisement, "advertisement")
        ->where('advertisement.is_active', 0)
        ->get();
        return view("advertisement.index", compact("listdata"));
    }


    public function update_status($advertisement_id, $status)
    {
        try
        {
            $advertisement = Advertisement::find($advertisement_id);
            $advertisement->is_active = $status;
            $advertisement->save();
            DB::commit();
            return redirect()->back()->with('success_msg', 'Update Successful!');
        }
        catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error_msg', 'Error!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Advertisement  $advertisement
     * @return \Illuminate\Http\Response
     */
    public function show(Advertisement $advertisement)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Advertisement  $advertisement
     * @return \Illuminate\Http\Response
     */
    public function edit(Advertisement $advertisement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAdvertisementRequest  $request
     * @param  \App\Models\Advertisement  $advertisement
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAdvertisementRequest $request, Advertisement $advertisement)
    {
        //

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Advertisement  $advertisement
     * @return \Illuminate\Http\Response
     */
    public function destroy(Advertisement $advertisement)
    {
        //
    }
}
