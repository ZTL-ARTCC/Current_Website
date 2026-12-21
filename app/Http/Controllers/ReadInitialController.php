<?php

namespace App\Http\Controllers;

use App\ReadAndInitialDoc;

class ReadInitialController extends Controller {
    public function index() {
        return view('dashboard.controllers.read_initial');
    }

    public function adminIndex() {
        $read_initial_docs = ReadAndInitialDoc::orderBy('created_at', 'DESC')->paginate(20);

        return view('dashboard.admin.read_initial.index')->with('read_initial_docs', $read_initial_docs);
    }

    public function viewInitials($id) {
        $doc = ReadAndInitialDoc::find($id);
        
        if (is_null($doc)) {
            return redirect()->back()->with('error', 'That notice does not exist.');
        }

        return view('dashboard.admin.read_initial.view')->with('doc', $doc);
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

    public function activate($id) {
        $doc = ReadAndInitialDoc::find($id);
        
        if (is_null($doc)) {
            return redirect()->back()->with('error', 'That notice does not exist.');
        }

        $doc->activate();

        return redirect()->back()->with('success', 'That notice\'s status has been updated successfully.');
    }

    public function deactivate($id) {
        $doc = ReadAndInitialDoc::find($id);
        
        if (is_null($doc)) {
            return redirect()->back()->with('error', 'That notice does not exist.');
        }

        $doc->deactivate();

        return redirect()->back()->with('success', 'That notice\'s status has been updated successfully.');
    }

    public function show($id) {
        $doc = ReadAndInitialDoc::find($id);
        
        if (is_null($doc)) {
            return redirect()->back()->with('error', 'That notice does not exist.');
        }

        $doc->show();

        return redirect()->back()->with('success', 'That notice\'s status has been updated successfully.');
    }

    public function hide($id) {
        $doc = ReadAndInitialDoc::find($id);
        
        if (is_null($doc)) {
            return redirect()->back()->with('error', 'That notice does not exist.');
        }

        $doc->hide();

        return redirect()->back()->with('success', 'That notice\'s status has been updated successfully.');
    }
}
