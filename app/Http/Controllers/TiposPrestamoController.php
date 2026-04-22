<?php

namespace App\Http\Controllers;

use App\Models\TiposPrestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\TiposPrestamoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TiposPrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $tiposPrestamos = TiposPrestamo::paginate();

        return view('tipos-prestamo.index', compact('tiposPrestamos'))
            ->with('i', ($request->input('page', 1) - 1) * $tiposPrestamos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $tiposPrestamo = new TiposPrestamo();

        return view('tipos-prestamo.create', compact('tiposPrestamo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TiposPrestamoRequest $request): RedirectResponse
    {
        TiposPrestamo::create($request->validated());

        return Redirect::route('tipos-prestamos.index')
            ->with('success', 'TiposPrestamo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $tiposPrestamo = TiposPrestamo::find($id);

        return view('tipos-prestamo.show', compact('tiposPrestamo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $tiposPrestamo = TiposPrestamo::find($id);

        return view('tipos-prestamo.edit', compact('tiposPrestamo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TiposPrestamoRequest $request, TiposPrestamo $tiposPrestamo): RedirectResponse
    {
        $tiposPrestamo->update($request->validated());

        return Redirect::route('tipos-prestamos.index')
            ->with('success', 'TiposPrestamo updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        TiposPrestamo::find($id)->delete();

        return Redirect::route('tipos-prestamos.index')
            ->with('success', 'TiposPrestamo deleted successfully');
    }
}
