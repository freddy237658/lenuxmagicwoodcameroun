<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ 'style.css' }}">
    <title>index</title>
</head>
<body>
    <div class="contenu">

<ul>
     @foreach ($errors->all() as $error)
        <li class="alert alert-danger">{{ $error }}</li>
     @endforeach
</ul>

 @if(session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
  @endif

        <h1>inscriptions</h1>
        <div class="form">
            <form action="/inscription" method="POST">
             @csrf

                <label for="nom">Nom:</label>
                <input type="text" name="nom" id="nom" > <br><br>
                
                <label for="prenom">Prénom:</label>
                <input type="text" name="prenom" id="prenom"> <br><br>

                <label for="classe">Classe:</label>
                <input type="text" name="classe" id="classe"> <br><br>

                <label for="mot_de_passe">mot_de_passe:</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe"> <br><br>

                <nav>
                    <input type="submit" value="Valider">
                    <input type="reset" value="Effacer">
                </nav>


            </form>

            <p>déja un compte? <a href="/connexion"> se connecter</a></p>

        </div>
    </div>
</body>
</html>