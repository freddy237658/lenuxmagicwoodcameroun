<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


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

    
    <h3>Liste des élèves</h3>

    {{-- Tableau des élèves --}}
    <table class="table table-bordered" border="1" >
        <thead class="table-dark">
            <tr>
                <th>id</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          @foreach($eleves as $eleve)
            <tr>
                <th>{{$eleve->id}}</th>
                <th>{{$eleve->nom}}</th>
                <th>{{$eleve->prenom}}</th>
                <th>{{$eleve->classe}}</th>
               <th>
                <a href="/supprimer/{{$eleve->id}}">supprimer</a>
                <a href="/eleves/update/{{$eleve->id}}">modifier</a>
               </th>
            </tr>
          @endforeach
        </tbody>
    </table>


</body>
</html>