<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="estudiante_id" class="form-label">{{ __('Estudiante Id') }}</label>
            <input type="text" name="estudiante_id" class="form-control @error('estudiante_id') is-invalid @enderror" value="{{ old('estudiante_id', $inscripcione?->estudiante_id) }}" id="estudiante_id" placeholder="Estudiante Id">
            {!! $errors->first('estudiante_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="carrera_id" class="form-label">{{ __('Carrera Id') }}</label>
            <input type="text" name="carrera_id" class="form-control @error('carrera_id') is-invalid @enderror" value="{{ old('carrera_id', $inscripcione?->carrera_id) }}" id="carrera_id" placeholder="Carrera Id">
            {!! $errors->first('carrera_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="docente_id" class="form-label">{{ __('Docente Id') }}</label>
            <input type="text" name="docente_id" class="form-control @error('docente_id') is-invalid @enderror" value="{{ old('docente_id', $inscripcione?->docente_id) }}" id="docente_id" placeholder="Docente Id">
            {!! $errors->first('docente_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha" class="form-label">{{ __('Fecha') }}</label>
            <input type="text" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $inscripcione?->fecha) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>