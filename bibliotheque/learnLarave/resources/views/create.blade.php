<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
</head>
<body>

<h1>➕ Ajouter un livre</h1>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <label>Titre</label><br>
    <input type="text" name="title"><br><br>


    <label>description</label><br>
    <input type="text" name="description"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('books.index') }}">⬅ Retour</a>

</body>
</html>
