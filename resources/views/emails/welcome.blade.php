<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica Neue', sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #0D0D0D 0%, #1A1A18 100%); padding: 60px 40px; text-align: center; }
        .logo { font-size: 40px; letter-spacing: 12px; color: #C8A97E; text-transform: uppercase; }
        .tagline { color: rgba(245,242,238,0.5); font-size: 12px; letter-spacing: 4px; margin-top: 8px; text-transform: uppercase; }
        .body { padding: 40px; }
        .btn { display: inline-block; background: #C8A97E; color: #000; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 14px; }
        .footer { background: #f9f9f9; padding: 24px; text-align: center; font-size: 12px; color: #9ca3af; }
        .feature { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .feature-icon { width: 36px; height: 36px; background: #C8A97E20; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">RENC</div>
            <div class="tagline">Luxury Car Rental · Italy</div>
        </div>
        <div class="body">
            <h2 style="color:#1a1a1a;">Welcome, {{ $user->name }}! 🎉</h2>
            <p style="color:#6b7280;line-height:1.6;">You've joined the Renc family. Explore our exclusive fleet of luxury vehicles available in Milan, Rome, Florence and Venice.</p>

            <div class="feature"><div class="feature-icon">🚗</div><div><strong>Premium Fleet</strong><br><small style="color:#9ca3af;">Ferrari, Lamborghini, Rolls-Royce and more</small></div></div>
            <div class="feature"><div class="feature-icon">📍</div><div><strong>4 Locations</strong><br><small style="color:#9ca3af;">Milan · Rome · Florence · Venice</small></div></div>
            <div class="feature"><div class="feature-icon">⚡</div><div><strong>Instant Confirmation</strong><br><small style="color:#9ca3af;">Book online in minutes</small></div></div>
            <div class="feature"><div class="feature-icon">💎</div><div><strong>Loyalty Rewards</strong><br><small style="color:#9ca3af;">Earn points on every rental</small></div></div>

            <div style="text-align:center; margin-top:32px;">
                <a href="{{ route('client.cars.index') }}" class="btn">Browse Our Fleet →</a>
            </div>
        </div>
        <div class="footer">
            Renc Luxury Car Rental · info@renc.com · © {{ date('Y') }}
        </div>
    </div>
</body>
</html>