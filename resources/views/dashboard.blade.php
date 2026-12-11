<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <div style="text-align: right; margin-bottom: 15px;">
        @auth
            <span>Connecté : <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-left: 10px;">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Connexion Admin</a>
        @endguest
    </div>

    <h1>Dashboard</h1>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div id="message"></div>

    @auth
        <form id="addForm" style="display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:1rem;">
            <input type="text" id="label" placeholder="Libellé" required>
            <input type="number" id="value" placeholder="Valeur" min="0" required>
            <button type="submit">Ajouter</button>
        </form>
        <div id="error" style="color:#dc2626;"></div>
    @endauth

    <div class="cards" id="cards"></div>

    <div style="max-width: 600px; margin-top: 40px;">
        <label for="chartType">Type de graphique :</label>
        <select id="chartType">
            <option value="bar">Barres</option>
            <option value="line">Courbe</option>
            <option value="pie">Camembert</option>
            <option value="doughnut">Anneau</option>
            <option value="polarArea">Aire polaire</option>
            <option value="radar">Radar</option>
        </select>
        <canvas id="statsChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const isAuthenticated = @json(auth()->check());
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
        };

        const palette = [
            '#36a2eb', '#ff6384', '#ffcd56', '#4bc0c0', '#9966ff',
            '#ff9f40', '#2ecc71', '#e74c3c', '#8e44ad', '#16a085',
        ];

        let chart = null;
        let currentStats = [];
        const savedType = localStorage.getItem('chartType') || 'bar';
        document.getElementById('chartType').value = savedType;

        function buildChart(type) {
            if (chart) chart.destroy();

            const multiColor = ['pie', 'doughnut', 'polarArea'].includes(type);
            const colors = currentStats.map((_, i) => palette[i % palette.length]);

            chart = new Chart(document.getElementById('statsChart'), {
                type: type,
                data: {
                    labels: currentStats.map(s => s.label),
                    datasets: [{
                        label: 'Statistiques',
                        data: currentStats.map(s => s.value),
                        backgroundColor: multiColor ? colors : 'rgba(54, 162, 235, 0.6)',
                        borderColor: multiColor ? '#ffffff' : 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        fill: type === 'radar',
                    }]
                },
            });
        }

        document.getElementById('chartType').addEventListener('change', (e) => {
            localStorage.setItem('chartType', e.target.value);
            buildChart(e.target.value);
        });

        function showMessage(text) {
            const box = document.getElementById('message');
            box.innerHTML = '<div class="alert"></div>';
            box.firstChild.textContent = text;
            setTimeout(() => box.innerHTML = '', 3000);
        }

        function render(stats) {
            const cards = document.getElementById('cards');
            cards.innerHTML = '';

            stats.forEach(stat => {
                const card = document.createElement('div');
                card.className = 'card';

                const value = document.createElement('div');
                value.className = 'value';
                value.textContent = stat.value;

                const label = document.createElement('div');
                label.className = 'label';
                label.textContent = stat.label;

                card.append(value, label);

                if (isAuthenticated) {
                    const actions = document.createElement('div');
                    actions.className = 'actions';

const edit = document.createElement('button');
edit.type = 'button';
edit.textContent = 'Modifier';
edit.style.cssText = 'background:none;border:none;color:#2563eb;cursor:pointer;padding:0;font-size:1rem;';
edit.addEventListener('click', () => editStat(card, stat));

                    const del = document.createElement('button');
                    del.type = 'button';
                    del.textContent = 'Supprimer';
                    del.style.cssText = 'background:none;border:none;color:#dc2626;cursor:pointer;padding:0;font-size:1rem;';
                    del.addEventListener('click', () => deleteStat(stat.id));

                    actions.append(edit, del);
                    card.append(actions);
                }

                cards.append(card);
            });

            currentStats = stats;
            buildChart(document.getElementById('chartType').value);
        }

        async function loadStats() {
            const response = await fetch('/stats/data', { headers });
            render(await response.json());
        }

        async function deleteStat(id) {
            if (!confirm('Supprimer cette statistique ?')) return;
            await fetch('/stats/' + id, { method: 'DELETE', headers });
            showMessage('Statistique supprimée 🗑️');
            loadStats();
        }
function editStat(card, stat) {
    card.innerHTML = '';

    const labelInput = document.createElement('input');
    labelInput.type = 'text';
    labelInput.value = stat.label;

    const valueInput = document.createElement('input');
    valueInput.type = 'number';
    valueInput.min = 0;
    valueInput.value = stat.value;

    const errorBox = document.createElement('div');
    errorBox.style.color = '#dc2626';

    const save = document.createElement('button');
    save.type = 'button';
    save.textContent = 'Enregistrer';

    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.textContent = 'Annuler';
    cancel.addEventListener('click', loadStats);

    save.addEventListener('click', async () => {
        errorBox.textContent = '';

        const response = await fetch('/stats/' + stat.id, {
            method: 'PUT',
            headers,
            body: JSON.stringify({
                label: labelInput.value,
                value: valueInput.value,
            }),
        });

        if (response.status === 422) {
            const data = await response.json();
            errorBox.textContent = Object.values(data.errors).flat().join(' ');
            return;
        }

        showMessage('Statistique modifiée ✏️');
        loadStats();
    });

    const actions = document.createElement('div');
    actions.className = 'actions';
    actions.append(save, cancel);

    card.append(labelInput, valueInput, errorBox, actions);
}
        const addForm = document.getElementById('addForm');
        if (addForm) {
            addForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const error = document.getElementById('error');
                error.textContent = '';

                const response = await fetch('/stats', {
                    method: 'POST',
                    headers,
                    body: JSON.stringify({
                        label: document.getElementById('label').value,
                        value: document.getElementById('value').value,
                    }),
                });

                if (response.status === 422) {
                    const data = await response.json();
                    error.textContent = Object.values(data.errors).flat().join(' ');
                    return;
                }

                e.target.reset();
                showMessage('Statistique ajoutée ✅');
                loadStats();
            });
        }

        loadStats();
    </script>
</body>
</html>