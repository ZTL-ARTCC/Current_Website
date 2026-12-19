<?php

namespace App\Http\Controllers;

class ReadInitialController extends Controller {
    public function index() {
        return view('dashboard.controllers.read_initial');
    }

    public function initial() {
        
    }

    public function adminIndex() {
        return view('dashboard.admin.read_initial.index');
    }

    public function viewCreate() {
        return view('dashboard.admin.read_initial.create');
    }

    public function saveCreate() {
        
    }
    
    public function viewEdit() {
        
    }

    public function saveEdit() {
        
    }
}
