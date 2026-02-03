<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livres</title>
    <style>
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>

<h1>📚 Liste des livres</h1>

<a href="{{ route('books.create') }}">➕ Ajouter un livre</a>

<table>
    <thead>
        <tr>
            <th>Titre</th>
           
            <th>description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                
                <td>{{ $book->description}}</td>
                <td>
                    <a href="fromEdit/{{$book->id}}"> Modifier</a>
                     

                    <form action="{{ route('books.destroy', $book->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"> Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Aucun livre pour le moment</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
