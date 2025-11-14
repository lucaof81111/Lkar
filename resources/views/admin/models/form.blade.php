@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">{{ $model->exists ? 'Editar modelo' : 'Novo modelo' }}</h1>
        <a href="{{ route('admin.models.index') }}" class="btn btn-outline-secondary btn-sm">Voltar</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST"
                action="{{ $model->exists ? route('admin.models.update', $model) : route('admin.models.store') }}"
                class="vstack gap-3">
                @csrf
                @if ($model->exists)
                    @method('PUT')
                @endif

                <div>
                    <label class="form-label">Marca</label>
                    <select name="brand_id" class="form-select" required>
                        <option value="">Selecione</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected(old('brand_id', $model->brand_id) == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" value="{{ old('name', $model->name) }}" class="form-control" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Segmento</label>
                    <input type="text" name="segment" value="{{ old('segment', $model->segment) }}" class="form-control"
                        placeholder="SUV, Hatch, Sedã...">
                    @error('segment')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <button class="btn btn-primary">{{ $model->exists ? 'Atualizar' : 'Cadastrar' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
