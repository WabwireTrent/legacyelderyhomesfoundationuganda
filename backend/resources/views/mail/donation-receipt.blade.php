<x-mail::message>
# Thank you for your gift, {{ $donorName }}

Your generous donation to **Legacy Elderly Homes Foundation Uganda Limited**
has been received with gratitude. Because of you, an elder will eat, visit
a clinic, or feel remembered this week.

## Your donation

- **Receipt number:** {{ $donation->receipt_no }}
- **Amount:** {{ number_format($donation->amount, 0) }} {{ $donation->currency }}
- **Reference:** {{ $donation->transaction_reference }}
- **Date received:** {{ $donation->received_at->format('j F Y, g:ia') }}
- **Method:** {{ ucwords(str_replace('_', ' ', $donation->payment_method)) }}

Keep this email for your records. You can also download your receipt any
time from your donor portal.

<x-mail::button :url="config('app.url')">
Visit our website
</x-mail::button>

**With dignity, we care.**<br>
The Legacy Elderly Homes Team
</x-mail::message>
