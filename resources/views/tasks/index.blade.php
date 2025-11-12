@foreach($tasks as $task)
    <div class="task-item">
        <h3>{{ $task->title }}</h3>
        <p>{{ $task->description }}</p>
    </div>
@endforeach
@extends('layouts.app') {{-- Se você tiver um layout --}}

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>📋 Tarefas de {{ $user->name }}</h1>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                    ← Voltar para todas as tarefas
                </a>
            </div>
            
            @if($tasks->count() > 0)
                <div class="row">
                    @foreach($tasks as $task)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $task->title }}</h5>
                                    <p class="card-text text-muted">
                                        {{ Str::limit($task->description, 100) }}
                                    </p>
                                    <small class="text-muted">
                                        Criada em: {{ $task->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info text-center">
                    <h5>📭 Nenhuma tarefa encontrada</h5>
                    <p class="mb-0">{{ $user->name }} ainda não criou nenhuma tarefa.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection