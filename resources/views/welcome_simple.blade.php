<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediCare - Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f0f0f0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 10px;
        }
        .nav-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid;
        }
        .btn-primary {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .btn-secondary {
            background: white;
            color: #667eea;
            border-color: #667eea;
        }
        .status {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .auth-status {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏥 MediCare</div>
            <h1>Page de Test</h1>
        </div>

        <div class="status">
            <strong>Status de la page :</strong> Cette page est une version simplifiée pour tester les boutons de connexion et d'inscription.
        </div>

        <div class="auth-status">
            <strong>État d'authentification :</strong>
            @auth
                ✅ Vous êtes connecté en tant que : {{ auth()->user()->email }} ({{ auth()->user()->role }})
            @else
                ❌ Vous n'êtes PAS connecté
            @endauth
        </div>

        <div class="nav-buttons">
            @auth
                <a href="{{ url('/home') }}" class="btn btn-primary">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary">Connexion</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">Inscription</a>
                @endif
            @endauth
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <h3>Test des routes :</h3>
            <p><strong>Route login :</strong> {{ route('login') }}</p>
            <p><strong>Route register :</strong> {{ route('register') }}</p>
            <p><strong>Route home :</strong> {{ route('home') }}</p>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ url('/') }}" class="btn btn-primary">Retour à la page d'accueil normale</a>
        </div>
    </div>
</body>
</html> 