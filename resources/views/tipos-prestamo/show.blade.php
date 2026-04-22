@extends('layouts.app')

@section('template_title')
    {{ $tiposPrestamo->name ?? __('Show') . " " . __('Tipos Prestamo') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Tipos Prestamo</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('tipos-prestamos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Cliente:</strong>
                                    {{ $tiposPrestamo->id_cliente }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Id Prestamo:</strong>
                                    {{ $tiposPrestamo->id_prestamo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Nombre:</strong>
                                    {{ $tiposPrestamo->nombre }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Interes:</strong>
                                    {{ $tiposPrestamo->interes }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Plazo Meses:</strong>
                                    {{ $tiposPrestamo->plazo_meses }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Descripcion:</strong>
                                    {{ $tiposPrestamo->descripcion }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
