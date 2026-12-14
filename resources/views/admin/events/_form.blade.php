@csrf

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        <p class="font-bold">Revisa los siguientes errores:</p>
        <ul class="list-disc list-inside text-sm mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div x-data="{ isExternal: {{ old('is_external', $event->is_external ?? false) ? 'true' : 'false' }} }" class="space-y-4">
    <div>
        <label class="block font-medium text-sm text-gray-700">Título del Evento</label>
        <input type="text" name="title" value="{{ old('title', $event->title ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        @error('title') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-sm text-gray-700">Categoría</label>
            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Selecciona una categoría</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $event->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Fecha y Hora</label>
            <input type="datetime-local" name="event_date" value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('event_date') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-sm text-gray-700">Municipio (Provincia de Cádiz)</label>
            <input type="text" name="municipality" placeholder="Ej. Cádiz, Jerez, Chiclana..." value="{{ old('municipality', $event->municipality ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('municipality') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Recinto / Lugar</label>
            <input type="text" name="venue" placeholder="Ej. Gran Teatro Falla" value="{{ old('venue', $event->venue ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('venue') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-sm text-gray-700">Precio (€) — 0 para gratuito</label>
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $event->price ?? '0.00') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('price') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-medium text-sm text-gray-700">Aforo Disponible</label>
            <input type="number" min="1" name="capacity" value="{{ old('capacity', $event->capacity ?? '100') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('capacity') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700">Descripción</label>
        <textarea name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $event->description ?? '') }}</textarea>
        @error('description') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block font-medium text-sm text-gray-700">Cartel / Imagen del Evento (JPG, PNG, WEBP)</label>
        <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-600">
        @error('image') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
    </div>

    <div class="pt-2 border-t">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_external" value="1" x-model="isExternal" class="rounded border-gray-300 text-indigo-600 shadow-sm">
            <span class="ml-2 text-sm text-gray-700">Venta externa (redirigir a web oficial / ticketera externa)</span>
        </label>

        <div x-show="isExternal" x-transition class="mt-3">
            <label class="block font-medium text-sm text-gray-700">URL de compra externa</label>
            <input type="url" name="external_url" placeholder="https://..." value="{{ old('external_url', $event->external_url ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('external_url') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('admin.events.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Cancelar</a>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Guardar Evento</button>
    </div>
</div>