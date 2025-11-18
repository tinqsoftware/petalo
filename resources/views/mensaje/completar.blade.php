@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Completar mensaje</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form action="/mensaje/completar" method="POST">
                        @csrf
                        <input type="text" id="id_mensaje" name="id_mensaje" style="display:none" value="{{$mensaje->id}}"/>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Para:') }}</label>
                            <div class="col-md-6"> <input id="name_recibe" type="text" class="form-control" name="name_recibe" value="{{$venta->cliente_destino}}"  required></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Celular destino:') }}</label>
                            <div class="col-md-6"> <input id="celular_recibe" type="number" class="form-control" name="celular_recibe" value="{{$venta->celular_destino}}" required ></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Saludo:') }}</label>
                            <div class="col-md-6"> <input id="saludo" type="text" class="form-control" name="saludo" maxlength="200" value="{{$mensaje->saludo}}" required ></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Contenido mensaje:') }}</label>
                            <div class="col-md-6"> <textarea id="mensaje"  class="form-control" name="mensaje" maxlength="500" style="height:200px;" required>{{$mensaje->contenido_mensaje}}</textarea></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Url youtube (opcional):') }}</label>
                            <div class="col-md-6"> <input id="url_youtube" type="text" class="form-control" name="url_youtube" value="{{$mensaje->url_youtube}}"  ></div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Grabar y ver mensaje') }}
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
