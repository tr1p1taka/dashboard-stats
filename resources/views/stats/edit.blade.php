<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une statistique</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f5; margin: 0; padding: 2rem; }
        form { background: white; padding: 1.5rem; border-radius: 8px; max-width: 400px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        label { display: block; margin-top: 1rem; }
        input { width: 100%; padding: .5rem; margin-top: .25rem; box-sizing: border-box; }
        button { margin-top: 1.5rem; padding: .6rem 1.2rem; cursor: pointer; }
        .error { color: red; font-size: .9rem; }
    </style>
</head>
<body>
    <h1>Modifier « {{ $stat->label }} »</h1>

    <form method="POST" action="/stats/{{ $stat->id }}">
        @csrf
        @method('PUT')

        <label for="label">Libellé</label>
        <input type="text" id="label" name="label" value="{{ old('label', $stat->label) }}">
        @error('label') <p class="error">{{ $message }}</p> @enderror

        <label for="value">Valeur</label>
        <input type="number" id="value" name="value" value="{{ old('value', $stat->value) }}">
        @error('value') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="/dashboard">← Retour au dashboard</a></p>
</body>
</html>