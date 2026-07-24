<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica Neue', sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: #0D0D0D; padding: 40px; text-align: center; }
        .logo { font-size: 32px; letter-spacing: 10px; color: #C8A97E; text-transform: uppercase; font-weight: 300; }
        .body { padding: 40px; }
        h2 { color: #1a1a1a; font-size: 24px; margin-bottom: 8px; }
        .car-box { background: #f9f9f9; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; margin: 24px 0; }
        .car-img { width: 120px; height: 80px; object-fit: cover; border-radius: 8px; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .detail-label { color: #6b7280; }
        .detail-value { color: #1a1a1a; font-weight: 500; }
        .price-box { background: #0D0D0D; color: #C8A97E; padding: 20px; border-radius: 12px; text-align: center; margin: 24px 0; }
        .price { font-size: 32px; font-weight: 700; }
        .btn { display: inline-block; background: #C8A97E; color: #000; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 14px; letter-spacing: 1px; text-transform: uppercase; }
        .footer { background: #f9f9f9; padding: 24px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">RENC</div>
        </div>
        <div class="body">
            <h2>✅ Reservation Confirmed!</h2>
            <p style="color:#6b7280;">Dear <strong>{{ $rental->user->name }}</strong>, your reservation has been confirmed.</p>

            <div class="car-box">
                <img class="car-img" src="{{ $rental->car->image }}">
                <div>
                    <div style="font-size:18px;font-weight:600;color:#1a1a1a;">{{ $rental->car->full_name }}</div>
                    <div style="color:#C8A97E;font-size:14px;">{{ $rental->car->year }} · {{ ucfirst($rental->car->fuel) }}</div>
                </div>
            </div>

            <div class="detail-row"><span class="detail-label">Reservation #</span><span class="detail-value">#{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</span></div>
            <div class="detail-row"><span class="detail-label">Pick Up Date</span><span class="detail-value">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span></div>
            <div class="detail-row"><span class="detail-label">Return Date</span><span class="detail-value">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span></div>
            <div class="detail-row"><span class="detail-label">Duration</span><span class="detail-value">{{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days</span></div>
            <div class="detail-row"><span class="detail-label">Location</span><span class="detail-value">{{ $rental->pickup_location }}</span></div>

            <div class="price-box">
                <div style="font-size:12px;letter-spacing:3px;opacity:0.7;text-transform:uppercase;margin-bottom:8px;">Total Amount</div>
                <div class="price">${{ number_format($rental->total_price, 0) }}</div>
            </div>

            <div style="text-align:center;">
                <a href="{{ route('client.rentals.show', $rental) }}" class="btn">View My Reservation</a>
            </div>
        </div>
        <div class="footer">
            Renc Luxury Car Rental · Via Montenapoleone, 12 · Milan, Italy<br>
            info@renc.com · © {{ date('Y') }} Renc
        </div>
    </div>
</body>
</html>