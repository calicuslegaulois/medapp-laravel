<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sélectionner une Spécialité - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #2d3748;
            min-height: 100vh;
        }
        
        .header { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #2d3748; 
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .nav { display: flex; justify-content: space-between; align-items: center; }
        .logo { 
            font-size: 1.75rem; 
            font-weight: 700; 
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .btn { 
            padding: 0.75rem 1.5rem; 
            border-radius: 12px; 
            text-decoration: none; 
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .btn-primary { 
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: white; 
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary { 
            background: rgba(45, 55, 72, 0.1); 
            color: #4a5568; 
            border: 1px solid rgba(45, 55, 72, 0.2);
        }
        .btn:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .main-content { padding: 3rem 0; }
        
        .card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .card-title { 
            font-size: 2rem; 
            font-weight: 700; 
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-align: center;
            justify-content: center;
        }
        
        .specialties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .specialty-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        .specialty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .specialty-card .icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        
        .specialty-card h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        
        .specialty-card p {
            color: #4a5568;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .alert {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .alert-info { 
            background: linear-gradient(135deg, #ebf8ff, #bee3f8); 
            color: #2a4365; 
            border: 2px solid #63b3ed; 
        }
        .alert-danger { 
            background: linear-gradient(135deg, #fff5f5, #fed7d7); 
            color: #742a2a; 
            border: 2px solid #fc8181; 
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-stethoscope"></i>
                    MediCare - Sélectionner une Spécialité
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-stethoscope"></i>
                    Choisissez votre Spécialité
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Consultation Spécialisée :</strong><br>
                        Sélectionnez la spécialité qui correspond à votre problème de santé. Vous pourrez ensuite choisir le spécialiste et le créneau horaire.
                    </div>
                </div>

                <div class="specialties-grid">
                    @foreach($specialties as $specialty)
                        <a href="{{ route('appointments.create-specialist', ['specialty' => $specialty]) }}" class="specialty-card">
                            <div class="icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h3>{{ ucfirst($specialty) }}</h3>
                            <p>Consultation avec un spécialiste en {{ strtolower($specialty) }}</p>
                        </a>
                    @endforeach
                </div>

                @if($specialties->isEmpty())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong>Aucune spécialité disponible :</strong><br>
                            Il n'y a actuellement aucun spécialiste disponible. Veuillez réessayer plus tard ou choisir une consultation générale.
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 