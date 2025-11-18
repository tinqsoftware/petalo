@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Nuevo Cliente</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form action="/cliente" method="POST">
                        @csrf
                        <h6>Datos cliente que envía</h6>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('* Nombre cliente') }}</label>
                            <div class="col-md-6"> <input id="name" type="text" class="form-control" name="name" value="" required autofocus></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Sexo') }}</label>
                            <div class="col-md-6">
                                <select class="form-control select"  id="sexo" name="sexo" >
                                    <option value="">Seleccione</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('* Celular') }}</label>
                            <div class="col-md-6"> <input id="celular" type="number" class="form-control" name="celular" value="" required ></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Tipo documento') }}</label>
                            <div class="col-md-6">
                                <select class="form-control select"  id="tipo_doc" name="tipo_doc" >
                                    <option value="">Seleccione</option>
                                    <option value="1">DNI</option>
                                    <option value="2">CE</option>
                                    <option value="3">PST</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Nro documento') }}</label>
                            <div class="col-md-6"> <input id="nro_doc" type="number" class="form-control" name="nro_doc" value=""  ></div>
                        </div>
                        
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Correo') }}</label>
                            <div class="col-md-6"> <input id="email" type="email" class="form-control" name="email" value="" ></div>
                        </div>
                        <br/>

                        <h6>Cliente que recibe</h6>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Nombre') }}</label>
                            <div class="col-md-6"> <input id="name_recibe" type="text" class="form-control" name="name_recibe" value=""  ></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Sexo') }}</label>
                            <div class="col-md-6">
                                <select class="form-control select"  id="sexo_recibe" name="sexo_recibe" >
                                    <option value="">Seleccione</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('* Celular') }}</label>
                            <div class="col-md-6"> <input id="celular_recibe" type="number" class="form-control" name="celular_recibe" value="" required ></div>
                        </div>
                        <br/>

                        <h6>Datos venta</h6>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('* Producto') }}</label>
                            <div class="col-md-6">
                                <select class="form-control select"  id="producto" name="producto" required >
                                    <option value="">Seleccione</option>
                                    @foreach($productos as $p)
                                        <option value="{{$p->id}}">{{$p->nombre}}</option>
                                    @endforeach
                                   
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('* Precio venta') }}</label>
                            <div class="col-md-6"> <input id="precio_venta" type="text" class="form-control" name="precio_venta" value=""  required></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Tarjeta') }}</label>
                            <div class="col-md-6">
                                <select class="form-control select"  id="tarjeta" name="tarjeta" >
                                    <option value="">Seleccione</option>
                                    <option value="1">Tarjeta Impresa por nosotros</option>
                                    <option value="2">Tarjeta QR</option>
                                    <option value="3">Tarjeta en blanco</option>
                                    <option value="4">Sin tarjeta</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Saludo') }}</label>
                            <div class="col-md-6"> <input id="saludo" type="text" class="form-control" name="saludo" value=""  ></div>
                        </div>
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Contenido mensaje') }}</label>
                            <div class="col-md-6"> <textarea id="mensaje"  class="form-control" name="mensaje" value=""  ></textarea></div>
                        </div>
                        

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Grabar cliente') }}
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
