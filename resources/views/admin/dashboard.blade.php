@extends('layouts.admin')

@section('admin-content')
    <div class="row g-4">
        @foreach ($stats as $label => $value)
            <div class="col-md-3 col-sm-6">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-uppercase small text-muted mb-1">{{ ucfirst($label) }}</p>
                        <p class="h2 fw-bold mb-0">{{ $value }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Veículos mais recentes</h2>
                <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary btn-sm">Novo veículo</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Modelo</th>
                        <th>Marca</th>
                        <th>Ano</th>
                        <th>Preço</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentVehicles as $vehicle)
                        <tr>
                            <td>{{ $vehicle->carModel->name }} {{ $vehicle->version }}</td>
                            <td>{{ $vehicle->brand->name }}</td>
                            <td>{{ $vehicle->year }}</td>
                            <td>R$ {{ number_format($vehicle->price, 2, ',', '.') }}</td>
                            <td>
                                <span
                                    class="badge {{ $vehicle->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $vehicle->is_published ? 'Publicado' : 'Rascunho' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Nenhum veículo cadastrado até o momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
