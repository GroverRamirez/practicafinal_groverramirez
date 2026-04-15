@extends('layouts.app')
@section('title', 'Nueva categoría')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('categorias.store') }}">
                    @include('categorias._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
