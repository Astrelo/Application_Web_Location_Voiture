<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">
<style>
    body { font-family: 'Helvetica Neue', sans-serif; background: #f5f5f5; }
    .container { max-width:600px; margin:40px auto; background:#fff; border-radius:12px; overflow:hidden; }
    .header { background:#0D0D0D; padding:30px 40px; text-align:center; }
    .logo { font-size:28px; letter-spacing:8px; color:#C8A97E; text-transform:uppercase; }
    .body { padding:40px; }
    .status-badge { display:inline-block; padding:6px 16px; border-radius:20px; font-size:13px; font-weight:600; letter-spacing:1px; text-transform:uppercase; }
    .footer { padding:24px; text-align:center; font-size:12px; color:#9ca3af; background:#f9f9f9; }
</style>
</head>
<body>
<div class="container">
    <div class="header"><div class="logo">RENC</div></div>
    <div class="body">
        <h2 style="color:#1a1a1a;">Reservation Status Update</h2>
        <p style="color:#6b7280;">Hi <strong>{{ $rental->user->name }}</strong>, your reservation <strong>#{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</strong> status has changed.</p>

        <div style="display:flex;align-items:center;gap:16px;margin:24px 0;padding:20px;background:#f9f9f9;border-radius:12px;">
            <div>
                <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;">From</div>
                <span class="status-badge" style="background:#f3f4f6;color:#6b7280;">{{ ucfirst($oldStatus) }}</span>
            </div>
            <div style="font-size:20px;color:#C8A97E;">→</div>
            <div>
                <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;">To</div>
                <span class="status-badge" style="
                    {{ $rental->status === 'confirmed' ? 'background:#dcfce7;color:#16a34a;' : '' }}
                    {{ $rental->status === 'active'    ? 'background:#dbeafe;color:#2563eb;' : '' }}
                    {{ $rental->status === 'completed' ? 'background:#f3f4f6;color:#6b7280;' : '' }}
                    {{ $rental->status === 'cancelled' ? 'background:#fee2e2;color:#dc2626;' : '' }}
                ">{{ ucfirst($rental->status) }}</span>
            </div>
        </div>

        <div style="padding:16px 0;border-top:1px solid #f0f0f0;">
            <div style="font-size:14px;color:#6b7280;margin-bottom:4px;">Vehicle</div>
            <div style="font-size:16px;font-weight:600;">{{ $rental->car->full_name }}</div>
        </div>

        <div style="text-align:center;margin-top:28px;">
            <a href="{{ route('client.rentals.show', $rental) }}"
               style="display:inline-block;background:#C8A97E;color:#000;padding:14px 32px;border-radius:50px;text-decoration:none;font-weight:600;font-size:14px;">
                View Reservation →
            </a>
        </div>
    </div>
    <div class="footer">Renc Luxury · info@renc.com · © {{ date('Y') }}</div>
</div>
</body>
</html>