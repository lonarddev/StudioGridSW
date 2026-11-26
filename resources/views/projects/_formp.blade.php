<form action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}" method="POST"
    enctype="multipart/form-data" class="panel">
    @csrf

    @if ($project->exists)
        @method('PUT')
    @endif

    <!-- Selecionar cliente -->

    <div class="form-group">
        <label for="client_id">Cliente *</label>

        <select id="client_id" name="client_id" required>
            <option value="">Seleciona um cliente</option>

            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>
                    {{ $client->name }}
                </option>
            @endforeach
        </select>

        @error('client_id')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>


    <!-- Nome do projeto -->

    <div class="form-group">
        <label for="name">Nome do projeto *</label>

        <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}"
            placeholder="Ex: Website Redesign" required>

        @error('name')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>


    <!-- Descrição -->

    <div class="form-group">
        <label for="description">Descrição</label>

        <textarea id="description" name="description" rows="5" placeholder="Descreve brevemente o projeto...">{{ old('description', $project->description) }}</textarea>

        @error('description')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>


    <!-- Imagem do projeto -->

    <div class="form-group">
        <label for="image">Imagem do projeto</label>

        <input type="file" id="image" name="image" accept="image/*" class="file-input">

        <small class="form-help">
            Seleciona uma imagem do teu computador (máximo 2 MB).
        </small>

        @error('image')
            <span class="error-message">{{ $message }}</span>
        @enderror

        @if ($project->image)
            <div class="current-image">
                <p>Imagem atual:</p>

                <img src="{{ asset('storage/' . $project->image) }}" alt="Imagem do projeto {{ $project->name }}"
                    class="current-client-logo">
            </div>
        @endif
    </div>


    <!-- Data de entrega -->

    <div class="form-group">
        <label for="due_date">Data de entrega</label>

        <input type="date" id="due_date" name="due_date"
            value="{{ old('due_date', $project->due_date?->format('Y-m-d')) }}">

        @error('due_date')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>


    <!-- Estado do projeto -->

    <div class="form-group">
        <label for="status">Estado do projeto *</label>

        <select id="status" name="status" required>

            <option value="pending" @selected(old('status', $project->status ?? 'pending') == 'pending')>
                Pendente
            </option>

            <option value="in_progress" @selected(old('status', $project->status) == 'in_progress')>
                Em desenvolvimento
            </option>

            <option value="in_review" @selected(old('status', $project->status) == 'in_review')>
                Em revisão
            </option>

            <option value="completed" @selected(old('status', $project->status) == 'completed')>
                Concluído
            </option>

        </select>

        @error('status')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>


    <!-- Botões -->

    <div class="form-actions">

        <button type="submit" class="button">
            {{ $project->exists ? 'Guardar alterações' : 'Criar projeto' }}
        </button>

        <a href="{{ route('projects.index') }}" class="button-secondary">
            Cancelar
        </a>

    </div>

</form>
