<!DOCTYPE html>
<html>

<head>
    <title>Connexion réussie</title>
</head>

<body>

    <h2>Connexion réussie</h2>

    <p>Bienvenue {{ $user->name }}</p>

    <p>Email : {{ $user->email }}</p>

    <a href="/">Aller à l'accueil</a><br>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>

</body>

</html>
