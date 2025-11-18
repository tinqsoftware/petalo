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

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if( Auth::user()->id_tipo_user =='1'){ //admin
            return view('admin.home');
        }elseif(Auth::user()->id_tipo_user =='2'){// cliente
            return view('cliente.home');
        }
        
    }
}
