<?php

use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SecretaryController;
use App\Http\Controllers\TransactionsController;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// routes/api.php

//Route::post('/login', [AuthController::class, 'sendOtp']);
Route::post('/email/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/email/register', [AuthController::class, 'register']);//->middleware('throttle:3,1');
Route::post('email/login', [AuthController::class, 'login']);//->middleware('throttle:5,1');;
Route::post('/email/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/email/requestPasswordReset', [AuthController::class, 'requestPasswordReset']);//->middleware('throttle:3,1');
Route::post('/email/resetPasswordWithOtp', [AuthController::class, 'resetPasswordWithOtp']);
Route::post('/email/resendOtp', [AuthController::class, 'resendOtp']);//->middleware('throttle:3,1');
Route::post('/patient_personal_information', [AuthController::class, 'patient_personal_information'])->middleware('auth:sanctum');
Route::post('/updatePassword', [AuthController::class, 'updatePassword'])->middleware('auth:sanctum');

Route::post('getPatientById', [DoctorController::class, 'getPatientById'])->middleware('auth:sanctum');
Route::get('doctorAppointments', [DoctorController::class, 'doctorAppointments'])->middleware('auth:sanctum');
Route::post('doctorSearch', [DoctorController::class, 'doctorSearch'])->middleware('auth:sanctum');
Route::get('/appointments/past/{patientId}', [AppointmentsController::class, 'pastAppointments'])->middleware('auth:sanctum');
Route::get('/appointments/upcoming/{patientId}', [AppointmentsController::class, 'upcomingAppointments'])->middleware('auth:sanctum');
Route::post('deleteAppointment',[AppointmentsController::class, 'deleteAppointment'])->middleware('auth:sanctum');

Route::post('get_medicines', [MedicineController::class, 'get_medicines'])->middleware('auth:sanctum');
Route::post('/doctor/request_vacation', [DashBoardController::class, 'requestVacation'])->middleware('auth:sanctum');
Route::post('updateQuantity', [MedicineController::class, 'updateQuantity'])->middleware('auth:sanctum');
Route::post('appointments/available', [AppointmentsController::class, 'getAvailableAppointments'])->middleware('auth:sanctum');
Route::post('appointments/booked', [AppointmentsController::class, 'bookAppointment'])->middleware('auth:sanctum');
Route::post('/create_employee', [DashBoardController::class, 'create_employee'])->middleware('auth:sanctum');
Route::get('/get_all_employees', [DashBoardController::class, 'get_all_employees'])->middleware('auth:sanctum');
Route::get('/clinicBalance', [DashBoardController::class, 'clinicBalance'])->middleware('auth:sanctum');
Route::get('/get_all_doctors', [DashBoardController::class, 'get_all_doctors'])->middleware('auth:sanctum');
Route::post('/delete_employee', [DashBoardController::class, 'delete_employee'])->middleware('auth:sanctum');
Route::post('/search', [DashBoardController::class, 'search'])->middleware('auth:sanctum');
Route::delete('/delete_prescription/{id}', [DoctorController::class, 'delete_prescription'])->middleware('auth:sanctum');
Route::post('/get_list', [DoctorController::class, 'get_list'])->middleware('auth:sanctum');
Route::post('/addtoPrescription', [DoctorController::class, 'addtoPrescription'])->middleware('auth:sanctum');
Route::get('/doctor_profile', [DoctorController::class, 'doctor_profile'])->middleware('auth:sanctum');
Route::get('/doctorBalance', [DoctorController::class, 'doctorBalance'])->middleware('auth:sanctum');
Route::post('/addTreatment', [DoctorController::class, 'addTreatment'])->middleware('auth:sanctum');
Route::post('/addImage', [DoctorController::class, 'addImage'])->middleware('auth:sanctum');
//Route::post('/requestPrescription', [DoctorController::class, 'requestPrescription'])->middleware('auth:sanctum');



Route::get('get_all_departments', [PatientController::class, 'getalldepartments'])->middleware('auth:sanctum');
Route::post('department_info', [PatientController::class, 'department_info'])->middleware('auth:sanctum');   
Route::post('add_ratings', [PatientController::class, 'add_rating'])->middleware('auth:sanctum');
Route::get('average/{doctorId}', [PatientController::class, 'getDoctorAverage'])->middleware('auth:sanctum');
Route::post('favorites/add', [PatientController::class, 'addFavorite'])->middleware('auth:sanctum');
Route::post('favorites/remove', [PatientController::class, 'removeFavorite'])->middleware('auth:sanctum');
Route::get('get_favorites', [PatientController::class, 'getFavorites'])->middleware('auth:sanctum');
Route::get('Personal_info', [PatientController::class, 'getPersonalInfo'])->middleware('auth:sanctum');
Route::get('Security_info', [PatientController::class, 'getSecurityInfo'])->middleware('auth:sanctum');
Route::get('medical_info', [PatientController::class, 'getMedicalInfo'])->middleware('auth:sanctum');
Route::post('getDoctorById', [PatientController::class, 'getDoctorById'])->middleware('auth:sanctum');
Route::get('upcomingAppointments', [PatientController::class, 'upcomingAppointments'])->middleware('auth:sanctum');
Route::get('pastAppointments', [PatientController::class, 'pastAppointments'])->middleware('auth:sanctum');
Route::post('updatePatientInfo', [PatientController::class, 'updatePatientInfo'])->middleware('auth:sanctum');
Route::get('getTreatments', [PatientController::class, 'getTreatments'])->middleware('auth:sanctum');
Route::get('getBalance', [PatientController::class, 'getBalance'])->middleware('auth:sanctum');
Route::get('getPrescriptions', [PatientController::class, 'getPrescriptions'])->middleware('auth:sanctum');
Route::Post('addComment', [PatientController::class, 'addComment'])->middleware('auth:sanctum');
Route::delete('deleteComment/{id}', [PatientController::class, 'deleteComment'])->middleware('auth:sanctum');

Route::get('getNotifications',[NotificationsController::class,'getNotifications'])->middleware('auth:sanctum');
Route::post('getNotificationById',[NotificationsController::class,'getNotificationById'])->middleware('auth:sanctum');
Route::post('sendResponse',[NotificationsController::class,'sendResponse'])->middleware('auth:sanctum');
Route::get('unread',[NotificationsController::class,'unread'])->middleware('auth:sanctum');

Route::post('requestNewContract',[ContractController::class,'requestNewContract'])->middleware('auth:sanctum');
Route::post('addImage',[DoctorController::class,'addImage'])->middleware('auth:sanctum');

Route::post('pay', [TransactionsController::class, 'pay'])->middleware('auth:sanctum');

Route::get('getAllPatients',[SecretaryController::class,'getAllPatients'])->middleware('auth:sanctum');
Route::post('getPatientTreatments', [SecretaryController::class, 'getPatientTreatments'])->middleware('auth:sanctum');
Route::post('cashPaid', [SecretaryController::class, 'cashPaid'])->middleware('auth:sanctum');
Route::get('todaysAppointments', [SecretaryController::class, 'todaysAppointments'])->middleware('auth:sanctum');
Route::post('addMedicalInfo', [SecretaryController::class, 'addMedicalInfo'])->middleware('auth:sanctum');
Route::get('secretary_profile', [SecretaryController::class, 'secretary_profile'])->middleware('auth:sanctum');

Route::get('/dashboard/total-doctors', [DashBoardController::class, 'totalDoctors'])->middleware('auth:sanctum');
Route::get('/dashboard/new-doctors', [DashBoardController::class, 'newDoctors'])->middleware('auth:sanctum');
Route::get('/dashboard/total-employees', [DashBoardController::class, 'totalEmployees'])->middleware('auth:sanctum');
Route::get('/dashboard/new-employees', [DashBoardController::class, 'newEmployees'])->middleware('auth:sanctum');
Route::get('/dashboard/total-patients', [DashBoardController::class, 'totalPatients'])->middleware('auth:sanctum');
Route::delete('/employees/{id}', [DashBoardController::class, 'deleteEmployees'])->middleware('auth:sanctum');
Route::get('/employees/deleted-counts', [DashBoardController::class, 'getDeletedCounts'])->middleware('auth:sanctum');