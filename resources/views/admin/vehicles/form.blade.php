@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">{{ $vehicle->exists ? 'Editar veículo' : 'Novo veículo' }}</h1>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary btn-sm">Voltar</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST"
                action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}"
                class="row g-4">
                @csrf
                @if ($vehicle->exists)
                    @method('PUT')
                @endif

                <div class="col-md-4">
                    <label class="form-label">Marca</label>
                    <select name="brand_id" id="brandSelect" class="form-select" required>
                        <option value="">Selecione</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected(old('brand_id', $vehicle->brand_id) == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Modelo</label>
                    <select name="car_model_id" id="modelSelect" class="form-select" required>
                        <option value="">Selecione</option>
                        @foreach ($models as $model)
                            <option value="{{ $model->id }}" data-brand="{{ $model->brand_id }}"
                                @selected(old('car_model_id', $vehicle->car_model_id) == $model->id)>
                                {{ $model->brand->name }} • {{ $model->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('car_model_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cor</label>
                    <select name="color_id" class="form-select" required>
                        <option value="">Selecione</option>
                        @foreach ($colors as $color)
                            <option value="{{ $color->id }}"
                                @selected(old('color_id', $vehicle->color_id) == $color->id)>{{ $color->name }}</option>
                        @endforeach
                    </select>
                    @error('color_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Ano</label>
                    <input type="number" name="year" value="{{ old('year', $vehicle->year) }}" class="form-control" required>
                    @error('year')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Quilometragem</label>
                    <input type="number" name="mileage" value="{{ old('mileage', $vehicle->mileage) }}" class="form-control"
                        required>
                    @error('mileage')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Portas</label>
                    <input type="number" name="doors" value="{{ old('doors', $vehicle->doors) }}" class="form-control">
                    @error('doors')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Valor</label>
                    <input type="number" name="price" value="{{ old('price', $vehicle->price) }}" step="0.01"
                        class="form-control" required>
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Versão</label>
                    <input type="text" name="version" value="{{ old('version', $vehicle->version) }}" class="form-control">
                    @error('version')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Transmissão</label>
                    <input type="text" name="transmission" value="{{ old('transmission', $vehicle->transmission) }}"
                        class="form-control">
                    @error('transmission')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Combustível</label>
                    <input type="text" name="fuel_type" value="{{ old('fuel_type', $vehicle->fuel_type) }}" class="form-control">
                    @error('fuel_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Foto principal (URL)</label>
                    <input type="url" name="main_photo_url" value="{{ old('main_photo_url', $vehicle->main_photo_url) }}"
                        class="form-control" required>
                    @error('main_photo_url')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fotos adicionais (1 por linha)</label>
                    <textarea name="photo_urls" rows="6" class="form-control" required>{{ old('photo_urls', $photoList) }}</textarea>
                    @error('photo_urls')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Itens e diferenciais (1 por linha)</label>
                    <textarea name="features" rows="6" class="form-control">{{ old('features', $featureList) }}</textarea>
                    @error('features')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Descrição do anúncio</label>
                    <textarea name="description" rows="5" class="form-control" required>{{ old('description', $vehicle->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_published" value="1"
                            @checked(old('is_published', $vehicle->is_published))>
                        <label class="form-check-label">Publicar imediatamente</label>
                    </div>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary">{{ $vehicle->exists ? 'Atualizar' : 'Cadastrar' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const brandSelect = document.getElementById('brandSelect');
        const modelSelect = document.getElementById('modelSelect');

        function filterModels() {
            const selectedBrand = brandSelect.value;
            Array.from(modelSelect.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = selectedBrand && option.dataset.brand !== selectedBrand;
            });
        }

        brandSelect?.addEventListener('change', () => {
            filterModels();
            modelSelect.value = '';
        });

        filterModels();
    </script>
@endpush
