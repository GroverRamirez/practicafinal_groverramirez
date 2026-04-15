@extends('layouts.app')
@section('title', 'Nuevo producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                {{-- enctype multipart/form-data es OBLIGATORIO para enviar archivos --}}
                <form method="POST" action="{{ route('productos.store') }}"
                      enctype="multipart/form-data">
                    @include('productos._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
