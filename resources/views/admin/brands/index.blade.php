@extends('layouts.admin')

@php
    use Illuminate\Support\Str;
@endphp

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Marcas cadastradas</h1>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm">Nova marca</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Logo</th>
                        <th>Descrição</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td class="fw-semibold">{{ $brand->name }}</td>
                            <td>
                                @if ($brand->logo_url)
                                    <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="rounded" width="60">
                                @else
                                    <span class="text-muted">Sem logo</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($brand->description, 60) }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                                <form class="d-inline" action="{{ route('admin.brands.destroy', $brand) }}" method="POST"
                                    onsubmit="return confirm('Deseja remover esta marca?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link text-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Nenhuma marca cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $brands->links() }}
        </div>
    </div>
@endsection
