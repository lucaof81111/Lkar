@extends('layouts.base')

@section('title', 'Veículos disponíveis | ' . config('app.name'))

@section('hero')
    <section class="hero-banner text-white">
        <div class="container py-5 text-center">
            <p class="text-uppercase small text-primary fw-semibold mb-2">Encontre seu próximo carro</p>
            <h1 class="display-5 fw-bold">Portfólio completo de seminovos</h1>
            <p class="lead text-white-50 mb-0">Confira marcas, modelos e condições especiais para fechar negócio.</p>
        </div>
    </section>
@endsection

@section('content')
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 mb-3">Filtrar busca</h2>
                    <form method="GET" action="{{ route('home') }}" class="vstack gap-3">
                        <div>
                            <label class="form-label text-muted text-uppercase small">Marca</label>
                            <select name="brand" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected(($filters['brand'] ?? null) == $brand->id)>
                                        {{ $brand->name }} ({{ $brand->vehicles_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-muted text-uppercase small">Buscar</label>
                            <input type="text" name="term" value="{{ $filters['term'] ?? '' }}" class="form-control"
                                placeholder="Modelo, versão...">
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary flex-fill">Aplicar</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Limpar</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Marcas em destaque</h2>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @foreach ($brands as $brand)
                            <span class="badge bg-light text-dark border">{{ $brand->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <section class="col-lg-9">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h4 mb-0 fw-semibold">Catálogo de veículos</h2>
                <span class="text-muted">{{ $vehicles->total() }} resultados</span>
            </div>
            @if ($vehicles->isEmpty())
                <div class="alert alert-warning">
                    Nenhum veículo encontrado com os filtros atuais.
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                    @foreach ($vehicles as $vehicle)
                        <div class="col">
                            <div class="card vehicle-card h-100 shadow-sm border-0">
                                <div class="ratio ratio-16x9">
                                    <img src="{{ $vehicle->main_photo_url }}" alt="{{ $vehicle->carModel->name }}"
                                        class="card-img-top object-fit-cover">
                                </div>
                                <div class="card-body">
                                    <span class="badge bg-primary-subtle text-primary mb-2">{{ $vehicle->brand->name }}</span>
                                    <h3 class="h5 fw-bold">{{ $vehicle->carModel->name }} {{ $vehicle->version }}</h3>
                                    <p class="text-muted small mb-3">{{ $vehicle->color->name }} • {{ $vehicle->year }} •
                                        {{ number_format($vehicle->mileage, 0, ',', '.') }} km</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="h5 text-primary mb-0">R$ {{ number_format($vehicle->price, 2, ',', '.') }}</strong>
                                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-primary btn-sm">
                                            Ver detalhes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $vehicles->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
