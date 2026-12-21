<div class="text-start">
    @if(count($active_docs_needs_attention) == 0)
        @include('inc.empty_state', ['header' => 'All Caught Up!', 'body' => 'You have successfully complied with all notices.', 'icon' => 'fa-solid fa-check'])
    @else
        <i><h3>Compliance Needed</h3></i>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">View & Initial</th>
                    <th scope="col">Linked File</th>
                    <th scope="col">Publish Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($active_docs_needs_attention as $doc)
                    <tr>
                        <td data-bs-toggle="modal" data-bs-target="#initial-{{ $doc->id }}" class="table-clickable"><i class="fa-solid fa-signature"></i> {{ $doc->title }}</td>
                        <td>{{ is_null($doc->associated_file) ? 'N/A' : $doc->associated_file->name }}</td>
                        <td>{{ $doc->formatted_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <i><h3>Already Complied</h3></i>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">View</th>
                <th scope="col">Linked File</th>
                <th scope="col">Publish Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($active_docs_done as $doc)
                <tr>
                    <td data-bs-toggle="modal" data-bs-target="#view-{{ $doc->id }}" class="table-clickable"><i class="fa-solid fa-eye"></i> {{ $doc->title }}</td>
                    <td>{{ is_null($doc->associated_file) ? 'N/A' : $doc->associated_file->name }}</td>
                    <td>{{ $doc->formatted_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @foreach($active_docs_needs_attention as $doc)
        <div class="modal fade" id="initial-{{ $doc->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <h5>{{ $doc->title }}</h5>
                            @if(is_null($doc->associated_file))
                                <i><small>{{ $doc->formatted_date }}</small></i>
                            @else
                                <i><small>{{ $doc->formatted_date }} - {{ $doc->associated_file->name }}</small></i>
                            @endif
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ $doc->memo }}</p>
                    </div>
                    <div class="modal-footer">
                        {{ html()->text('initials', null)->placeholder(Auth::user()->initials)->class(['form-control w-25'])->disabled() }}
                        <button class="btn btn-success ms-1" wire:click="sign({{ $doc->id }})" data-bs-dismiss="modal">Initial</button>
                        <small><i>By initialing you are confirming that you have read and understand the above</i></small>
                        <button class="btn btn-danger" data-bs-dismiss="modal">Close Without Initialing</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @foreach($active_docs_done as $doc)
        <div class="modal fade" id="view-{{ $doc->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title">
                            <h5>{{ $doc->title }}</h5>
                            @if(is_null($doc->associated_file))
                                <i><small>{{ $doc->formatted_date }}</small></i>
                            @else
                                <i><small>{{ $doc->formatted_date }} - {{ $doc->associated_file->name }}</small></i>
                            @endif
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ $doc->memo }}</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
