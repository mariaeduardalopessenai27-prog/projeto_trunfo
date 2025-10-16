<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Listar Cartas</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}table{border-collapse:collapse;width:100%;max-width:900px}th,td{border:1px solid #ccc;padding:8px;text-align:left}a.button{display:inline-block;padding:6px 10px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px}.btn-delete{background:#dc3545;color:#fff;padding:4px 8px;border:none;border-radius:4px;cursor:pointer}</style>
</head>
<body>
    <h1>Cartas</h1>
    <p><a class="button" href="{{ route('cartas.create') }}">Criar nova carta</a></p>

    @if(session('success'))<div style="color:green">{{ session('success') }}</div>@endif
    @if($errors->any())<div style="color:red">{{ $errors->first() }}</div>@endif

    @if($cartas->isEmpty())
        <p>Não há cartas cadastradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Ano</th>
                    <th>Páginas</th>
                    <th>Raridade</th>
                    <th>Trunfo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartas as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->title }}</td>
                    <td>{{ $c->author }}</td>
                    <td>{{ $c->year }}</td>
                    <td>{{ $c->pages }}</td>
                    <td>{{ $c->rarity }}</td>
                    <td>{{ $c->is_trunfo ? 'Sim' : 'Não' }}</td>
                    <td>
                        <form method="POST" action="{{ route('cartas.destroy', $c->id) }}" onsubmit="return confirm('Excluir carta?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Excluir</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p><a href="/">Voltar</a></p>
</body>
</html>
