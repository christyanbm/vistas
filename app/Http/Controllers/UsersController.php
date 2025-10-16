<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
       return view('users.index');
    }
    public function show(): string{
        return ('Aqui estara el formulario para un nuevo usuario');
    }
    public function edit():string{
        return ('Aqui estara el formulario para editar');
    }
    public function store():string{
        return ('Aqui se enviara un formalario para guardar');
    }
}
