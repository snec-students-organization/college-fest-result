<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fest Results</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji"; padding: 24px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; }
        .btn { display: inline-block; background: #111827; color: #fff; padding: 8px 12px; border-radius: 6px; text-decoration: none; }
        .status { margin-bottom: 12px; color: #065f46; background: #d1fae5; padding: 8px 12px; border-radius: 6px; border: 1px solid #34d399; }
        .row-actions { display:flex; gap:8px; }
        .btn-secondary { background:#4b5563; }
        .btn-danger { background:#b91c1c; }
        .pagination { margin-top: 12px; }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
    @csrf
</head>
<body>
<div class="container">
    <div class="actions">
        <h1>Fest Results</h1>
        <a href="{{ route('results.create') }}" class="btn">Add Event Result</a>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Event</th>
            <th>{{ $teamAName ?? 'Team A' }}</th>
            <th>{{ $teamBName ?? 'Team B' }}</th>
            <th>1st</th>
            <th>2nd</th>
            <th>3rd</th>
            <th>Added</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($results as $result)
            <tr>
                <td>{{ $result->id }}</td>
                <td>{{ $result->event_name }}</td>
                <td>{{ $result->team_a_points }}</td>
                <td>{{ $result->team_b_points }}</td>
                <td>{{ $result->first_place === 'A' ? ($teamAName ?? 'Team A') : ($result->first_place === 'B' ? ($teamBName ?? 'Team B') : '-') }}</td>
                <td>{{ $result->second_place === 'A' ? ($teamAName ?? 'Team A') : ($result->second_place === 'B' ? ($teamBName ?? 'Team B') : '-') }}</td>
                <td>{{ $result->third_place === 'A' ? ($teamAName ?? 'Team A') : ($result->third_place === 'B' ? ($teamBName ?? 'Team B') : '-') }}</td>
                <td>{{ $result->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <div class="row-actions">
                        <a class="btn btn-secondary" href="{{ route('results.edit', $result) }}">Edit</a>
                        <form method="post" action="{{ route('results.destroy', $result) }}" onsubmit="return confirm('Delete this result?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No results yet.</td>
            </tr>
        @endforelse
        </tbody>
        <tfoot>
        <tr>
            <th colspan="2">Totals (Points)</th>
            <th>{{ $totalTeamA ?? 0 }}</th>
            <th>{{ $totalTeamB ?? 0 }}</th>
            <th colspan="3"></th>
            <th colspan="2"></th>
        </tr>
        </tfoot>
    </table>

    <div class="pagination">
        {{ $results->links() }}
    </div>

    <p style="margin-top:16px"><a href="{{ url('/') }}">Back to Home</a></p>
</div>
</body>
</html>


