<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
{{-- No topo da view --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        ⚠️ {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            @php
                $tasks = collect();

                if (auth()->check()) {
                    $user = auth()->user();

                    // Se o modelo User tiver o relacionamento tasks(), pega as tarefas do usuário
                    if (method_exists($user, 'tasks')) {
                        $tasks = $user->tasks()->latest()->get();
                    } else {
                        // Fallback: pega todas as tasks (no caso do relacionamento não existir)
                        $tasks = \App\Models\Task::latest()->get();
                    }
                }
            @endphp

            <div class="mt-6">
                @if($tasks->count())
                            {{-- Na listagem de tarefas --}}
                    @foreach($tasks as $task)
                        <div class="task-item">
                            <h3>{{ $task->title }}</h3>
                            <p>{{ $task->description }}</p>
                            
                            {{-- Mostra botão de excluir apenas para o dono --}}
                            @if(auth()->id() === $task->user_id)
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                                        🗑️ Excluir
                                    </button>
                                </form>
                            @else
                                <small class="text-muted">Tarefa de outro usuário</small>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-700 py-8">
                        <p class="text-lg">Nenhuma tarefa encontrada.</p>
                        <p class="mt-2">Clique em <a href="{{ route('tasks.create') }}" class="text-indigo-600 underline">Criar nova tarefa</a> para adicionar a sua primeira.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
