<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Movie;
use Inertia\Inertia;
use Inertia\Response;

final class MovieController extends Controller
{
    public function show(Movie $movie): Response
    {
        return Inertia::render('Movie', [
            'movie' => $movie->load('schedules.hall'),
        ]);
    }
}
