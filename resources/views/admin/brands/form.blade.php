@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">{{ $brand->exists ? 'Editar marca' : 'Nova marca' }}</h1>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">Voltar</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST"
                action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}"
                class="vstack gap-3">
                @csrf
                @if ($brand->exists)
                    @method('PUT')
                @endif

                <div>
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="form-control" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label class="form-label">URL da logo</label>
                    <input type="url" name="logo_url" value="{{ old('logo_url', $brand->logo_url) }}" class="form-control">
                    @error('logo_url')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Descrição</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <button class="btn btn-primary">{{ $brand->exists ? 'Atualizar' : 'Cadastrar' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
