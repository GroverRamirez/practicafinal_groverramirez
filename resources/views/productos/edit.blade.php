@extends('layouts.app')
@section('title', 'Editar producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('productos.update', $producto) }}"
                      enctype="multipart/form-data">
                    @include('productos._form', ['producto' => $producto])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
