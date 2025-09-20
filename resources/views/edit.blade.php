@extends('layouts.user_type.auth')

@section('content')

<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <h5 class="mb-0">Assign Verger to User</h5>
                        </div>
                        <a href="{{ route('user-management') }}" class="btn bg-gradient-secondary btn-sm mb-0" type="button">&larr;&nbsp; Back to User List</a>
                    </div>
                </div>
                <div class="card-body px-4 pt-4 pb-2">
                    <form method="POST" action="{{ route('users.updateVerger', ['user' => $user->id]) }}">
                        @csrf
                        {{-- @method('PUT') // If you prefer to use PUT for updates --}}

                        <div class="mb-3">
                            <label for="userName" class="form-label">User Name</label>
                            <input type="text" class="form-control" id="userName" value="{{ $user->name }}" disabled>
                            {{-- No need for hidden user_id if using route model binding for the user in the action URL --}}
                        </div>

                        <div class="mb-3">
                            <label for="verger_refver" class="form-label">Assign Verger <span class="text-danger">*</span></label>
                            <select class="form-control outline-warning @error('verger_refver') is-invalid @enderror" id="verger_refver" name="verger_refver" required>
                                <option value="">Select a Verger</option>
                                @if($unassignedVergers->isNotEmpty())
                                    @foreach($unassignedVergers as $verger)
                                        <option value="{{ $verger->refver }}">
                                            {{ $verger->nomver . ' (' . $verger->refver . ')' }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>No unassigned vergers available</option>
                                @endif
                            </select>
                            @error('verger_refver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mt-4 text-center">
                            <button type="submit" class="btn bg-gradient-warning w-100">Assign Verger</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Display Assigned Vergers --}}
    @if($assignedVergers && $assignedVergers->isNotEmpty())
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4 mx-4 border-warning">
                <div class="card-header pb-0 bg-light-warning">
                    <h6 class="mb-0 text-warning">Currently Assigned Vergers</h6>
                </div>
                <div class="card-body px-4 pt-3 pb-2">
                    <ul class="list-group list-group-flush">
                        @foreach($assignedVergers as $verger)
                            <li class="list-group-item bg-light-warning p-2 rounded d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">{{ $verger->nomver }}</span>
                                    <small class="text-muted"> (Ref: {{ $verger->refver }})</small>     </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-body text-center">
                    <p class="text-muted">No vergers are currently assigned to this user.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
