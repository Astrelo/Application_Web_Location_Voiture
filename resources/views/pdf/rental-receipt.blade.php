<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; background: #fff; color: #1a1a1a; font-size: 13px; }
        .header { background: #0D0D0D; padding: 30px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #C8A97E; font-size: 28px; letter-spacing: 8px; text-transform: uppercase; }
        .receipt-title { color: #fff; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; opacity: 0.6; }
        .body { padding: 40px; }
        .receipt-id { font-size: 22px; font-weight: bold; color: #0D0D0D; margin-bottom: 6px; }
        .status-badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 11px; background: #C8A97E22; color: #C8A97E; border: 1px solid #C8A97E44; text-transform: uppercase; letter-spacing: 1px; }
        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 24px 0; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px; }
        .section-title { font-size: 10px; text-transform: uppercase; letter-spacing: 2px; color: #9ca3af; margin-bottom: 12px; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f3f4f6; }
        .info-label { color: #6b7280; font-size: 12px; }
        .info-value { color: #1a1a1a; font-size: 12px; font-weight: 500; }
        .car-box { background: #f9fafb; border-radius: 12px; padding: 16px; display: flex; gap: 16px; margin-bottom: 24px; }
        .car-img { width: 120px; height: 75px; object-fit: cover; border-radius: 8px; }
        .car-info h3 { font-size: 16px; color: #0D0D0D; margin-bottom: 4px; }
        .car-info p { font-size: 11px; color: #6b7280; }
        .price-box { background: #0D0D0D; border-radius: 12px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; }
        .price-label { color: rgba(255,255,255,0.5); font-size: 11px; text-transform: uppercase; letter-spacing: 2px; }
        .price-value { color: #C8A97E; font-size: 28px; font-weight: bold; }
        .footer { background: #f9fafb; padding: 20px 40px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
        .qr-box { text-align: center; margin: 20px 0; }
        .qr-code { font-size: 10px; color: #9ca3af; border: 1px dashed #d1d5db; padding: 12px; border-radius: 8px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">RENC</div>
        <div class="receipt-title">Rental Receipt</div>
    </div>

    <div class="body">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px;">
            <div>
                <div class="receipt-id">Receipt #{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</div>
                <span class="status-badge">{{ ucfirst($rental->status) }}</span>
            </div>
            <div style="text-align:right; font-size:12px; color:#6b7280;">
                <div>Issued: {{ now()->format('d M Y') }}</div>
                <div>Renc Luxury Car Rental</div>
                <div>Italy</div>
            </div>
        </div>

        <hr class="divider">

        {{-- Car details --}}
        <p class="section-title">Vehicle</p>
        <div class="car-box">
            <img class="car-img" src="{{ $rental->car->image }}">
            <div class="car-info">
                <h3>{{ $rental->car->full_name }}</h3>
                <p>{{ $rental->car->year }} · {{ ucfirst($rental->car->transmission) }} · {{ ucfirst($rental->car->fuel) }}</p>
                @if($rental->car->horsepower)
                <p style="margin-top:4px;">{{ $rental->car->horsepower }} HP @if($rental->car->drive_type) · {{ $rental->car->drive_type }} @endif</p>
                @endif
                <p style="margin-top:8px; color:#C8A97E; font-weight:600;">${{ number_format($rental->car->price_per_day, 0) }}/day</p>
            </div>
        </div>

        {{-- Client + Booking info --}}
        <div class="grid-2">
            <div>
                <p class="section-title">Client Information</p>
                <div class="info-row"><span class="info-label">Name</span><span class="info-value">{{ $rental->user->name }}</span></div>
                <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $rental->user->email }}</span></div>
            </div>
            <div>
                <p class="section-title">Booking Details</p>
                <div class="info-row"><span class="info-label">Pick Up</span><span class="info-value">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</span></div>
                <div class="info-row"><span class="info-label">Return</span><span class="info-value">{{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</span></div>
                <div class="info-row"><span class="info-label">Duration</span><span class="info-value">{{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days</span></div>
                @if($rental->pickup_location)
                <div class="info-row"><span class="info-label">Location</span><span class="info-value">{{ $rental->pickup_location }}</span></div>
                @endif
            </div>
        </div>

        {{-- QR / Reference --}}
        <div class="qr-box">
            <div class="qr-code">
                Reference: RENC-{{ strtoupper(substr(md5($rental->id . $rental->user_id), 0, 10)) }}<br>
                Present this receipt when picking up your vehicle
            </div>
        </div>

        {{-- Total --}}
        <div class="price-box">
            <div>
                <div class="price-label">Total Amount</div>
                <div style="color:rgba(255,255,255,0.4); font-size:11px; margin-top:2px;">
                    {{ \Carbon\Carbon::parse($rental->start_date)->diffInDays($rental->end_date) }} days × ${{ number_format($rental->car->price_per_day, 0) }}/day
                </div>
            </div>
            <div class="price-value">${{ number_format($rental->total_price, 0) }}</div>
        </div>
    </div>

    <div class="footer">
        Renc Luxury Car Rental · Via Montenapoleone, 12 · Milan, Italy · info@renc.com<br>
        <span style="margin-top:4px; display:block;">Thank you for choosing Renc. Please present this receipt at pickup.</span>
    </div>
</body>
</html>