<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Criar Carta - Biblioteca</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; padding: 20px; }
        label { display:block; margin-top:10px; }
        input, textarea, select { width:100%; max-width:400px; }
        .row { margin-bottom:8px; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>Criar Carta (Biblioteca)</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('cartas.store') }}">
        @csrf

        <div class="row">
            <label for="title">Título</label>
            <input type="text" name="title" id="title" required maxlength="255" value="{{ old('title') }}">
            @error('title')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="author">Autor</label>
            <input type="text" name="author" id="author" maxlength="255" value="{{ old('author') }}">
            @error('author')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="year">Ano</label>
            <input type="number" name="year" id="year" value="{{ old('year') }}">
            @error('year')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="pages">Páginas</label>
            <input type="number" name="pages" id="pages" value="{{ old('pages') }}">
            @error('pages')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="genre">Gênero</label>
            <input type="text" name="genre" id="genre" maxlength="255" value="{{ old('genre') }}">
            @error('genre')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="description">Descrição</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label for="rarity">Raridade</label>
            <select name="rarity" id="rarity">
                <option value="common" {{ old('rarity')=='common' ? 'selected' : '' }}>Comum</option>
                <option value="rare" {{ old('rarity')=='rare' ? 'selected' : '' }}>Raro</option>
                <option value="epic" {{ old('rarity')=='epic' ? 'selected' : '' }}>Épico</option>
                <option value="legendary" {{ old('rarity')=='legendary' ? 'selected' : '' }}>Lendário</option>
            </select>
            @error('rarity')<div style="color:red">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label>
                <input type="checkbox" name="is_trunfo" {{ old('is_trunfo') ? 'checked' : '' }}> Super Trunfo
            </label>
        </div>

        <div class="row">
            <button type="submit">Salvar Carta</button>
        </div>
    </form>

    <p><a href="/">Voltar</a></p>
</body>
</html>
