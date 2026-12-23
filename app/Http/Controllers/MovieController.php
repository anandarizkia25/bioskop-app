<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $nowPlaying = Movie::where('status', 'now_playing')->get();
        $comingSoon = Movie::where('status', 'coming_soon')->get();

        return view('movies.index', compact('nowPlaying', 'comingSoon'));
    }

    public function show(Movie $movie)
    {
        $movie->load('schedules');
        return view('movies.show', compact('movie'));
    }
}