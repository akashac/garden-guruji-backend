@component('mail::message')
    # New Enquiry

    **From:** {{ $enquiry->name }} ({{ $enquiry->email }})
    **Phone:** {{ $enquiry->phone ?? '—' }}
    **Order ID:** {{ $enquiry->order_id ?? '—' }}

    **Subject:** {{ $enquiry->subject }}

    **Message:**
    {{ $enquiry->message }}

@endcomponent
