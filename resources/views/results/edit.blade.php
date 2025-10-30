<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Fest Result</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji"; padding: 24px; }
        .container { max-width: 720px; margin: 0 auto; }
        .field { margin-bottom: 12px; }
        label { display:block; margin-bottom: 6px; font-weight: 600; }
        input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; }
        .btn { display: inline-block; background: #111827; color: #fff; padding: 10px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; }
        .errors { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 10px 12px; border-radius: 6px; margin-bottom: 12px; }
        .actions { display:flex; gap: 8px; align-items:center; }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @endif
    @csrf
    @method('PUT')
</head>
<body>
<div class="container">
    <h1 style="margin-bottom: 16px;">Edit Event Result</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('results.update', $result) }}">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="event_name">Event Name</label>
            <input id="event_name" name="event_name" type="text" value="{{ old('event_name', $result->event_name) }}" required>
        </div>
        <div class="field">
            <label for="team_a_points">Team A Points</label>
            <input id="team_a_points" name="team_a_points" type="number" min="0" value="{{ old('team_a_points', $result->team_a_points) }}" required>
        </div>
        <div class="field">
            <label for="team_b_points">Team B Points</label>
            <input id="team_b_points" name="team_b_points" type="number" min="0" value="{{ old('team_b_points', $result->team_b_points) }}" required>
        </div>
        <div class="field">
            <label for="first_place">First Place</label>
            <select id="first_place" name="first_place">
                <option value="" @selected(old('first_place', $result->first_place)==='')>None</option>
                <option value="A" @selected(old('first_place', $result->first_place)==='A')>Team A</option>
                <option value="B" @selected(old('first_place', $result->first_place)==='B')>Team B</option>
            </select>
        </div>
        <div class="field">
            <label for="second_place">Second Place</label>
            <select id="second_place" name="second_place">
                <option value="" @selected(old('second_place', $result->second_place)==='')>None</option>
                <option value="A" @selected(old('second_place', $result->second_place)==='A')>Team A</option>
                <option value="B" @selected(old('second_place', $result->second_place)==='B')>Team B</option>
            </select>
        </div>
        <div class="field">
            <label for="third_place">Third Place</label>
            <select id="third_place" name="third_place">
                <option value="" @selected(old('third_place', $result->third_place)==='')>None</option>
                <option value="A" @selected(old('third_place', $result->third_place)==='A')>Team A</option>
                <option value="B" @selected(old('third_place', $result->third_place)==='B')>Team B</option>
            </select>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('results.index') }}">Cancel</a>
        </div>
    </form>

    <p style="margin-top:16px"><a href="{{ url('/') }}">Back to Home</a></p>
</div>
</body>
</html>


