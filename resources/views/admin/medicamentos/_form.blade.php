<div class="campo">
    <label for="nombre">Nombre *</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $medicamento->nombre ?? '') }}">
    @error('nombre') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="presentacion">Presentación *</label>
    <input type="text" id="presentacion" name="presentacion" value="{{ old('presentacion', $medicamento->presentacion ?? '') }}" placeholder="Ej. Tabletas 250 mg">
    @error('presentacion') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="stock">Stock *</label>
    <input type="number" id="stock" name="stock" value="{{ old('stock', $medicamento->stock ?? '') }}" min="0">
    @error('stock') <span class="error">{{ $message }}</span> @enderror
</div>
