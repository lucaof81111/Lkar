@extends('layouts.admin')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Cores</h1>
        <a href="{{ route('admin.colors.create') }}" class="btn btn-primary btn-sm">Nova cor</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Cor</th>
                        <th>Visual</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($colors as $color)
                        <tr>
                            <td>{{ $color->name }}</td>
                            <td>
                                @if ($color->hex_code)
                                    <span class="badge" style="background-color: {{ $color->hex_code }};">&nbsp;&nbsp;&nbsp;</span>
                                    <code>{{ $color->hex_code }}</code>
                                @else
                                    <span class="text-muted">Não informado</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.colors.edit', $color) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                                <form action="{{ route('admin.colors.destroy', $color) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Deseja remover esta cor?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link text-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Nenhuma cor cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $colors->links() }}
        </div>
    </div>
@endsection
