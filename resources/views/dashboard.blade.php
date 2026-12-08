<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f5; margin: 0; padding: 2rem; }
        h1 { margin-bottom: 1.5rem; }
        .cards { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem; }
        .card { background: white; padding: 1.5rem; border-radius: 8px; min-width: 160px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .value { font-size: 2rem; font-weight: bold; }
        .label { color: #666; }
        .actions { display: flex; gap: .75rem; align-items: center; margin-top: 1rem; }
        .actions form { margin: 0; }
        .actions button { background: none; border: none; color: #dc2626; cursor: pointer; padding: 0; font-size: 1rem; }
        .alert { background: #dcfce7; color: #166534; padding: .75rem 1rem; border-radius: 6px; margin-bottom: 1rem; max-width: 600px; }
    </style>
</head>
<body>
    <h1>Dashboard</h1>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    <a href="/stats/create">+ Ajouter une statistique</a>

    <div class="cards">
        @foreach ($stats as $stat)
            <div class="card">
                <div class="value">{{ $stat->value }}</div>
                <div class="label">{{ $stat->label }}</div>

                <div class="actions">
                    <a href="/stats/{{ $stat->id }}/edit">Modifier</a>

                    <form method="POST" action="/stats/{{ $stat->id }}" onsubmit="return confirm('Supprimer cette statistique ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div style="max-width: 600px; margin-top: 40px;">
        <canvas id="statsChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($stats->pluck('label'));
        const values = @json($stats->pluck('value'));

        new Chart(document.getElementById('statsChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Statistiques',
                    data: values,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                }]
            },
        });
    </script>
</body>
</html>