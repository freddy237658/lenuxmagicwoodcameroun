<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update</title>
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

        <h1>mise a jour</h1>
        <div class="form">
            <form action="/traitement_update" method="POST">
             @csrf
            @method('PUT')
            <input type="text" name="id" value="{{ $eleve->id }}" style="display: none">

                <label for="nom">Nom:</label>
                <input type="text" name="nom" id="nom" value="{{$eleve->nom}} "> <br><br>
                
                <label for="prenom">Prénom:</label>
                <input type="text" name="prenom" id="prenom" value="{{$eleve->prenom}} "> <br><br>

                <label for="classe">Classe:</label>
                <input type="text" name="classe" id="classe" value="{{$eleve->classe}} "> <br><br>

                <label for="mot_de_passe">mot_de_passe:</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" value="{{$eleve->mot_de_passe}} "> <br><br>

                <nav>
                    <input type="submit" value="Valider">
                    <input type="reset" value="Effacer">
                </nav>

</body>
</html>