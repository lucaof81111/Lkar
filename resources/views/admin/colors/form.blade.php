@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">{{ $color->exists ? 'Editar cor' : 'Nova cor' }}</h1>
        <a href="{{ route('admin.colors.index') }}" class="btn btn-outline-secondary btn-sm">Voltar</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST"
                action="{{ $color->exists ? route('admin.colors.update', $color) : route('admin.colors.store') }}"
                class="vstack gap-3">
                @csrf
                @if ($color->exists)
                    @method('PUT')
                @endif

                <div>
                    <label class="form-label">Nome</label>
                    <input type="text" name="name" value="{{ old('name', $color->name) }}" class="form-control" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Código HEX</label>
                    <input type="text" name="hex_code" value="{{ old('hex_code', $color->hex_code) }}"
                        class="form-control" placeholder="#FFFFFF">
                    @error('hex_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div>
                    <button class="btn btn-primary">{{ $color->exists ? 'Atualizar' : 'Cadastrar' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
