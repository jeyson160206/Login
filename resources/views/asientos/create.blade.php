<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Asiento</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-semibold mb-6">Nuevo Asiento</h1>
        <form method="POST" action="{{ route('asientos.store') }}" class="space-y-5 bg-white shadow rounded-lg p-6">
            @csrf
            <div>
                <label class="block text-sm text-gray-700">Tipo evento*</label>
                <select name="tipo_evento" class="mt-1 w-full rounded-md border-gray-300" required>
                    @foreach(['pago','venta','consumo','recepcion','devolucion','cochera'] as $t)
                        <option value="{{ $t }}" {{ old('tipo_evento')===$t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-700">Fecha*</label>
                <input type="date" name="fecha" value="{{ old('fecha') }}" class="mt-1 w-full rounded-md border-gray-300" required>
            </div>
            <div>
                <label class="block text-sm text-gray-700">Cuenta</label>
                <input type="text" name="cuenta" value="{{ old('cuenta') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Centro costo</label>
                <input type="text" name="centro_costo" value="{{ old('centro_costo') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Referencia</label>
                <input type="text" name="referencia" value="{{ old('referencia') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Monto*</label>
                <input type="number" step="0.01" name="monto" value="{{ old('monto') }}" class="mt-1 w-full rounded-md border-gray-300" required>
            </div>
            <div>
                <label class="block text-sm text-gray-700">Moneda*</label>
                <input type="text" name="moneda" value="{{ old('moneda', 'PEN') }}" class="mt-1 w-full rounded-md border-gray-300" required>
            </div>
            <div>
                <label class="block text-sm text-gray-700">Tasa</label>
                <input type="number" step="0.0001" name="tasa" value="{{ old('tasa') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Estado</label>
                <input type="text" name="estado" value="{{ old('estado', 'pendiente') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div class="pt-4 flex gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700" type="submit">Guardar</button>
                <a class="px-4 py-2 bg-gray-200 rounded-md" href="{{ route('asientos.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
