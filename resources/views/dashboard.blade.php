<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <a href="/stats/create">+ Ajouter une statistique</a>
    <style>
        body { font-family: sans-serif; background: #f4f4f5; margin: 0; padding: 2rem; }
        h1 { margin-bottom: 1.5rem; }
        .cards { display: flex; gap: 1rem; }
        .card { background: white; padding: 1.5rem; border-radius: 8px; min-width: 160px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .value { font-size: 2rem; font-weight: bold; }
        .label { color: #666; }
    </style>
</head>
<body>
    <h1>Dashboard</h1>
    <div class="cards">
        @foreach ($stats as $stat)
            <div class="card">
                <div class="value">{{ $stat['value'] }}</div>
                <div class="label">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>
</body>
</html>