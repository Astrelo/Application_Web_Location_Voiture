<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription – Renc Luxury Car Rental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1506368249639-73a05a6bb648?q=80&w=1974&auto=format') center/cover no-repeat fixed;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(245,242,238,0.85) 0%, rgba(255,255,255,0.7) 100%);
            z-index: 0;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(200, 169, 126, 0.5);
            border-radius: 32px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
        }
        .auth-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 40px -12px rgba(0,0,0,0.15);
        }
        .input-field {
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(200,169,126,0.3);
            transition: all 0.3s ease;
            padding: 1rem 1rem 1rem 2.75rem;
            color: #1A1A18;
            width: 100%;
            border-radius: 16px;
        }
        .input-field:focus {
            border-color: #C8A97E;
            outline: none;
            box-shadow: 0 0 0 3px rgba(200,169,126,0.2);
            background: white;
        }
        .input-field::placeholder {
            color: #9CA3AF;
            font-weight: normal;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #C8A97E;
            width: 1.25rem;
            height: 1.25rem;
            opacity: 0.8;
        }
        .relative {
            position: relative;
        }
        .btn-gold {
            background: linear-gradient(135deg, #C8A97E 0%, #B8925E 100%);
            transition: all 0.3s ease;
            color: white;
            font-weight: 600;
            padding: 0.85rem 1.5rem;
            border-radius: 16px;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #D4B48C 0%, #C8A97E 100%);
            transform: scale(1.02);
            box-shadow: 0 10px 20px -5px rgba(200,169,126,0.4);
        }
        .gold-link {
            color: #B8925E;
            transition: color 0.2s;
            font-weight: 500;
        }
        .gold-link:hover {
            color: #8B6B42;
            text-decoration: underline;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .error-message {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            color: #dc2626;
        }
        .text-cream {
            color: #3A2C22;
        }
        .text-cream\/60 {
            color: #6B5540;
        }
        .text-cream\/40 {
            color: #A28B72;
        }
        .hover\:text-gold:hover {
            color: #B8925E;
        }
        /* Suppression du label, tout est dans le placeholder */
        .mb-5 {
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-4 relative z-10">
    <div class="max-w-md w-full animate-fade-up">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="font-serif font-light text-3xl md:text-4xl tracking-[.3em] uppercase text-cream inline-block hover:text-gold transition">renc</a>
            <p class="text-cream/60 text-sm mt-2 tracking-wide">Créer votre compte</p>
        </div>

        <!-- Register Card -->
        <div class="auth-card p-6 md:p-8 shadow-2xl">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-5 relative">
                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="input-field" placeholder="Nom complet">
                    @error('name')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-5 relative">
                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="input-field" placeholder="Adresse e-mail">
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-5 relative">
                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="input-field" placeholder="Mot de passe">
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6 relative">
                    <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="input-field" placeholder="Confirmer le mot de passe">
                    @error('password_confirmation')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a class="gold-link text-sm" href="{{ route('login') }}">
                        Déjà inscrit ?
                    </a>
                    <button type="submit" class="btn-gold">
                        S'inscrire
                    </button>
                </div>
            </form>
        </div>

        <!-- Back to home -->
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-cream/40 text-sm hover:text-gold transition inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>