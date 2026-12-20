@extends('layouts.app')

@section('title', 'Datos del negocio | CLAN OF GAMERS')

@section('content')

<div class="mx-auto max-w-4xl space-y-7 text-white">

    <div>
        <a href="{{ route('settings.index') }}"
           class="text-sm text-cyan-400 hover:text-cyan-300">
            ← Volver a configuración
        </a>

        <h1 class="mt-4 text-3xl font-bold">🏢 Datos del negocio</h1>

        <p class="mt-2 text-slate-400">
            Administra la identidad comercial de CLAN OF GAMERS.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-700 bg-emerald-900/30 p-4 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-700 bg-red-900/30 p-4 text-red-400">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('business-settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border border-slate-700 bg-slate-900 p-6 md:p-8">

        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Nombre comercial
            </label>

            <input type="text"
                   name="business_name"
                   value="{{ old('business_name', $business->business_name ?? 'CLAN OF GAMERS') }}"
                   required
                   maxlength="150"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Teléfono
            </label>

            <input type="text"
                   name="phone"
                   value="{{ old('phone', $business->phone ?? '') }}"
                   maxlength="30"
                   placeholder="Número de contacto"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Dirección
            </label>

            <textarea name="address"
                      rows="3"
                      maxlength="1000"
                      placeholder="Dirección del establecimiento"
                      class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-cyan-500">{{ old('address', $business->address ?? '') }}</textarea>
        </div>

        <div class="rounded-xl border border-slate-700 bg-slate-950 p-5">

            <h2 class="font-semibold text-cyan-400">Logo del negocio</h2>

            <p class="mt-1 text-sm text-slate-400">
                Formatos JPG, PNG o WEBP. Máximo 2 MB.
            </p>

            @if(!empty($business?->logo_path))
                <div class="my-5">
                    <p class="mb-2 text-sm text-slate-400">Logo actual</p>

                    <img src="{{ asset('storage/' . $business->logo_path) }}"
                         alt="Logo del negocio"
                         class="h-28 w-28 rounded-xl border border-slate-700 bg-slate-900 object-contain p-2">
                </div>
            @endif

            <input type="file"
                   name="logo"
                   id="logoInput"
                   accept="image/png,image/jpeg,image/webp"
                   class="mt-4 block w-full text-sm text-slate-300 file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-600 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-cyan-500">

            <div id="logoPreviewContainer" class="mt-5 hidden">
                <p class="mb-2 text-sm text-slate-400">Vista previa</p>

                <img id="logoPreview"
                     alt="Vista previa del logo"
                     class="h-28 w-28 rounded-xl border border-slate-700 bg-slate-900 object-contain p-2">
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-700 pt-6">
            <button type="submit"
                    class="rounded-xl bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">
                Guardar datos del negocio
            </button>
        </div>

    </form>

</div>

<script>
document.getElementById('logoInput').addEventListener('change', function () {
    const file = this.files[0];

    if (!file) return;

    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
        alert('Selecciona una imagen JPG, PNG o WEBP de máximo 2 MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        document.getElementById('logoPreview').src = event.target.result;
        document.getElementById('logoPreviewContainer').classList.remove('hidden');
    };

    reader.readAsDataURL(file);
});
</script>

@endsection
