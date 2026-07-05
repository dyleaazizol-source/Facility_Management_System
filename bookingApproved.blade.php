<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Approved</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <div style="max-width:600px; margin:30px auto; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

        <!-- Header -->
        <div style="background:#2c3e50; color:#ffffff; padding:20px; text-align:center;">
            <h2 style="margin:0;">Booking Approved 🎉</h2>
            <p style="margin:5px 0 0; font-size:14px;">Bella Vista Langkawi Resort</p>
        </div>

        <!-- Body -->
        <div style="padding:25px; color:#333333;">

            <p>Dear <strong>{{ $booking->guest->FullName }}</strong>,</p>

            <p>Your booking has been <strong style="color:green;">approved</strong>. Here are your booking details:</p>

            <div style="background:#f8f9fb; padding:15px; border-radius:8px; margin:15px 0;">
                <p><strong>Booking ID:</strong> {{ $booking->BookingID }}</p>
                <p><strong>Facility:</strong> {{ $booking->facility->FacilityName ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ $booking->BookingDate }}</p>
                <p><strong>Time:</strong> {{ $booking->BookingTime }}</p>
                <p><strong>Status:</strong> <span style="color:green; font-weight:bold;">Approved</span></p>
            </div>

            <p style="margin-top:20px;">
                Please arrive on time and present this email during check-in.
            </p>

            <p>Thank you for choosing our facility. We look forward to serving you.</p>

        </div>

        <!-- Footer -->
        <div style="background:#f1f1f1; text-align:center; padding:15px; font-size:12px; color:#777;">
            © {{ date('Y') }} Bella Vista Langkawi Resort. All rights reserved.
        </div>

    </div>

</body>
</html>
