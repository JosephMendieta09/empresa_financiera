<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="id_cliente" class="form-label">{{ __('Id Cliente') }}</label>
            <input type="text" name="id_cliente" class="form-control @error('id_cliente') is-invalid @enderror" value="{{ old('id_cliente', $tiposPrestamo?->id_cliente) }}" id="id_cliente" placeholder="Id Cliente">
            {!! $errors->first('id_cliente', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="id_prestamo" class="form-label">{{ __('Id Prestamo') }}</label>
            <input type="text" name="id_prestamo" class="form-control @error('id_prestamo') is-invalid @enderror" value="{{ old('id_prestamo', $tiposPrestamo?->id_prestamo) }}" id="id_prestamo" placeholder="Id Prestamo">
            {!! $errors->first('id_prestamo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $tiposPrestamo?->nombre) }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="interes" class="form-label">{{ __('Interes') }}</label>
            <input type="text" name="interes" class="form-control @error('interes') is-invalid @enderror" value="{{ old('interes', $tiposPrestamo?->interes) }}" id="interes" placeholder="Interes">
            {!! $errors->first('interes', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="plazo_meses" class="form-label">{{ __('Plazo Meses') }}</label>
            <input type="text" name="plazo_meses" class="form-control @error('plazo_meses') is-invalid @enderror" value="{{ old('plazo_meses', $tiposPrestamo?->plazo_meses) }}" id="plazo_meses" placeholder="Plazo Meses">
            {!! $errors->first('plazo_meses', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $tiposPrestamo?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>