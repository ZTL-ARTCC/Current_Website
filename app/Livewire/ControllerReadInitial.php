<?php

namespace App\Livewire;

use App\ReadAndInitialDoc;
use App\ReadAndInitialInitial;
use Auth;
use Livewire\Component;

class ControllerReadInitial extends Component {
    public array $groups;
    public array $active_docs_done;
    public array $active_docs_needs_attention;

    public function mount() {
        $this->groups = ReadAndInitialDoc::getControllerGroups(Auth::user());
        $this->retrieve_active_docs();
    }

    public function render() {
        return view('livewire.read-initial-controller');
    }

    public function sign($id) {
        $initial = new ReadAndInitialInitial;
        $initial->controller_id = Auth::id();
        $initial->read_and_initial_doc_id = $id;
        $initial->ip = $_SERVER['REMOTE_ADDR'];
        $initial->save();

        $this->active_docs_done[$id] = $this->active_docs_needs_attention[$id];
        unset($this->active_docs_needs_attention[$id]);
        uksort($this->active_docs_done, function ($id1, $id2) {
            return $this->active_docs_done[$id1]->created_at->lt($this->active_docs_done[$id2]->created_at);
        });
    }

    private function retrieve_active_docs() {
        $this->active_docs_done = [];
        $this->active_docs_needs_attention = [];
        $all_docs = ReadAndInitialDoc::whereIn('group', $this->groups)
                                              ->where('is_shown', true)
                                              ->where('is_active', true)
                                              ->orderBy('created_at', 'DESC')
                                              ->get();

        foreach ($all_docs as $doc) {
            if ($doc->is_initialed) {
                $this->active_docs_done[$doc->id] = $doc;
            } else {
                $this->active_docs_needs_attention[$doc->id] = $doc;
            }
        }
    }
}
