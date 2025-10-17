<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Minecraft Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .game-card {
            border: 2px solid #333;
            border-radius: 10px;
            background-color: white;
            padding: 15px;
            margin-bottom: 20px;
        }
        .game-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }
        .game-card .card-name { font-size: 1.5rem; font-weight: bold; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Minecraft Cartas</h1>
            <a href="{{ route('cards.create') }}" class="btn btn-primary">Criar Nova carta</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($cards->isEmpty())
            <div class="alert alert-info">
                Voce ainda nao criou uma carta. <a href="{{ route('cards.create') }}">Criar Carta Nova!</a>
            </div>
        @else
            <div class="row">
                @foreach($cards as $card)
                    <div class="col-md-4">
                        <div class="game-card">
                            <div class="card-name">{{ $card->name }}</div>
                            <img src="{{ $card->image_url }}" alt="{{ $card->name }}">
                            <ul class="list-group list-group-flush mt-3">
                                <li class="list-group-item"><strong>atack:</strong> {{ $card->attack }}</li>
                                <li class="list-group-item"><strong>Defesa:</strong> {{ $card->defense }}</li>
                                <li class="list-group-item"><strong>Speed:</strong> {{ $card->speed }}</li>
                                <li class="list-group-item"><strong>Inteligencia:</strong> {{ $card->intelligence }}</li>
                                <li class="list-group-item"><strong>Raridade:</strong> {{ $card->rarity }}</li>
                            </ul>
                            <div class="d-flex justify-content-around mt-3">
                                <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-warning">Editar</a>
                                <form action="{{ route('cards.destroy', $card->id) }}" method="POST" onsubmit="return confirm('Voce tem certeza que quer deletar essa carta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Deletar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
