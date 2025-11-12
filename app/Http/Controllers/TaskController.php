<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
  // app/Http/Controllers/TaskController.php
// app/Http/Controllers/TaskController.php
use Illuminate\Support\Facades\Http;

public function create()
{
    $quote = null;
    
    try {
        // 🌟 FAZ REQUISIÇÃO PARA API EXTERNA
        $response = Http::timeout(10)->get('https://api.quotable.io/random', [
            'tags' => 'wisdom', // Parâmetro de query
        ]);
        
        if ($response->successful()) {
            $quoteData = $response->json();
            $quote = [
                'content' => $quoteData['content'],
                'author' => $quoteData['author'],
            ];
        }
    } catch (\Exception $e) {
        // Em caso de erro, não quebra a aplicação
        \Log::error('Erro ao buscar citação: ' . $e->getMessage());
        $quote = [
            'content' => 'A persistência é o caminho do êxito.',
            'author' => 'Charles Chaplin'
        ];
    }
    
    return view('tasks.create', compact('quote'));
}

    /**
     * Store a newly created resource in storage.
     */
// app/Http/Controllers/TaskController.php
public function store(Request $request)
{
    $validatedData = $request->validate([
        'title' => 'required|string|max:255|min:3',
        'description' => 'nullable|string|max:1000',
    ]);

    // 🔐 ASSOCIA AUTOMATICAMENTE AO USUÁRIO LOGADO
    $task = $request->user()->tasks()->create($validatedData);

    return redirect()->route('tasks.index')
                     ->with('success', "Tarefa '{$task->title}' criada com sucesso!");
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
            public function destroy(Task $task)
            {
                // 🔐 VERIFICA SE O USUÁRIO É O DONO DA TAREFA
                if (auth()->id() !== $task->user_id) {
                    return redirect()->back()
                                    ->with('error', 'Você não tem permissão para excluir esta tarefa!');
                }

                $taskTitle = $task->title;
                $task->delete();

                return redirect()->back()
                                ->with('success', "Tarefa '{$taskTitle}' excluída com sucesso!");
            }
            public function userTasks(User $user)
            {
                // Carrega as tarefas do usuário específico
                $tasks = $user->tasks()->latest()->get();
                
                return view('tasks.user-index', [
                    'tasks' => $tasks,
                    'user' => $user
                ]);
            }
            }
