<?php

namespace App\Http\Controllers;

use App\Models\AppointmentEnquiry;
use Illuminate\Http\Request;

class AppointmentEnquiryController extends Controller
{
    public function store(Request $request)

    {

        $request->validate([
            'guardian_name' => 'required|string|max:255',
            'child_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:15',
            'whatsapp_number' => 'nullable|string|max:15',
            'child_age' => 'required|integer|min:1|max:18',
            'guardian_email' => 'nullable|email|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        AppointmentEnquiry::create($request->all());

        return redirect()->back()->with('success', 'Appointment enquiry submitted successfully.');
    }
}
