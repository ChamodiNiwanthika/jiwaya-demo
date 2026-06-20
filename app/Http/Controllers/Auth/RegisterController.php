<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Donor;
use App\Models\BloodGroup;
use App\Models\Province;
use Illuminate\Http\File;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nic' => ['required', 'string','max:12', 'min:8', 'unique:donors'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'max:10'],
            'date_of_birth' => ['required', 'max:15'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'address' => ['required', 'string'],
            'contact_number' => ['required', 'string', 'max:45', 'min:10'],
            'blood_type' => ['required', 'max:15'],
            'province' => ['required','max:15'],
            'district' => ['required', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'term_and_condition' => ['accepted'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {

        //Creating Donor
        $donor = new Donor();
        $donor->nic = $data["nic"];
        $donor->name = $data['name'];
        $donor->gender = $data['gender'];
        $donor->date_of_birth = $data['date_of_birth'];
        $donor->email = $data['email'];
        $donor->address = $data['address'];
        $donor->contact_number = $data['contact_number'];
        $donor->blood_group_id = $data['blood_type'];
        $donor->province_id = $data["province"];
        $donor->district_id = $data["district"];
        $donor->is_active = 0;
        $donor->save();

        //Saving the Donor in the Main User Table.
        $user = new User();
        $user->name  = $data['name'];
        $user->email  = $data['email'];
        $user->contact_number = $data['contact_number'];
        $user->password  = Hash::make($data['password']);
        $user->user_role_id  = 1;
        $user->relation_id  = $donor->donor_id;
        $user->is_active  = 0;
        $user->save();
        return $user;
    }

    public function showRegistrationForm()
    {
        $province = Province::get();
        $bloodgroup = Bloodgroup::get();
        return view('auth.register')->with(compact("province", "bloodgroup"));
    }
}
