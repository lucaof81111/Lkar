@extends('layouts.base')

@section('title', 'Admin | ' . config('app.name'))

@section('hero')
    <section class="bg-dark text-white py-4">
        <div class="container">
            <h1 class="h3 mb-0">Painel Administrativo</h1>
        </div>
    </section>
@endsection

@section('content')
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="list-group shadow-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.brands.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    Marcas
                </a>
                <a href="{{ route('admin.models.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.models.*') ? 'active' : '' }}">
                    Modelos
                </a>
                <a href="{{ route('admin.colors.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.colors.*') ? 'active' : '' }}">
                    Cores
                </a>
                <a href="{{ route('admin.vehicles.index') }}"
                    class="list-group-item list-group-item-action {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
                    Veículos
                </a>
            </div>
        </aside>
        <section class="col-lg-9">
            @yield('admin-content')
        </section>
    </div>
@endsection
