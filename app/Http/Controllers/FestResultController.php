<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFestResultRequest;
use App\Http\Requests\UpdateFestResultRequest;
use App\Models\FestResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FestResultController extends Controller
{
    public function index(): View
    {
        $results = FestResult::orderByDesc('created_at')->paginate(10);
        $totalTeamA = FestResult::sum('team_a_points');
        $totalTeamB = FestResult::sum('team_b_points');
        $teamAName = config('app.team_a_name', 'Team A');
        $teamBName = config('app.team_b_name', 'Team B');
        return view('results.index', compact('results', 'totalTeamA', 'totalTeamB', 'teamAName', 'teamBName'));
    }

    public function create(): View
    {
        return view('results.create');
    }

    public function store(StoreFestResultRequest $request): RedirectResponse
    {
        FestResult::create($request->validated());

        return redirect()->route('results.index')
            ->with('status', 'Result added successfully.');
    }

    public function edit(FestResult $festResult): View
    {
        return view('results.edit', ['result' => $festResult]);
    }

    public function update(UpdateFestResultRequest $request, FestResult $festResult): RedirectResponse
    {
        $festResult->update($request->validated());
        return redirect()->route('results.index')->with('status', 'Result updated successfully.');
    }

    public function destroy(FestResult $festResult): RedirectResponse
    {
        $festResult->delete();
        return redirect()->route('results.index')->with('status', 'Result deleted.');
    }
}


