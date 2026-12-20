@extends('layouts.app')

@section('title', 'Nuevo método de pago')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('admin.payment-methods.index') }}"
           class="text-sm text-cyan-400 hover:text-cyan-300">
            ← Volver a métodos de pago
        </a>

        <h1 class="mt-3 text-2xl font-bold text-white">
            Registrar método de pago
        </h1>
        <p class="mt-1 text-sm text-slate-400">
            Configura los datos que visualizarán tus clientes.
        </p>
    </div>

    <form action="{{ route('admin.payment-methods.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5 rounded-2xl border border-slate-700 bg-slate-900 p-6">

        @csrf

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
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Nombre del método *
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Ejemplo: Yape"
                   required
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Tipo de método *
            </label>
            <select name="type" required
                    class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
                <option value="">Seleccionar tipo</option>
                <option value="Billetera digital" @selected(old('type') === 'Billetera digital')>Billetera digital</option>
                <option value="Transferencia bancaria" @selected(old('type') === 'Transferencia bancaria')>Transferencia bancaria</option>
                <option value="Efectivo" @selected(old('type') === 'Efectivo')>Efectivo</option>
                <option value="Otro" @selected(old('type') === 'Otro')>Otro</option>
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Titular de la cuenta
            </label>
            <input type="text" name="account_holder"
                   value="{{ old('account_holder') }}"
                   placeholder="Nombre del titular"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Número o cuenta
            </label>
            <input type="text" name="account_number"
                   value="{{ old('account_number') }}"
                   placeholder="Número de Yape o cuenta bancaria"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Imagen QR
            </label>
            <input type="file" name="qr_image" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 p-3 text-sm text-slate-300">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG o WEBP. Máximo 5 MB.</p>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Instrucciones para el cliente
            </label>
            <textarea name="instructions" rows="3"
                      placeholder="Ejemplo: Realiza el pago y adjunta tu comprobante."
                      class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">{{ old('instructions') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">
                Orden de visualización
            </label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', 0) }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white outline-none focus:border-cyan-400">
        </div>

        <label class="flex items-center gap-3 text-sm text-slate-300">
            <input type="checkbox" name="active" value="1"
                   @checked(old('active', true))
                   class="h-4 w-4 rounded border-slate-600 bg-slate-800 text-cyan-500">
            Activar método de pago
        </label>

        <div class="flex flex-col gap-3 pt-3 sm:flex-row">
            <button type="submit"
                    class="rounded-xl bg-cyan-500 px-6 py-3 font-bold text-slate-950 hover:bg-cyan-400">
                Guardar método
            </button>

            <a href="{{ route('admin.payment-methods.index') }}"
               class="rounded-xl border border-slate-600 px-6 py-3 text-center text-slate-300 hover:bg-slate-800">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
