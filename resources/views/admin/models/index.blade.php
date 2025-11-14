@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Modelos</h1>
        <a href="{{ route('admin.models.create') }}" class="btn btn-primary btn-sm">Novo modelo</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Modelo</th>
                        <th>Marca</th>
                        <th>Segmento</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($models as $model)
                        <tr>
                            <td>{{ $model->name }}</td>
                            <td>{{ $model->brand->name }}</td>
                            <td>{{ $model->segment ?? '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.models.edit', $model) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                                <form action="{{ route('admin.models.destroy', $model) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Deseja remover este modelo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link text-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum modelo cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $models->links() }}
        </div>
    </div>
@endsection
