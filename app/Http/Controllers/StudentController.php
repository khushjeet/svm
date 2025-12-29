<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Address;
use App\Models\BankDetail;
use App\Models\ParentInformation;
use App\Models\Sclass;
use Carbon\Traits\ToStringFormat;
use Illuminate\Http\Request;
use App\Models\Student; // Make sure you have a Student model
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

use Str;
use function Laravel\Prompts\warning;

class StudentController extends Controller
{
    /**
     * Show the form for creating a new student.
     */

     public function index(Request $request)
     {


         // Check if the search term is provided
         if ($request->ajax()) {
            $query = Student::query();
            // Check and apply search filter
            if ($search = trim($request->get('search'))) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', '%' . $search . '%')
                      ->orWhere('last_name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Paginate the results
            $students = $query->paginate(10);

            // Return JSON response with the rendered partial view
            return response()->json([
                'html' => view('admin.students.partials.table', compact('teachers'))->render(),
                'pagination' => $students->render(),
                'status' => true,
            ]);
        }

        // Handle non-AJAX requests
        $students = Student::all();
        $parent_info = ParentInformation::all();
        return view('admin.student.all-students', compact('students','parent_info'));
       }



    public function create()
    {
        $sclasses = Sclass::all();
        $acedamic_years=AcademicYear::all();
        $parent_info = ParentInformation::all();
        $last_student=Student::latest('id')->first();
        return view('admin.student.add-student',compact('sclasses','last_student','parent_info','acedamic_years')); // Point to the Blade template
    }

    /**
     * Store a newly created student in storage.
     */

public function store(Request $request)
{
    DB::beginTransaction();

    try {
        // Save the student data
        $student = new Student();
        $student->academic_year = $request->academic_year;
        $student->admission_number = $request->admission_number;
        $student->admission_date = $request->admission_date;
        $student->roll_number = $request->roll_number;
        $student->first_name = $request->first_name;
        $student->last_name = $request->last_name;
        $student->sclass_id = $request->sclass_id; // Ensure you have a sclass_id field in the Student model
        $student->class = $request->class;
        $student->religion = $request->religion;
        $student->category = $request->category;
        $student->primary_contact_number = $request->primary_contact_number;
        $student->caste = $request->caste;
        $student->aadhar_number = $request->aadhar_number;
        $student->dob = $request->dob;
        $student->gender = $request->gender;
        $student->blood_group = $request->blood_group;

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $filePath = $request->file('profile_image')->store('profile_images', 'public');
            $student->profile_image = $filePath;
        }

        // ---------- SAFETY: ensure human-readable class is populated ----------
        // If the hidden 'class' wasn't sent, try to lookup from sclass_id so DB won't reject null
        if (empty($student->class) && !empty($student->sclass_id)) {
            $sclass = \App\Models\Sclass::find($student->sclass_id);
            $student->class = $sclass ? $sclass->class_name_in_words : null;
        }
        // --------------------------------------------------------------------

        $student->save();

        // Save parent information
        $parent = new ParentInformation();
        $parent->student_id = $student->id; // Use the ID of the saved student
        $parent->father_name = $request->father_name;
        $parent->father_email = $request->father_email;
        $parent->father_mobile_number = $request->father_mobile_number; // Fixed typo
        $parent->father_occupation = $request->father_occupation;
        $parent->mother_name = $request->mother_name;
        $parent->mother_email = $request->mother_email;
        $parent->mother_mobile_number = $request->mother_mobile_number;
        $parent->mother_occupation = $request->mother_occupation;
        $parent->save();

        // Save address information
        $address = new Address();
        $address->student_id = $student->id; // Use the ID of the saved student
        $address->permanent_address = $request->permanent_address;
        $address->current_address = $request->current_address;
        $address->save();

        //Save Bank Details
        $bank_info = new BankDetail();
        $bank_info->student_id = $student->id;
        $bank_info->account_number = $request->account_number;
        $bank_info->account_holder_name = $request->account_holder_name;
        $bank_info->ifsc_code = $request->ifsc_code;
        $bank_info->relation_with_acc_holder = $request->relation_with_acc_holder;
        $bank_info->save();

        // Create a user account for the student
        // Remove '/' and '-' from dob before hashing for password
        $cleanDob = str_replace(['/', '-'], '', $request->dob);

        $user = new User();
        $user->name = $request->first_name . ' ' . $student->last_name;
        $user->email = $request->father_email; // Ensure you have an email field in the Student model
        $user->password = Hash::make($cleanDob);              // Hashed for login
        $user->visible_password = encrypt($cleanDob);         // Encrypted for admin view
        $user->student_id = $student->id; // Associate user with the student
        $user->teacher_id = null; // Set teacher_id to null if not applicable
        $user->role = 'students'; // Set the role to 'students'
        $user->save();

        //  dd($user, $student, $parent, $address, $bank_info);

        // Commit the transaction
        DB::commit();

        return redirect()->route('dashboard')->with('success', 'Student added successfully!');
    } catch (\Exception $e) {
        // Rollback the transaction
        DB::rollBack();

        // Default friendly message
        $friendlyMessage = "⚠️ Oops! Something went wrong while saving the student record. Either admission number or Aadhar number is duplicate or missing<br>
        Please try again or contact the administrator.";

        // If app is in local/dev environment → include full error detail

        // --- SWEETALERT POPUP (waits for user OK) ---
        echo "
        <html>
        <head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: `" . addslashes($friendlyMessage) . "`,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>";
        exit;
    }
}




    /**
     * Display a listing of the students.
     */

    /**
     * Show the form for editing the specified student.
     */
 public function show($id)
{
    // Eager-load relations used in views to avoid extra queries.
    // Adjust relation names if your model uses different names.
    $student = \App\Models\Student::with(['sclass', 'parent_informations'])->findOrFail($id);

    // If you prefer the older separate queries, these will still work:
    $parent_info = $student->parent_informations->first() ?? \App\Models\ParentInformation::where('student_id', $id)->first();
    $address     = \App\Models\Address::where('student_id', $id)->first();
    $bank_info   = \App\Models\BankDetail::where('student_id', $id)->first();

    // Return a *single* $student variable (not $students)
    return view('admin.student.about_student', compact('student', 'parent_info', 'address', 'bank_info'));
}



        /**
 * Show the form for editing the specified student.
 */
public function edit($id)
{
    $student = Student::findOrFail($id);
    $parent_info = ParentInformation::where('student_id', $id)->first();
    $address = Address::where('student_id', $id)->first();
    $bank_info = BankDetail::where('student_id', $id)->first();
    $sclasses = Sclass::all();
    $academic_years = AcademicYear::all();
    //dd([$student, $parent_info, $address, $bank_info, $sclasses, $academic_years]);
    return view('admin.student.edit-student', compact('student', 'parent_info', 'address', 'bank_info', 'sclasses', 'academic_years'));
}



    /**
     * Update the specified student in storage.
     */
public function update(Request $request, $id)
{
    // Normalize possible alternate input names
    if ($request->filled('adhar_number') && !$request->filled('aadhar_number')) {
        $request->merge(['aadhar_number' => $request->input('adhar_number')]);
    }

    // If frontend sends sclass_id but not class text, derive class from sclass
    if (!$request->filled('class') && $request->filled('sclass_id')) {
        $sclass = \App\Models\Sclass::find($request->input('sclass_id'));
        if ($sclass) {
            $request->merge(['class' => $sclass->class_name_in_words]);
        }
    }

    // validate
    $request->validate([
        'academic_year' => 'required|string',
        'admission_number' => "required|string|unique:students,admission_number,{$id}",
        'aadhar_number' => "nullable|string|unique:students,aadhar_number,{$id}",
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'profile_image' => 'nullable|image|max:2048'
    ]);

    DB::beginTransaction();
    try {
        $student = Student::findOrFail($id);

        // Only keep keys we expect — ensure these match your form input names
        $studentData = $request->only([
            'academic_year',
            'admission_number',
            'admission_date',
            'roll_number',
            'first_name',
            'last_name',
            'sclass_id',    // foreign key to Sclass
            'class',        // textual class name (prefer rename to class_name)
            'religion',
            'category',
            'primary_contact_number',
            'caste',
            'mother_tongue',
            'aadhar_number',
            'dob',
            'gender',
            'blood_group',
        ]);

        // Update attributes & get changes
        $student->fill($studentData);

        // If nothing changed, you can still proceed to other updates or optionally warn
        $changes = $student->getDirty(); // attributes that will be changed on save

        if (count($changes) > 0) {
            $student->save();
            // you can log what changed
            Log::info("Student {$student->id} updated fields: " . implode(', ', array_keys($changes)));
        } else {
            // no changes for core student attributes — continue with other updates (image/parents/etc)
            Log::info("Student {$student->id} update called but no attribute changes detected.");
        }

        // ---------- Handle profile image ----------
        if ($request->hasFile('profile_image')) {
            $uploaded = $request->file('profile_image');
            $filename = time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $uploaded->getClientOriginalExtension();

            $publicDir = public_path('uploads/profile_images');
            if (!file_exists($publicDir)) {
                mkdir($publicDir, 0755, true);
            }

            // Delete old file if exists
            if ($student->profile_image) {
                $oldPath1 = public_path('uploads/' . $student->profile_image);
                $oldPath2 = public_path('uploads/profile_images/' . $student->profile_image);
                if (file_exists($oldPath1)) @unlink($oldPath1);
                if (file_exists($oldPath2)) @unlink($oldPath2);
            }

            $uploaded->move($publicDir, $filename);

            $student->profile_image = 'profile_images/' . $filename;
            $student->save();
        }
        // -------------------------------------------

        // Update or create related data
        ParentInformation::updateOrCreate(
            ['student_id' => $student->id],
            $request->only([
                'father_name','father_email','father_mobile_number','father_occupation',
                'mother_name','mother_email','mother_mobile_number','mother_occupation'
            ])
        );

        Address::updateOrCreate(
            ['student_id' => $student->id],
            $request->only(['permanent_address','current_address'])
        );

        BankDetail::updateOrCreate(
            ['student_id' => $student->id],
            $request->only(['account_number','account_holder_name','ifsc_code','relation_with_acc_holder'])
        );

        DB::commit();

        // Optional: if there were no changes, let user know nothing changed
        if (count($changes) === 0 && !$request->hasFile('profile_image')) {
            return redirect()->route('dashboard')->with('info', 'No changes detected for the student.');
        }

        return redirect()->route('dashboard')->with('success', 'Student updated successfully!');
    } catch (\Exception $e) {
        DB::rollBack();

        Log::error('Student update error: ' . $e->getMessage(), [
            'student_id' => $id,
            'trace' => $e->getTraceAsString(),
            'request' => $request->except(['profile_image'])
        ]);

        $msg = env('APP_ENV') === 'local' ? $e->getMessage() : 'Something went wrong while updating the student. Please try again or contact admin.';
        return redirect()->back()->withInput()->with('swal_error', $msg);
    }
}




public function downloadPdf($id)
{
    // 1) Fetch student (no DB connection changes here)
    $student = Student::findOrFail($id);

    // 2) Parent info: try relation, then fallback to model query (Eloquent only)
    if (method_exists($student, 'parentInformation')) {
        $parent_info = ParentInformation::where('student_id', $student->id)->first();
    } else {
        $parent_info = ParentInformation::where('student_id', $student->id)->first();
    }

    // 3) Address: try relation, then fallback to model query (Eloquent only)
    if (method_exists($student, 'address')) {
        $address = Address::where('student_id', $student->id)->first();
    } else {
        $address = Address::where('student_id', $student->id)->first();
    }

    // 4) Bank info: try relation, then fallback to Eloquent model query (no DB::table)
    if (method_exists($student, 'bankInfo')) {
        $bank_info = BankDetail::where('student_id', $student->id)->first();
    } else {
        $bank_info = BankDetail::where('student_id', $student->id)->first();
    }

    // 5) Prepare filename
    $name = preg_replace('/\s+/', '_', trim($student->first_name . '_' . $student->last_name));
    $roll = $student->roll_number ?? 'na';
    $ts = now()->format('Y-m-d_H-i-s');
    $filename = "{$name}_{$roll}_{$ts}.pdf";

    // 6) DomPDF options
    Pdf::setOptions([
        'isRemoteEnabled' => true,
        'dpi' => 150,
    ]);

    // 7) Signatures: convert public files to data URIs (no DB touches)
    $principalPath = public_path('assets/images/principal-sign.png'); // adjust path if needed
    $directorPath  = public_path('assets/images/director-sign.png');

    $fileToDataUri = function (?string $path) {
        if (empty($path) || !file_exists($path)) return null;
        $type = mime_content_type($path) ?: 'image/png';
        $data = base64_encode(file_get_contents($path));
        return "data:{$type};base64,{$data}";
    };

    $principal_signature = $fileToDataUri($principalPath);
    $director_signature  = $fileToDataUri($directorPath);
    

    // 8) Load view and generate PDF (change 'admin.student.pdf' to your view name if required)
    $pdf = Pdf::loadView('admin.student.pdf', compact(
        'student','parent_info','address','bank_info',
        'principal_signature','director_signature'
    ))->setPaper('a4', 'portrait')
      ->setOption('margin-top', 0)
      ->setOption('margin-bottom', 0)
      ->setOption('margin-left', 0)
      ->setOption('margin-right', 0);

    // 9) Return PDF download
    return $pdf->download($filename);
}


    /**
     * Remove the specified student from storage.
     */
    public function destroy($id)
    {

        $student = Student::findOrFail($id);

        // Delete photo if exists
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}

