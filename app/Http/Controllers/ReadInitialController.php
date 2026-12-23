<?php

namespace App\Http\Controllers;

use App\File;
use App\ReadAndInitialDoc;
use Auth;
use Illuminate\Http\Request;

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
        $files = File::where('row_separator', 0)->get(['id', 'name']);
        $file_array = $files->reduce(function ($file_array_carry, $file) {
            $file_array_carry[$file->id] = $file->name;
            return $file_array_carry;
        }, [null => 'None']);

        return view('dashboard.admin.read_initial.create')->with('files', $file_array);
    }

    public function saveCreate(Request $request) {
        $validator = $request->validate([
            'title' => 'required',
            'memo' => 'required',
        ]);

        $is_shown = ! is_null($request->is_shown);
        $is_active = $is_shown && ! is_null($request->is_active);

        $read_initial = new ReadAndInitialDoc;
        $read_initial->title = $request->title;
        $read_initial->staff_id = Auth::id();
        $read_initial->file_id = $request->file_id;
        $read_initial->memo = $request->memo;
        $read_initial->is_active = $is_active;
        $read_initial->is_shown = $is_shown;
        $read_initial->group = $request->group;
        $read_initial->save();

        $read_initial->emailNotify();

        return redirect('/dashboard/admin/files/readinitial')->with('success', 'Read and Initial Notice created successfully.');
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
