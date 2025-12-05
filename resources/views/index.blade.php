<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

</head>

<body>

    <h5 class="mb-0">Listado de Asignaturas</h5>
    <a href="{{ route('crear') }}" >
        + Nueva Asignatura
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Nivel</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($asignaturas as $asignatura)
                <tr>
                    <td>{{ $asignatura->id }}</td>
                    <td>{{ $asignatura->nombre }}</td>
                    <td>{{ $asignatura->nivel }}</td>
                    <td>
                        <a href="#">
                            Editar
                        </a>


                        <button>
                            Eliminar
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        No hay asignaturas registradas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
