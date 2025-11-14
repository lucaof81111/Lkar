@extends('layouts.base')

@section('title', $vehicle->carModel->name . ' | ' . config('app.name'))

@section('hero')
    <section class="bg-primary text-white py-4">
        <div class="container">
            <p class="text-uppercase small mb-1">{{ $vehicle->brand->name }}</p>
            <h1 class="h2">{{ $vehicle->carModel->name }} {{ $vehicle->version }}</h1>
            <p class="mb-0 text-white-50">{{ number_format($vehicle->mileage, 0, ',', '.') }} km • Ano {{ $vehicle->year }}</p>
        </div>
    </section>
@endsection

@section('content')
    <div class="row g-4">
        <section class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div id="vehicleGallery" class="carousel slide">
                    <div class="carousel-inner">
                        @foreach ($vehicle->photos as $index => $photo)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ $photo->url }}" class="d-block w-100 object-fit-cover rounded-top" height="420"
                                    alt="Foto {{ $index + 1 }} do veículo">
                            </div>
                        @endforeach
                    </div>
                    @if ($vehicle->photos->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#vehicleGallery" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#vehicleGallery" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próxima</span>
                        </button>
                    @endif
                </div>
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Descrição</h2>
                    <p class="text-muted">{{ $vehicle->description }}</p>

                    <div class="row row-cols-1 row-cols-md-2 g-3 mt-3">
                        <div>
                            <h3 class="h6 text-uppercase text-muted">Informações principais</h3>
                            <ul class="list-unstyled mb-0">
                                <li><strong>Marca:</strong> {{ $vehicle->brand->name }}</li>
                                <li><strong>Modelo:</strong> {{ $vehicle->carModel->name }}</li>
                                <li><strong>Cor:</strong> {{ $vehicle->color->name }}</li>
                                <li><strong>Combustível:</strong> {{ $vehicle->fuel_type ?? 'Não informado' }}</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="h6 text-uppercase text-muted">Especificações</h3>
                            <ul class="list-unstyled mb-0">
                                <li><strong>Ano:</strong> {{ $vehicle->year }}</li>
                                <li><strong>Quilometragem:</strong> {{ number_format($vehicle->mileage, 0, ',', '.') }} km</li>
                                <li><strong>Portas:</strong> {{ $vehicle->doors ?? 'Não informado' }}</li>
                                <li><strong>Câmbio:</strong> {{ $vehicle->transmission ?? 'Não informado' }}</li>
                            </ul>
                        </div>
                    </div>

                    @if (!empty($vehicle->features))
                        <div class="mt-4">
                            <h3 class="h6 text-uppercase text-muted">Itens inclusos</h3>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($vehicle->features as $feature)
                                    <span class="badge bg-primary-subtle text-primary">{{ $feature }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        <aside class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <p class="text-uppercase small text-muted mb-1">Valor à vista</p>
                    <p class="display-6 fw-bold text-primary">R$ {{ number_format($vehicle->price, 2, ',', '.') }}</p>
                    <p class="text-muted">Documentação e transferência por conta do comprador.</p>
                    <a href="https://wa.me/5500000000000?text=Tenho%20interesse%20no%20{{ urlencode($vehicle->carModel->name) }}"
                        class="btn btn-success w-100 mb-2" target="_blank" rel="noreferrer">
                        Falar com consultor
                    </a>
                    <a href="mailto:contato@lkcar.com" class="btn btn-outline-primary w-100">Solicitar proposta</a>
                </div>
            </div>

            @if ($similarVehicles->isNotEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 text-uppercase text-muted">Você também pode gostar</h3>
                        <div class="vstack gap-3 mt-3">
                            @foreach ($similarVehicles as $similar)
                                <a class="text-decoration-none" href="{{ route('vehicles.show', $similar) }}">
                                    <div class="d-flex gap-3">
                                        <img src="{{ $similar->main_photo_url }}" width="80" height="60" class="rounded object-fit-cover"
                                            alt="{{ $similar->carModel->name }}">
                                        <div>
                                            <p class="mb-0 fw-semibold text-dark">{{ $similar->carModel->name }}</p>
                                            <small class="text-muted">{{ $similar->year }} •
                                                {{ number_format($similar->mileage, 0, ',', '.') }} km</small>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </aside>
    </div>
@endsection
