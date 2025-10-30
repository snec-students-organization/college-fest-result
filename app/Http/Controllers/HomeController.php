<?php

namespace App\Http\Controllers;

use App\Models\FestResult;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $teamAName = config('app.team_a_name', 'Team A');
        $teamBName = config('app.team_b_name', 'Team B');

        $results = FestResult::orderBy('created_at')->get();
        $totalTeamA = FestResult::sum('team_a_points');
        $totalTeamB = FestResult::sum('team_b_points');

        $firstA = FestResult::where('first_place', 'A')->count();
        $firstB = FestResult::where('first_place', 'B')->count();
        $secondA = FestResult::where('second_place', 'A')->count();
        $secondB = FestResult::where('second_place', 'B')->count();
        $thirdA = FestResult::where('third_place', 'A')->count();
        $thirdB = FestResult::where('third_place', 'B')->count();

        return view('home', compact(
            'results', 'teamAName', 'teamBName', 'totalTeamA', 'totalTeamB',
            'firstA','firstB','secondA','secondB','thirdA','thirdB'
        ));
    }
}


