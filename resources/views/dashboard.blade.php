@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total Student</h6>
                            <h2 class="display-4 mb-0 text-center">{{ $totalStudent }}</h2>
                        </div>
                        <div>
                            <h6 class="text-uppercase mb-1">Total Teachers</h6>
                            <h2 class="display-4 mb-0 text-center">{{ $totalTeacher }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history"></i> Recently Added Student
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentStudent->count())
                        <div class="list-group list-group-flush">
                            @foreach($recentStudent as $student)
                                <a href="{{ route('student.show', $student) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $student->name }}</h6>
                                        <small class="text-muted">{{ $student->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $student->gender }}</p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No student added yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection