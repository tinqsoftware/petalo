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
use Illuminate\Support\Facades\Crypt;



class Mensajes extends Controller
{

    // Clave secreta para el cifrado XOR
    protected $clave = 'p3t4410';
    
    public function ver($hash_id){
        if($hash_id == '1'){
            $mensaje = Mensaje::find($hash_id);
        }else{
            $id = $this->xorDecrypt(($hash_id), $this->clave);
            $mensaje = Mensaje::find($id);
        }
        if($mensaje){
            $venta = Venta::where('id_mensaje',$mensaje->id)->first();
            if($mensaje->estado =='0'){
                return redirect('/mensaje/completar/'.$hash_id);
            }elseif($mensaje->estado =='1'){
                dd('Impresa por nosotros');
            }elseif($mensaje->estado =='2'){
                if(isset($mensaje->url_youtube)){

                    $mensaje->visita = $mensaje->visita+1;
                    $mensaje->save();

                    $urlOriginal = $mensaje->url_youtube;
                        // Analizar la URL para extraer el ID del video
                    $videoId = $this->extraerVideoIdDeUrl($urlOriginal);
                    $urlIncrustada = "https://www.youtube.com/embed/{$videoId}";

                    $mensaje->urlvideo = $urlIncrustada;
                    
                    
                }
                if($mensaje->tipo_fondo == '1'){
                    return view('mensaje.ver_2',compact('mensaje','venta'));
                }elseif($mensaje->tipo_fondo == '3'){
                    return view('mensaje.ver_3',compact('mensaje','venta'));
                }else{
                    return view('mensaje.ver',compact('mensaje','venta'));
                }
                
            }
        }else{
            dd('mensaje no existe');
        }
        
    }

    protected function extraerVideoIdDeUrl($url)
    {
        if (preg_match('/youtu\.be\/([^\?\&]+)/', $url, $matches)) {
            return $matches[1]; // Para URLs cortas como https://youtu.be/ID
        } elseif (preg_match('/youtube\.com.*v=([^&]+)/', $url, $matches)) {
            return $matches[1]; // Para URLs completas con parámetro v=
        } elseif (preg_match('/youtube\.com.*\/v\/([^?&]+)/', $url, $matches)) {
            return $matches[1]; // Para URLs con ruta /v/
        } elseif (preg_match('/youtube\.com.*embed\/([^?&]+)/', $url, $matches)) {
            return $matches[1]; // Para URLs de incrustación directa
        }

        return null; // Si no coincide con ningún patrón conocido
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


    public function completar($hash_id){
        $id = $this->xorDecrypt(($hash_id), $this->clave);
        $mensaje = Mensaje::find($id);
        $venta = Venta::where('id_mensaje',$mensaje->id)->first();
        if($mensaje->estado =='0'){
            if($mensaje->id_cliente_register == Auth::user()->id){
                return view('mensaje.completar',compact('mensaje','venta'));
            }else{
                dd('No tienes mensajes por completar');
            }
            
        }elseif($mensaje->estado =='1'){
            return redirect('/mensaje/ver/'.$hash_id);
        }elseif($mensaje->estado =='2'){
            return redirect('/mensaje/ver/'.$hash_id);
        }
       
    }

    public function editar($id){
        $mensaje = Mensaje::find($id);
        $venta = Venta::where('id_mensaje',$mensaje->id)->first();
        return view('mensaje.editar',compact('mensaje','venta'));
        
            
    }



    public function completar_post(Request $request){
        $mensaje = Mensaje::find($request->id_mensaje);
        $mensaje->saludo = $request->saludo;
        $mensaje->contenido_mensaje = $request->mensaje;
        $mensaje->estado = 2;
        $mensaje->url_youtube = $request->url_youtube;
        $mensaje->save();

        $hash_id = $this->xorEncrypt((string)$mensaje->id, $this->clave);
        session()->flash('msj', 'Mensaje registrado con éxito, puedes editarlo nuevamente si deseas.');
        return redirect('/mensaje/ver/'.$hash_id);

    }


    private function xorEncrypt($texto, $clave){
        $longitud = strlen($texto);
        $claveLength = strlen($clave);
        $resultado = '';

        for ($i = 0; $i < $longitud; $i++) {
            $resultado .= $texto[$i] ^ $clave[$i % $claveLength];
        }

        // Codificar el resultado en base64
        return base64_encode($resultado);
    }

    // Función para descifrar utilizando XOR
    private function xorDecrypt($cifrado, $clave){
        // Decodificar el texto cifrado de base64
        $texto_decodificado = base64_decode($cifrado);

        // Descifrar el texto
        $descifrado = '';
        $longitud = strlen($texto_decodificado);
        $claveLength = strlen($clave);
        for ($i = 0; $i < $longitud; $i++) {
            $descifrado .= $texto_decodificado[$i] ^ $clave[$i % $claveLength];
        }

        return $descifrado;
    }
}
