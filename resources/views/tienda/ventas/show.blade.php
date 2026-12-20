@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Comprobante de venta</h2>
            <p class="text-muted">Detalle de la operación realizada.</p>
        </div>

        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary">
                Imprimir comprobante
            </button>

            @if(auth()->user()->role === 'admin' && $venta->estado === 'completada')
                <button type="button" class="btn btn-danger"
                    onclick="document.getElementById('formAnular').style.display='block'">
                    Anular venta
                </button>
            @endif

            <a href="{{ route('tienda.ventas.index') }}" class="btn btn-secondary">
                Volver a ventas
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(auth()->user()->role === 'admin' && $venta->estado === 'completada')
        <div id="formAnular" class="card border-danger mb-4" style="display:none;">
            <div class="card-body">
                <h5 class="text-danger">Confirmar anulación</h5>
                <p>Esta operación devolverá los productos al inventario.</p>

                <form action="{{ route('tienda.ventas.anular', $venta) }}" method="POST"
                    onsubmit="return confirm('¿Estás seguro de anular esta venta?');">
                    @csrf

                    <label class="form-label">Motivo de anulación</label>
                    <input type="text" name="motivo_anulacion"
                        class="form-control mb-3"
                        maxlength="255"
                        value="{{ old('motivo_anulacion') }}"
                        required>

                    <button type="submit" class="btn btn-danger">
                        Confirmar anulación
                    </button>

                    <button type="button" class="btn btn-secondary"
                        onclick="document.getElementById('formAnular').style.display='none'">
                        Cancelar
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="card" id="comprobante">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h2>CLAN OF GAMERS</h2>
                <h5>TIENDA - COMPROBANTE INTERNO</h5>
                <p class="text-muted">Registro de venta</p>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Código:</strong> {{ $venta->codigo }}</p>
                    <p><strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i:s') }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Asesor:</strong> {{ $venta->usuario->full_name ?? 'Usuario' }}</p>
                    <p>
                        <strong>Estado:</strong>
                        @if($venta->estado === 'completada')
                            <span class="badge bg-success">Completada</span>
                        @else
                            <span class="badge bg-danger">Anulada</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-end">Precio unitario</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($venta->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->nombre_producto }}</td>
                                <td class="text-center">{{ $detalle->cantidad }}</td>
                                <td class="text-end">
                                    S/ {{ number_format($detalle->precio_unitario, 2) }}
                                </td>
                                <td class="text-end">
                                    S/ {{ number_format($detalle->subtotal, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <table class="table">
                        <tr>
                            <th>Subtotal:</th>
                            <td class="text-end">
                                S/ {{ number_format($venta->subtotal, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Total:</th>
                            <th class="text-end">
                                S/ {{ number_format($venta->total, 2) }}
                            </th>
                        </tr>
                        <tr>
                            <th>Método de pago:</th>
                            <td class="text-end">{{ ucfirst($venta->metodo_pago) }}</td>
                        </tr>
                        <tr>
                            <th>Monto recibido:</th>
                            <td class="text-end">
                                S/ {{ number_format($venta->monto_recibido ?? 0, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Vuelto:</th>
                            <td class="text-end">
                                S/ {{ number_format($venta->vuelto, 2) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($venta->estado === 'anulada')
                <div class="alert alert-danger mt-3">
                    <strong>Venta anulada.</strong>
                    <p class="mb-1">
                        Motivo: {{ $venta->motivo_anulacion ?? 'No especificado' }}
                    </p>
                    <p class="mb-1">
                        Fecha: {{ $venta->anulada_en?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                    <p class="mb-0">
                        Responsable: {{ $venta->administradorAnulacion->full_name ?? 'No disponible' }}
                    </p>
                </div>
            @endif

            <hr>

            <div class="text-center mt-4">
                <p><strong>Gracias por tu compra.</strong></p>
                <small class="text-muted">
                    Documento interno de control de ventas de TIENDA.
                    No sustituye un comprobante tributario electrónico.
                </small>
            </div>

        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #comprobante,
    #comprobante * {
        visibility: visible;
    }

    #comprobante {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
    }
}
</style>
@endsection
