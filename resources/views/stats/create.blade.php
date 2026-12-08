<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une statistique</title>
</head>
<body>
    <h1>Ajouter une statistique</h1>

    <form method="POST" action="/stats">
        @csrf

        <div>
            <label for="label">Libellé</label>
            <input type="text" id="label" name="label" value="{{ old('label') }}">
            @error('label')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="value">Valeur</label>
            <input type="number" id="value" name="value" value="{{ old('value') }}">
            @error('value')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Enregistrer</button>
    </form>

    <a href="/dashboard">Retour au dashboard</a>
</body>
</html>