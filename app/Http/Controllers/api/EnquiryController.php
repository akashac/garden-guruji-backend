<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Mail;
// use App\Mail\EnquirySubmitted;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required','string','max:120'],
            'email'   => ['required','email','max:150'],
            'phone'   => ['nullable','string','max:30'],
            'order_id'=> ['nullable','string','max:100'],
            'subject' => ['required','string','max:150'],
            'message' => ['required','string','min:10','max:5000'],
        ]);

        $enquiry = Enquiry::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone']   ?? null,
            'order_id'  => $data['order_id']?? null,
            'subject'   => $data['subject'],
            'message'   => $data['message'],
            'status'    => 'open',
        ]);

        // Optional: notify team via email
        // Mail::to(config('mail.from.address'))->send(new EnquirySubmitted($enquiry));

        return response()->json([
            'message'    => 'Enquiry submitted successfully.',
            'enquiry_id' => $enquiry->id,
        ], 201);
    }
}
