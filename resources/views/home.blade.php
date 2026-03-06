@extends('layouts.app')

@section('content')
    <div class="text-center py-5">
        <h2>Bienvenue dans notre catalogue</h2>
        <p class="text-muted">Découvrez nos meilleurs laptops</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
            Voir les Produits
        </a>
    </div>
@endsection
