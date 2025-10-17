<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Minecraft Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Criar nova carta para o Super Trunfo</h2>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cards.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da carta</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="image_url" class="form-label">URL da Imagem</label>
                        <input type="url" class="form-control" id="image_url" name="image_url" value="{{ old('image_url') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="attack" class="form-label">Atack</label>
                        <input type="number" class="form-control" id="attack" name="attack" value="{{ old('attack') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="defense" class="form-label">Defesa</label>
                        <input type="number" class="form-control" id="defense" name="defense" value="{{ old('defense') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="speed" class="form-label">Speed</label>
                        <input type="number" class="form-control" id="speed" name="speed" value="{{ old('speed') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="intelligence" class="form-label">Inteligencia</label>
                        <input type="number" class="form-control" id="intelligence" name="intelligence" value="{{ old('intelligence') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="rarity" class="form-label">Raridade</label>
                        <input type="number" step="0.01" class="form-control" id="rarity" name="rarity" value="{{ old('rarity') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Criar carta</button>
                    <a href="/" class="btn btn-secondary">Voltar a Tela inicial</a>
                </form>
            </div>
            <div class="col-md-6">
                <h4>IComo esta a imagem</h4>
                <img id="image-preview" src="https://via.placeholder.com/300x400.png?text=Image+Preview" alt="Image Preview" class="img-fluid rounded">
            </div>
        </div>
    </div>

    <script>
        document.getElementById('image_url').addEventListener('input', function() {
            const url = this.value;
            const preview = document.getElementById('image-preview');
            if (url) {
                preview.src = url;
            } else {
                preview.src = 'https://via.placeholder.com/300x400.png?text=Image+Preview';
            }
        });
    </script>
</body>
</html>
