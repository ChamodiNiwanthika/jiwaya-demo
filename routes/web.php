<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SystemAdminController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\BloodBankController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\DonationRecordController;
use App\Http\Controllers\ElectronicHealthRecordController;
use App\Http\Controllers\BloodCampController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BloodStockController;
use App\Http\Controllers\BloodOutStockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//Ajax
Route::post('/ajax/district-by-province', [AjaxController::class, 'district_by_province'])->name('ajax.district_by_province');
Route::post('/ajax/blood_count_by_bld_bnk', [AjaxController::class, 'blood_count_by_bld_bnk'])->name('ajax.blood_count_by_bld_bnk');
Route::post('/ajax/blood_count_by_bld_stock', [AjaxController::class, 'blood_count_by_bld_stock'])->name('ajax.blood_count_by_bld_stock');

//Common URIs
Route::group(['middleware'=> 'auth'], function(){
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => 'auth.role_id:1||2||3||4||5'], function(){

    //dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

});

//Routes for donor
Route::get('/donor/conditions', [DonorController::class, 'conditions'])->name('donor.conditions');

//sponsor
Route::get('/sponsor/add', [SponsorController::class, 'create'])->name('sponsor.create');
Route::post('/sponsor/store', [SponsorController::class, 'store'])->name('sponsor.store');


Route::group(['middleware' => 'auth.role_id:3||4||5'], function(){

    //profile update
    Route::get('/admin/edit/{system_admin_id}', [SystemAdminController::class, 'edit'])->name('admin.edit');
    Route::post('/admin/update/{system_admin_id}', [SystemAdminController::class, 'update'])->name('admin.update');

});

//Routes for donor
Route::group(['middleware' => 'auth.role_id:1'], function(){

    //advertisement
    Route::get('/advertisement/show_index', [AdvertisementController::class, 'show_index'])->name('advertisement.show_index');

    //donor
    Route::get('/donor/edit/{donor_id}', [DonorController::class, 'edit'])->name('donor.edit');
    Route::post('/donor/update/{donor_id}', [DonorController::class, 'update'])->name('donor.update');

    //appointment
    Route::get('/appointment/add/{donor_id}', [AppointmentController::class, 'create'])->name('appointment.create');
    Route::post('/appointment/store', [AppointmentController::class, 'store'])->name('appointment.store');

    //Feedback
    Route::get('/feedback/add/{donor_id}/{date}', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');

    //donationrecord
    Route::get('/donationrecord/donor_index', [DonationRecordController::class, 'donor_index'])->name('donationrecord.donor_index');

});

//Routes for sponsor
Route::group(['middleware' => 'auth.role_id:2'], function(){

    //sponsor
    Route::get('/sponsor/edit/{sponsor_id}', [SponsorController::class, 'edit'])->name('sponsor.edit');
    Route::post('/sponsor/update/{sponsor_id}', [SponsorController::class, 'update'])->name('sponsor.update');

    //bloodcamp
    Route::get('/bloodcamp/add/{sponsor_id}', [BloodCampController::class, 'create'])->name('bloodcamp.create');

});

//Routes for bloodbankadmin
Route::group(['middleware' => 'auth.role_id:3'], function(){

    //bloodoutstock
    Route::get('/bloodoutstock/add', [BloodOutStockController::class, 'create'])->name('bloodoutstock.create');
    Route::post('/bloodoutstock/store', [BloodOutStockController::class, 'store'])->name('bloodoutstock.store');

    //bloodrequest
    Route::get('/bloodrequest/add', [BloodRequestController::class, 'create'])->name('bloodrequest.create');
    Route::get('/bloodrequest/assign_index', [BloodRequestController::class, 'assign_index'])->name('bloodrequest.assign_index');
    Route::post('/bloodrequest/store', [BloodRequestController::class, 'store'])->name('bloodrequest.store');

    //appointment
    Route::get('/appointment/assign_index', [AppointmentController::class, 'assign_index'])->name('appointment.assign_index');

    //bloodcamp
    Route::get('/bloodcamp/bnkcreate', [BloodCampController::class, 'bnkcreate'])->name('bloodcamp.bnkcreate');
    Route::get('/bloodcamp/assign_index', [BloodCampController::class, 'assign_index'])->name('bloodcamp.assign_index');

});

//Routes for doctor
Route::group(['middleware' => 'auth.role_id:5'], function(){

    //donationrecord
    Route::get('/donationrecord/add/{donor_id}/{ehr_id}/{date}/{system_admin_id}', [DonationRecordController::class, 'create'])->name('donationrecord.create');
    Route::post('/donationrecord/store', [DonationRecordController::class, 'store'])->name('donationrecord.store');

    //ElectronicHealthRecord
    Route::get('/ehr', [ElectronicHealthRecordController::class, 'index'])->name('ehr.index');
    Route::get('/ehr/add/{donor_id}', [ElectronicHealthRecordController::class, 'create'])->name('ehr.create');
    Route::post('/ehr/store', [ElectronicHealthRecordController::class, 'store'])->name('ehr.store');

    //donor update blood group
    Route::get('/donor/editgroup/{donor_id}', [DonorController::class, 'editgroup'])->name('donor.editgroup');
    Route::post('/donor/updategroup/{donor_id}', [DonorController::class, 'updategroup'])->name('donor.updategroup');

});

//Routes for SystemAdmin
Route::group(['middleware' => 'auth.role_id:4'], function(){

    //Admins
    Route::get('/admin', [SystemAdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/inactive', [SystemAdminController::class, 'inactive'])->name('admin.inactive');
    Route::get('/admin/add', [SystemAdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [SystemAdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/{admin_id}/{status}', [SystemAdminController::class, 'update_status'])->name('admin.update_status');

    //donor
    Route::get('/donor/inactive', [DonorController::class, 'inactive'])->name('donor.inactive');
    Route::get('/donor/{donor_id}/{status}', [DonorController::class, 'update_status'])->name('donor.update_status');

    //sponsor
    Route::get('/sponsor', [SponsorController::class, 'index'])->name('sponsor.index');
    Route::get('/sponsor/inactive', [SponsorController::class, 'inactive'])->name('sponsor.inactive');
    Route::get('/sponsor/{sponsor_id}/{status}', [SponsorController::class, 'update_status'])->name('sponsor.update_status');

    //Hospital
    Route::get('/hospital', [HospitalController::class, 'index'])->name('hospital.index');
    Route::get('/hospital/add', [HospitalController::class, 'create'])->name('hospital.create');
    Route::post('/hospital/store', [HospitalController::class, 'store'])->name('hospital.store');

    //BloodBank
    Route::get('/bloodbank', [BloodBankController::class, 'index'])->name('bloodbank.index');
    Route::get('/bloodbank/add', [BloodBankController::class, 'create'])->name('bloodbank.create');
    Route::post('/bloodbank/store', [BloodBankController::class, 'store'])->name('bloodbank.store');

    //Advertisement
    Route::get('/advertisement', [AdvertisementController::class, 'index'])->name('advertisement.index');
    Route::get('/advertisement/add', [AdvertisementController::class, 'create'])->name('advertisement.create');
    Route::post('/advertisement/store', [AdvertisementController::class, 'store'])->name('advertisement.store');
    Route::get('/advertisement/inactive', [AdvertisementController::class, 'inactive'])->name('advertisement.inactive');
    Route::get('/advertisement/{advertisement_id}/{status}', [AdvertisementController::class, 'update_status'])->name('advertisement.update_status');

    //Feedback
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');

    //Report
    Route::get('/report/index', [ReportController::class, 'index'])->name('report.index');

    //bloodrequest
    Route::get('/bloodrequest/show/{blood_request_id}', [BloodRequestController::class, 'show'])->name('bloodrequest.show');
    Route::post('/bloodrequest/assign_bnk/', [BloodRequestController::class, 'assign_bnk'])->name('bloodrequest.assign_bnk');

    //appointment
    Route::get('/appointment/show/{appointment_id}', [AppointmentController::class, 'show'])->name('appointment.show');
    Route::post('/appointment/assign_bnk/', [AppointmentController::class, 'assign_bnk'])->name('appointment.assign_bnk');

    //bloodcamp
    Route::get('/bloodcamp/show/{camp_id}', [BloodCampController::class, 'show'])->name('bloodcamp.show');
    Route::post('/bloodcamp/assign_bnk/', [BloodCampController::class, 'assign_bnk'])->name('bloodcamp.assign_bnk');

});

//Routes for bloodbankadmin & superadmin
Route::group(['middleware' => 'auth.role_id:3||4'], function(){

    //bloodstock
    Route::get('/bloodstock/index', [BloodStockController::class, 'index'])->name('bloodstock.index');

    //bloodrequest
    Route::get('/bloodrequest', [BloodRequestController::class, 'index'])->name('bloodrequest.index');
    Route::get('/bloodrequest/{blood_request_id}/{status}', [BloodRequestController::class, 'update_status'])->name('bloodrequest.update_status');

    //appointment
    Route::get('/appointment/{appointment_id}/{status}', [AppointmentController::class, 'update_status'])->name('appointment.update_status');

    //bloodcamp
    Route::get('/bloodcamp/{camp_id}/{status}', [BloodCampController::class, 'update_status'])->name('bloodcamp.update_status');
    Route::get('/bloodcamp/bnkindex', [BloodCampController::class, 'bnkindex'])->name('bloodcamp.bnkindex');

});

Route::group(['middleware' => 'auth.role_id:2||3'], function(){

    //bloodcamp
    Route::post('/bloodcamp/store', [BloodCampController::class, 'store'])->name('bloodcamp.store');

});

//Routes for bloodbankadmin & superadmin
Route::group(['middleware' => 'auth.role_id:5||4'], function(){

    //donationrecord
    Route::get('/donationrecord', [DonationRecordController::class, 'index'])->name('donationrecord.index');

    //donor
    Route::get('/donor', [DonorController::class, 'index'])->name('donor.index');

});

//Routes for bloodbankadmin, superadmin & donor
Route::group(['middleware' => 'auth.role_id:5||4||1'], function(){

    //donationrecord
    Route::get('/donationrecord/show/{ehr_id}', [DonationRecordController::class, 'show'])->name('donationrecord.show');
    Route::get('/donationrecord/certificate_show/{donation_record_id}', [DonationRecordController::class, 'certificate_show'])->name('donationrecord.certificate_show');

});

//Routes for superadmin & donor
Route::group(['middleware' => 'auth.role_id:4||1|||3'], function(){

    //appointment
    Route::get('/appointment', [AppointmentController::class, 'index'])->name('appointment.index');

});

//Routes for superadmin & sponsor
Route::group(['middleware' => 'auth.role_id:4||2||3'], function(){

    //bloodcamp
    Route::get('/bloodcamp', [BloodCampController::class, 'index'])->name('bloodcamp.index');

});



