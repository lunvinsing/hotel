<x-mail::message>
# Booking Confirmed

Dear {{ $booking->guest_name }},

Your booking is confirmed. We look forward to welcoming you.

**Room type:** {{ $booking->roomType->title }}  
**Check-in:** {{ $booking->check_in->format('d M Y') }}  
**Check-out:** {{ $booking->check_out->format('d M Y') }}  
**Guests:** {{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)  
Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
