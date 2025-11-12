{{-- resources/views/tasks/create.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>Criar Nova Tarefa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    {{-- No topo do formulário em create.blade.php --}}
@if($quote)
    <div class="alert alert-light border mb-4">
        <div class="d-flex">
            <div class="flex-shrink-0">
                <span class="fs-2">💡</span>
            </div>
            <div class="flex-grow-1 ms-3">
                <blockquote class="blockquote mb-0">
                    <p class="fst-italic">"{{ $quote['content'] }}"</p>
                    <footer class="blockquote-footer mt-2">
                        <cite title="Source Title">{{ $quote['author'] }}</cite>
                    </footer>
                </blockquote>
            </div>
        </div>
    </div>
@endif
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>➕ Criar Nova Tarefa</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('tasks.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Título da Tarefa *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Digite o título da tarefa" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Descrição</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4"
                                          placeholder="Descreva detalhes da tarefa (opcional)">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary me-md-2">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Criar Tarefa</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>