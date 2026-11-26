
<form
    action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="panel"
>
    @csrf

    @if ($client->exists)
        @method('PUT')
    @endif

    <div class="form-group">
        <label for="name">Nome do cliente / empresa *</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $client->name) }}"
            required
        >
        @error('name')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $client->email) }}"
        >
        @error('email')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="phone">Telefone</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $client->phone) }}"
        >
        @error('phone')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="industry">Área de atividade</label>
        <input
            type="text"
            id="industry"
            name="industry"
            value="{{ old('industry', $client->industry) }}"
            placeholder="Ex: Game Development, Design, Animation..."
        >
        @error('industry')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">

    <label for="logo">Logótipo / Imagem</label>

    <input
        type="file"
        id="logo"
        name="logo"
        accept="image/*"
        class="file-input"
    >

    <small class="form-help">
        Seleciona uma imagem do teu computador (máximo 2 MB).
    </small>

    @error('logo')
        <span class="error-message">{{ $message }}</span>
    @enderror

    @if ($client->logo)
        <div class="current-image">

            <p>Imagem atual:</p>

            <img
                src="{{ asset('storage/' . $client->logo) }}"
                alt="Logótipo de {{ $client->name }}"
                class="current-client-logo"
            >

        </div>
    @endif

</div>

    <div class="form-actions">
        <button type="submit" class="button">
            {{ $client->exists ? 'Guardar alterações' : 'Criar cliente' }}
        </button>

        <a href="{{ route('clients.index') }}" class="button-secondary">
            Cancelar
        </a>
    </div>

</form>
