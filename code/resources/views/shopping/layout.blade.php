@extends('layouts.app')

@section('title', $title.' · Spesa')

@section('content')
<div class="content"><div class="main-content">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl font-semibold">{{ $title }}</h1>
        <a class="ti-btn ti-btn-primary" href="{{ route('shopping.cart') }}">
            <i class="ti ti-shopping-cart" aria-hidden="true"></i> Carrello ({{ count(session('shopping.cart', [])) }})
        </a>
    </div>

    <nav aria-label="Spesa" class="flex flex-wrap gap-2 mb-4">
        @foreach (['suppliers' => 'Fornitori', 'products' => 'Prodotti', 'agenda' => 'Agenda', 'orders' => 'Ordini'] as $page => $label)
            <a href="{{ route('shopping.'.$page) }}" class="ti-btn {{ request()->routeIs('shopping.'.$page) ? 'ti-btn-primary' : 'ti-btn-light' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if (session('status'))
        <p role="status" class="alert alert-success">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul role="alert" class="alert alert-danger list-disc pl-6">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('shopping')
</div></div>
@endsection
