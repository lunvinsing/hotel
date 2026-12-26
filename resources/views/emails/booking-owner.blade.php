<x-mail::message>
# New Booking

A new confirmed booking was received for **{{ $booking->roomType->title }}**.

**Guest:** {{ $booking->guest_name }}  
**Email:** {{ $booking->guest_email }}  
**Phone:** {{ $booking->guest_phone }}  
**Check-in:** {{ $booking->check_in->format('d M Y') }}  
**Check-out:** {{ $booking->check_out->format('d M Y') }}  
**Room:** {{ $booking->room?->title }}  
**Guests:** {{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
