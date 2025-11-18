<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Http;
use DB;
use Response;
use Carbon\Carbon;

//modelos
use App\Models\Fondo;
use App\Models\Mensaje;
use App\Models\Musica;
use App\Models\Productos;
use App\Models\TipoUser;
use App\Models\Venta;
use App\Models\User;



class Cliente extends Controller
{
    
    public function cliente(){
        $productos = Productos::where('estado','1')->get();
        $ventas = Venta::all();
        return view('cliente.cliente',compact('productos','ventas'));
    }

    public function cliente_post(Request $request){

        
        $productos = Productos::where('estado','1')->get();
        $ventas = Venta::all();

        if($request->tipo_doc != null && $request->nro_doc != null){
            $cliente = User::where('nro_doc',$request->nro_doc)->where('tipo_doc',$request->tipo_doc)->first();        
            if($cliente){

            }else{
                if($request->email != null){
                    $cliente = new User();
                    $cliente->name = $request->name;
                    $cliente->sexo = $request->sexo;
                    $cliente->celular = $request->celular;
                    $cliente->id_tipo_user = '2';
                    $cliente->tipo_doc = $request->tipo_doc;
                    $cliente->nro_doc = $request->nro_doc;
                    $cliente->email = $request->email;
                    $cliente->password = bcrypt($request->nro_doc);
                    $cliente->save();
                }
            }
        }

        $venta = new Venta();
        $venta->id_user_register = Auth::user()->id;
        if(isset($cliente)){
            $venta->id_user_cliente = $cliente->id;
        }else{
            $venta->nombre_origen = $request->name;
            $venta->sexo_origen = $request->sexo;
            $venta->celular_origen = $request->celular;
            $venta->correo_origen = $request->email;
        }
        $venta->cliente_destino = $request->name_recibe;
        $venta->sexo_destino = $request->sexo_recibe;
        $venta->celular_destino = $request->celular_recibe;
        $venta->id_producto = $request->producto;
        $venta->precio_venta = $request->precio_venta;
        if($request->tarjeta == 1 || $request->tarjeta == 2){
            $mensaje = new Mensaje();
            $mensaje->saludo = $request->saludo;
            if($request->tarjeta == 1){
                $mensaje->estado = 1;
            }elseif($request->tarjeta == 2){
                $mensaje->estado = 0;
                if(isset($cliente)){
                    $mensaje->id_cliente_register = $cliente->id;
                }
            }
            $mensaje->contenido_mensaje = $request->mensaje;
            $mensaje->url_youtube = $request->url_youtube;
            $mensaje->save();
        }
        $venta->id_mensaje = $mensaje->id;
        $venta->save();
        
        $mensaje = 'Venta registrada.';
        return view('cliente.cliente',compact('productos','ventas','mensaje'));

    }
}
