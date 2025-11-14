@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Veículos</h1>
        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary btn-sm">Novo veículo</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Modelo</th>
                        <th>Ano</th>
                        <th>Quilometragem</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehicles as $vehicle)
                        <tr>
                            <td>
                                <img src="{{ $vehicle->main_photo_url }}" alt="{{ $vehicle->carModel->name }}" width="90"
                                    class="rounded object-fit-cover" height="60">
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $vehicle->carModel->name }} {{ $vehicle->version }}</div>
                                <small class="text-muted">{{ $vehicle->brand->name }}</small>
                            </td>
                            <td>{{ $vehicle->year }}</td>
                            <td>{{ number_format($vehicle->mileage, 0, ',', '.') }} km</td>
                            <td>R$ {{ number_format($vehicle->price, 2, ',', '.') }}</td>
                            <td>
                                <span
                                    class="badge {{ $vehicle->is_published ? 'bg-success' : 'bg-warning text-dark' }}">{{ $vehicle->is_published ? 'Publicado' : 'Rascunho' }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                                    class="btn btn-outline-secondary btn-sm">Editar</a>
                                <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Confirma a exclusão deste veículo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link text-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Nenhum veículo cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $vehicles->links() }}
        </div>
    </div>
@endsection
