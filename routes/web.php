<?php

use App\Http\Controllers\AboutSectionController;
use App\Http\Controllers\AdmistrativeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FrontendView;
use App\Http\Controllers\IDCardController;
use App\Http\Controllers\NoticeBoardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SclassController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Models\Slider;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\OurTopperController;
use App\Http\Controllers\PopularTeacherController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminTeacherDashboardController;
use App\Http\Controllers\AppointmentEnquiryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ManageFeeController;
use App\Http\Controllers\PublicFeeController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherClassSubjectController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TimeSlotController;
use App\Http\Controllers\TimetableAssignmentController;
use App\Models\Student;
use App\Models\TeacherDashboard;
use Symfony\Component\Mailer\Transport\Smtp\Auth\LoginAuthenticator;

Route::get('/', function () {
    $sliders = Slider::get();
    return view('frontend.index',compact('sliders'));
});




Route::get('/collect-fee/{student}', [StudentFeeController::class, 'showFeeCollectionForm'])->name('student_fees.collect');
Route::post('/process-fee/{student}', [StudentFeeController::class, 'processFeePayment'])->name('student_fees.process');
Route::get('/managefee',[ManageFeeController::class,'index'])->name("managefee.index");




Route::get('/fees/receipt', [InvoiceController::class, 'index'])->name('fees.receipt');
Route::get('/fees/receipt/download/{id}', [InvoiceController::class, 'downloadReceipt'])->name('fees.receipt.download')->middleware('auth');
//enquiry form
Route::get('/enquire',function(){
    return view('frontend.en');
})->middleware('auth');
//enquiry post


//frontend
Route::controller(FrontendView::class)->name('bth.')->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/classes', 'classes')->name('classes');
    Route::get('/contact','contact_us')->name('contact_us');
    Route::get('/school-facilities', 'school_facilities')->name('school_facilities');
    Route::get('/popular-teacher', 'popular_teacher')->name('popular_teacher');
    Route::get('/appointment', 'appointment')->name('appointment');
    Route::get('/testimonial', 'testimonial')->name('testimonial');
    Route::get('/call-to-action', 'call_to_action')->name('call_to_action');
})->middleware(['auth', 'role:admin']);

//noticeboard
Route::resource('/noticeboard', NoticeBoardController::class)->middleware(['auth', 'role:admin']);


Route::resource('/facilities', FacilityController::class)->middleware(['auth', 'role:admin']);

//
Route::resource('/admistratives', AdmistrativeController::class)->middleware(['auth', 'role:admin']);

//about sections
Route::resource('/about_sections', AboutSectionController::class)->middleware(['auth', 'role:admin']);

//school sclasses

Route::resource('/school_classes', SchoolClassController::class)->middleware(['auth', 'role:admin']);

//Appointment

Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store')->middleware(['auth', 'role:admin']);

//popular teacher
Route::resource('/popular_teachers', PopularTeacherController::class)->middleware(['auth', 'role:admin']);

// topper routes
Route::resource('/our_toppers', OurTopperController::class)->middleware(['auth', 'role:admin']);

//admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(TeacherController::class)->name('teacher.')->group(function () {
        // Index route
        Route::get('/index', 'index')->name('index/teacher');

        // Create route
        Route::get('/create', 'create')->name('create');

        // Store route
        Route::post('/store', 'store')->name('store/teacher');

        // Show route
        Route::get('/show/{id}', 'show')->name('show');

        // Edit route
        Route::get('/edit/{id}', 'edit')->name('edit');

        // // Update route
        Route::put('/update/{id}/update', 'update')->name('update');

        // Delete route
        Route::delete('/delete/{id}', 'destroy')->name('delete');
    });
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(SclassController::class)->name('sclass.')->group(function () {
        // Index route: display all classes
        Route::get('/sclass_index', 'index')->name('sclass_index');

        // Create route: show the form to create a new class
        Route::get('/sclass_create', 'create')->name('sclass_create');

        // Store route: handle form submission to create a new class
        Route::post('/classes', 'store')->name('sclass_store');

        // Show route: display details of a specific class
        Route::get('/sclass_show/{sclass}', 'show')->name('sclass_show');

        // Edit route: show the form to edit an existing class
        Route::get('/sclasses/edit/{id}', 'edit')->name('edit');

        // Update route: handle form submission to update an existing class
        Route::put('/sclasses/{id}/update', 'update')->name('update');

        // Delete route: handle deletion of a specific class
        Route::delete('/classes/delete/{id}', 'destroy')->name('sclass_delete');
    });
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(SliderController::class)->name('sliderbar.')->group(function () {
        // Index route: display all sliderbar
        Route::get('/sliderbar/index', 'index')->name('sliderbar_index');

        // Create route: show the form to create a new sliderbar
        Route::get('/sliderbar_create', 'create')->name('sliderbar_create');

        // Store route: handle form submission to create a new sliderbar
        Route::post('/sliderbar/store', 'store')->name('sliderbar_store');

        // Show route: display details of a specific sliderbar
        Route::get('/sliderbar_show/{slider}', 'show')->name('sliderbar_show');

        // Edit route: show the form to edit an existing sliderbar
        Route::get('/sliderbar/edit/{id}', 'edit')->name('edit');

        // Update route: handle form submission to update an existing sliderbar
        Route::put('/sliderbar/{id}/update', 'update')->name('update');

        // Delete route: handle deletion of a specific sliderbar
        Route::delete('/sliderbar/delete/{id}', 'destroy')->name('sliderbar_delete');
    });
});


// expenses

Route::resource('expenses', ExpenseController::class)->middleware(['auth', 'role:admin']);
Route::get('/dashboard/paid-fee-history', [DashboardController::class, 'getPaidFeeHistoryChartData'])->middleware(['auth', 'role:admin']);




// end expense controller

Route::prefix('students')->group(function () {
    Route::get('create', [StudentController::class, 'create'])->name('students.create');
    Route::get('show/{id}', [StudentController::class, 'show'])->name('students.show');
    Route::post('store', [StudentController::class, 'store'])->name('students.store');
    Route::get('index', [StudentController::class, 'index'])->name('students.index');
    Route::get('{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('{id}/update', [StudentController::class, 'update'])->name('students.update');
    Route::delete('{id}/delete', [StudentController::class, 'destroy'])->name('students.destroy');
})->middleware(['auth', 'role:admin']);

Route::get('/idcards/generate/{id}', [IDCardController::class, 'generateIndividual'])->name('idcards.generate')->middleware(['auth', 'role:admin']);




Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('/admin/academic_years', AcademicYearController::class)->middleware('auth');

Route::resource('/sections', SectionController::class)->middleware('auth');




Route::resource('/student_fees', StudentFeeController::class)->middleware('auth');



Route::get('/students/{id}/collect-fee', [StudentFeeController::class, 'collectFee'])->name('student_fees.collect')->middleware('auth');


// In routes/web.php
Route::get('/students_fee/{student_id}/collect-fee', [StudentFeeController::class, 'collections'])->name('fees.collect')->middleware('auth');
Route::post('/students/{student}/process-fee', [StudentFeeController::class, 'processFeeCollection'])->name('student_fees.process')->middleware('auth');


//fee types
Route::resource('/fee_types', FeeTypeController::class);

//time slots
Route::resource('/time_slots', TimeSlotController::class);

// Teacher Class Subject Mappings
Route::resource('/teacher-class-subjects', TeacherClassSubjectController::class);

//
// Timetable Assignments
Route::resource('/timetable_assignments', TimetableAssignmentController::class);


//fee invoice

Route::get('/receipt', [InvoiceController::class, 'index'])->name('receipt.view');
Route::get('/receipt/download/{id}', [InvoiceController::class, 'downloadReceipt'])->name('receipt.download');




Route::post('/fees/store', [StudentFeeController::class, 'storeStudentFee'])->name('fees.store')->middleware('auth');



 Route::resource('/fee_structures', FeeStructureController::class)->middleware('auth');



Route::post('student/{studentId}/collect-fee', [StudentFeeController::class, 'processFeeCollection'])->name('student_fees.process')->middleware('auth');


//fee collection
Route::get('/admin/fee-collection', [ManageFeeController::class, 'index'])->name('fee.collection');



// Teacher Dashboard
Route::middleware(['auth', 'role:teachers'])->prefix('teacher')->name('portal.teacher.')->group(function () {

    // 🏠 Dashboard Route
    Route::get('/index', [TeacherDashboardController::class, 'index'])->name('index');

    // 📋 Attendance View
    Route::get('/attendance/view', [TeacherDashboardController::class, 'attendance_view'])->name('attendance.view');
    // 📸 Mark Attendance (Selfie + Location)
    Route::post('/attendance', [TeacherDashboardController::class, 'markAttendance'])->name('attendance');

    // 📋 Mark On Duty (OD)
    Route::post('/mark-od', [TeacherDashboardController::class, 'markOD'])->name('mark_od');

    // 📝 Request Leave
    Route::post('/request-leave', [TeacherDashboardController::class, 'requestLeave'])->name('request_leave');

    Route::post('logout', [LoginAuthenticator::class, 'logout'])->name('logout');

    Route::get('teacher/download-pdf', [TeacherDashboardController::class, 'downloadPDF'])->name('download_pdf');
    Route::get('teacher/download-csv', [TeacherDashboardController::class, 'downloadCSV'])->name('download_csv');

});

//get class info

Route::resource('admin/subjects', SubjectController::class)->middleware(['auth', 'role:admin']);


// For teacher (self)
Route::post('teacher/attendance', [TeacherDashboardController::class, 'markAttendance'])->name('portal.teacher.attendance');

// For admin (view all teachers)
Route::prefix('admin/teachers')->name('admin.teacher.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('attendance', [AdminTeacherDashboardController::class, 'attendance'])->name('attendance');
    Route::get('attendance/{id}', [AdminTeacherDashboardController::class, 'individualAttendance'])->name('attendance.individual');
    Route::get('leave_requests', [AdminTeacherDashboardController::class, 'leaveRequests'])->name('leave.requests');
    Route::get('/teacher/{id}/download/csv', [AdminTeacherDashboardController::class, 'downloadCSV'])->name('portal.teacher.download_csv');
    Route::get('/teacher/{id}/download/pdf', [AdminTeacherDashboardController::class, 'downloadPDF'])->name('portal.teacher.download_pdf');
    Route::post('/admin/leave-update-status/{id}', [AdminTeacherDashboardController::class, 'updateStatus'])
    ->name('admin.leave.status.update');

});

Route::get('/fee/{slug}', [PublicFeeController::class, 'show'])->name('public.fee.show');


Route::post('/appointment-enquiry', [AppointmentEnquiryController::class, 'store'])->name('appointment.store');
// Route::get('fees/receipt', [StudentFeeController::class, 'receipt'])->name('fees.receipt');
// Route::get('receipts/{id}/print', [ReceiptController::class,'print'])->name('receipts.print'); // optional

Route::get('students/{id}/download', [StudentController::class, 'downloadPdf'])
    ->name('students.download');

Route::get('/deploy-test', fn () => 'CI/CD working perfectly!');




require __DIR__.'/auth.php';
