<x-mail::message>
# Your Booking is Confirmed!

Hello {{ $booking->user->name }},

Thank you for booking with GoLocal Explorer! We're excited to have you. Here are the details of your upcoming tour:

**Tour:** {{ $booking->tour->title }}
**Location:** {{ $booking->tour->location }}
**Date:** {{ $booking->booking_date->format('F j, Y') }}
**Participants:** {{ $booking->number_of_participants }}
**Total Price:** ${{ number_format($booking->total_price, 2) }}

You can view your booking details and manage your trip by clicking the button below.

<x-mail::button :url="route('bookings.index', ['locale' => 'en'])">
View My Bookings
</x-mail::button>

We look forward to seeing you!

Thanks,<br>
The {{ config('app.name') }} Team
</x-mail::message>
