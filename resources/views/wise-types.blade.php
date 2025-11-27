<!DOCTYPE html>
<html>
<head>
    <title>Tipos de Casos - Wise</title>
</head>
<body>

    <h1>Tipos de Casos</h1>

    @if ($error)
        <p style="color:red;">{{ $error }}</p>
    @endif

    @if (count($types) > 0)
        <select>
            @foreach ($types as $type)
                <option value="{{ $type['id'] }}">
                    {{ $type['name'] }}
                </option>
            @endforeach
        </select>
    @else
        <p>No se encontraron tipos.</p>
    @endif

</body>
</html>


