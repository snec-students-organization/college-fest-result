<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fest Home</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 24px;
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        .header { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 24px 32px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        .header h1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }
        .header-actions {
            display: flex;
            gap: 12px;
        }
        .btn { 
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
        }
        .btn-secondary:hover {
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        }
        .totals { 
            margin: 32px 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
        .card strong {
            display: block;
            color: #667eea;
            font-size: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .card .value {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
        }
        .card.team-a {
            border-left: 4px solid #3b82f6;
        }
        .card.team-b {
            border-left: 4px solid #ef4444;
        }
        .card.placement {
            border-left: 4px solid #10b981;
        }
        .charts-container { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 24px; 
            margin: 32px 0; 
        }
        .chart-wrapper { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px; 
            padding: 24px; 
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .chart-wrapper h3 {
            margin: 0 0 16px 0;
            color: #2d3748;
            font-size: 20px;
            font-weight: 600;
        }
        .table-wrapper {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
            margin: 32px 0;
        }
        table { 
            width: 100%; 
            border-collapse: collapse;
        }
        th { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        td { 
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            color: #4a5568;
        }
        tbody tr {
            transition: all 0.2s ease;
        }
        tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }
        .link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .charts-container { grid-template-columns: 1fr; }
            .header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            .header-actions .btn {
                width: 100%;
            }
            body { padding: 16px; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🏆 College Fest Results</h1>
        <div class="header-actions">
            <a class="btn" href="{{ route('results.create') }}">➕ Add Event Result</a>
            <a class="btn btn-secondary" href="{{ route('results.index') }}">⚙️ Manage Results</a>
        </div>
    </div>

    <div class="totals">
        <div class="card team-a">
            <strong>🥇 {{ $teamAName }} Total Points</strong>
            <span class="value">{{ $totalTeamA }}</span>
        </div>
        <div class="card team-b">
            <strong>🥇 {{ $teamBName }} Total Points</strong>
            <span class="value">{{ $totalTeamB }}</span>
        </div>
        <div class="card placement">
            <strong>🥇 First Place Wins</strong>
            <span class="value">{{ $teamAName }}: {{ $firstA }} | {{ $teamBName }}: {{ $firstB }}</span>
        </div>
        <div class="card placement">
            <strong>🥈 Second Place Wins</strong>
            <span class="value">{{ $teamAName }}: {{ $secondA }} | {{ $teamBName }}: {{ $secondB }}</span>
        </div>
        <div class="card placement">
            <strong>🥉 Third Place Wins</strong>
            <span class="value">{{ $teamAName }}: {{ $thirdA }} | {{ $teamBName }}: {{ $thirdB }}</span>
        </div>
    </div>

    <div class="charts-container">
        <div class="chart-wrapper">
            <h3 style="margin-top:0;">Total Points Comparison</h3>
            <canvas id="pointsChart"></canvas>
        </div>
        <div class="chart-wrapper">
            <h3 style="margin-top:0;">Placements Comparison</h3>
            <canvas id="placementsChart"></canvas>
        </div>
    </div>

    @if(count($results) > 0)
    <div class="chart-wrapper" style="margin-bottom: 24px;">
        <h3 style="margin-top:0;">Points by Event</h3>
        <canvas id="eventsChart"></canvas>
    </div>
    @endif

    <div class="table-wrapper">
        <h3 style="margin: 0 0 20px 0; color: #2d3748; font-size: 24px; font-weight: 600;">📊 Event Results</h3>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>🎯 Event</th>
                <th>{{ $teamAName }}</th>
                <th>{{ $teamBName }}</th>
                <th>🥇 1st</th>
                <th>🥈 2nd</th>
                <th>🥉 3rd</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($results as $result)
                <tr>
                    <td>{{ $result->id }}</td>
                    <td><strong>{{ $result->event_name }}</strong></td>
                    <td><strong>{{ $result->team_a_points }}</strong></td>
                    <td><strong>{{ $result->team_b_points }}</strong></td>
                    <td>{{ $result->first_place === 'A' ? $teamAName : ($result->first_place === 'B' ? $teamBName : '-') }}</td>
                    <td>{{ $result->second_place === 'A' ? $teamAName : ($result->second_place === 'B' ? $teamBName : '-') }}</td>
                    <td>{{ $result->third_place === 'A' ? $teamAName : ($result->third_place === 'B' ? $teamBName : '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #a0aec0;">No results yet. Add your first event result to get started!</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="text-align: center; margin-top: 24px;">
        <a class="link" href="{{ route('results.index') }}">→ View & Manage All Results</a>
    </div>
</div>

<script>
    // Points Comparison Chart
    const pointsCtx = document.getElementById('pointsChart');
    new Chart(pointsCtx, {
        type: 'bar',
        data: {
            labels: ['{{ $teamAName }}', '{{ $teamBName }}'],
            datasets: [{
                label: 'Total Points',
                data: [{{ $totalTeamA }}, {{ $totalTeamB }}],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderColor: ['#3b82f6', '#ef4444'],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#4a5568'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#4a5568',
                        font: {
                            weight: '600'
                        }
                    }
                }
            }
        }
    });

    // Placements Comparison Chart
    const placementsCtx = document.getElementById('placementsChart');
    new Chart(placementsCtx, {
        type: 'bar',
        data: {
            labels: ['1st Place', '2nd Place', '3rd Place'],
            datasets: [{
                label: '{{ $teamAName }}',
                data: [{{ $firstA }}, {{ $secondA }}, {{ $thirdA }}],
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: '#3b82f6',
                borderWidth: 2,
                borderRadius: 8
            }, {
                label: '{{ $teamBName }}',
                data: [{{ $firstB }}, {{ $secondB }}, {{ $thirdB }}],
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderColor: '#ef4444',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#4a5568',
                        font: {
                            weight: '600'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#4a5568'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#4a5568',
                        font: {
                            weight: '600'
                        }
                    }
                }
            }
        }
    });

    @if(count($results) > 0)
    // Points by Event Chart
    const eventsCtx = document.getElementById('eventsChart');
    const eventNames = @json($results->pluck('event_name')->toArray());
    const teamAPoints = @json($results->pluck('team_a_points')->toArray());
    const teamBPoints = @json($results->pluck('team_b_points')->toArray());
    
    new Chart(eventsCtx, {
        type: 'line',
        data: {
            labels: eventNames,
            datasets: [{
                label: '{{ $teamAName }}',
                data: teamAPoints,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true
            }, {
                label: '{{ $teamBName }}',
                data: teamBPoints,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                borderWidth: 3,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#ef4444',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#4a5568',
                        font: {
                            weight: '600'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#4a5568'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#4a5568',
                        font: {
                            weight: '600'
                        }
                    }
                }
            }
        }
    });
    @endif
</script>
</body>
</html>


