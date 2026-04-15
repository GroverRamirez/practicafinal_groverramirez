@extends('layouts.app')
@section('title', 'Editar categoría')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('categorias.update', $categoria) }}">
                    @include('categorias._form', ['categoria' => $categoria])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
