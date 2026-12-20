@extends('layouts.app')

@section('title', 'Editar método de pago')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('admin.payment-methods.index') }}"
           class="text-sm text-cyan-400 hover:text-cyan-300">
            ← Volver a métodos de pago
        </a>

        <h1 class="mt-3 text-2xl font-bold text-white">
            Editar {{ $paymentMethod->name }}
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Actualiza la información del método de pago.
        </p>
    </div>

    <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5 rounded-2xl border border-slate-700 bg-slate-900 p-6">

        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Nombre *</label>
            <input type="text" name="name"
                   value="{{ old('name', $paymentMethod->name) }}" required
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Tipo *</label>
            <input type="text" name="type"
                   value="{{ old('type', $paymentMethod->type) }}" required
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Titular</label>
            <input type="text" name="account_holder"
                   value="{{ old('account_holder', $paymentMethod->account_holder) }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Número o cuenta</label>
            <input type="text" name="account_number"
                   value="{{ old('account_number', $paymentMethod->account_number) }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        @if($paymentMethod->qr_image)
            <div>
                <p class="mb-2 text-sm font-medium text-slate-300">QR actual</p>
                <img src="{{ asset('storage/'.$paymentMethod->qr_image) }}"
                     alt="QR actual"
                     class="h-40 w-40 rounded-xl bg-white object-contain p-2">
            </div>
        @endif

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                {{ $paymentMethod->qr_image ? 'Reemplazar imagen QR' : 'Subir imagen QR' }}
            </label>
            <input type="file" name="qr_image" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 p-3 text-sm text-slate-300">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG o WEBP. Máximo 5 MB.</p>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Instrucciones</label>
            <textarea name="instructions" rows="3"
                      class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Orden de visualización</label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $paymentMethod->sort_order) }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <label class="flex items-center gap-3 text-sm text-slate-300">
            <input type="checkbox" name="active" value="1"
                   @checked(old('active', $paymentMethod->active))
                   class="h-4 w-4 rounded border-slate-600 bg-slate-800 text-cyan-500">
            Método activo
        </label>

        <div class="flex flex-col gap-3 pt-3 sm:flex-row">
            <button type="submit"
                    class="rounded-xl bg-cyan-500 px-6 py-3 font-bold text-slate-950 hover:bg-cyan-400">
                Guardar cambios
            </button>

            <a href="{{ route('admin.payment-methods.index') }}"
               class="rounded-xl border border-slate-600 px-6 py-3 text-center text-slate-300 hover:bg-slate-800">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
