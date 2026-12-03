<?php

namespace App\Http\Controllers;

use App\Models\SchoolRoute;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RouteReportController extends Controller
{
    public function download(Request $request)
    {
        $query = SchoolRoute::query()
            ->with(['driver', 'monitor'])
            ->withCount('students');
        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->where(fn ($routes) => $routes->where('name', 'like', "%{$term}%")->orWhere('institution', 'like', "%{$term}%")->orWhere('destination', 'like', "%{$term}%"));
        }
        if ($request->filled('direction')) {
            $query->where('direction', $request->string('direction')->toString());
        }
        $routes = $query
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('reports.routes', [
            'routes' => $routes,
            'generatedAt' => now(),
            'filters' => $request->only(['search', 'direction']),
        ])->setPaper('letter', 'landscape');

        return $pdf->download(
            'reporte-rutas-'.now()->format('Y-m-d_His').'.pdf'
        );
    }
}
