<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

</head>

<body>

    <div>
        <h5 class="mb-0">Crear Nueva Asignatura</h5>
    </div>

    <div>
        <form action="{{ route('crear') }}" method="POST">
            @csrf

            <div>
                <label for="nombre" class="form-label">Nombre de la Asignatura</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ej: Matemáticas, Biología, Historia"
                    value="{{ old('nombre') }}" required>

                @error('nombre')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="nivel" class="form-label">nivel de la Asignatura</label>
                <input type="text" name="nivel" id="nivel" placeholder="Ej: 1, 2, 3"
                    value="{{ old('nivel') }}" required>

                @error('nivel')
                    <span>{{ $message }}</span>
                @enderror
            </div>

            <div class="text-end">
                <a href="{{ route('lista') }}">Cancelar</a>
                <button type="submit">Guardar</button>
            </div>

        </form>
    </div>
</body>

</html>
