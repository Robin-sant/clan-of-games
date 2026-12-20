@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Nueva venta</h2>
            <p class="text-muted">Selecciona productos y registra la operación.</p>
        </div>

        <a href="{{ route('tienda.ventas.index') }}" class="btn btn-secondary">
            Volver a ventas
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tienda.ventas.store') }}" method="POST" id="formVenta">
        @csrf

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <strong>Productos disponibles</strong>
                    </div>

                    <div class="card-body">
                        <input
                            type="text"
                            id="buscarProducto"
                            class="form-control mb-3"
                            placeholder="Buscar producto..."
                        >

                        <div class="row g-3" id="listaProductos">
                            @foreach($productos as $producto)
                                <div
                                    class="col-md-6 producto-item"
                                    data-nombre="{{ strtolower($producto->nombre) }}"
                                    data-sku="{{ strtolower($producto->codigo_sku ?? '') }}"
                                >
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6>{{ $producto->nombre }}</h6>

                                            <p class="mb-1">
                                                Precio:
                                                <strong>
                                                    S/ {{ number_format($producto->precio_venta, 2) }}
                                                </strong>
                                            </p>

                                            <p class="text-muted">
                                                Stock: {{ $producto->stock }}
                                            </p>

                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm w-100 agregarProducto"
                                                data-id="{{ $producto->id }}"
                                                data-nombre="{{ $producto->nombre }}"
                                                data-precio="{{ $producto->precio_venta }}"
                                                data-stock="{{ $producto->stock }}"
                                            >
                                                Agregar al carrito
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($productos->isEmpty())
                            <p class="text-center text-muted">
                                No hay productos disponibles con stock.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <strong>Carrito de venta</strong>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody id="carrito">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Carrito vacío
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <h4 class="text-end">
                            Total: S/ <span id="total">0.00</span>
                        </h4>

                        <input type="hidden" name="productos_json" id="productosJson">
                        <div id="camposProductos"></div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Métodos de pago</h5>

                            <button
                                type="button"
                                class="btn btn-outline-primary btn-sm"
                                id="agregarPago"
                            >
                                + Agregar método
                            </button>
                        </div>

                        <div id="listaPagos">
                            <div class="row g-2 mb-2 pago-item">
                                <div class="col-6">
                                    <label class="form-label">Método</label>
                                    <select
                                        name="pagos[0][metodo_pago]"
                                        class="form-select metodo-pago"
                                        required
                                    >
                                        <option value="efectivo">Efectivo</option>
                                        <option value="yape">Yape</option>
                                        <option value="plin">Plin</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="otros">Otros</option>
                                    </select>
                                </div>

                                <div class="col-5">
                                    <label class="form-label">Importe (S/)</label>
                                    <input
                                        type="number"
                                        name="pagos[0][importe]"
                                        class="form-control importe-pago"
                                        min="0.01"
                                        step="0.01"
                                        value="0.00"
                                        required
                                    >
                                </div>

                                <div class="col-1 d-flex align-items-end">
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm eliminarPago"
                                        disabled
                                        title="No se puede eliminar el único método"
                                    >
                                        X
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="border rounded p-3 mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total de la venta:</span>
                                <strong>S/ <span id="resumenTotal">0.00</span></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Total pagado:</span>
                                <strong>S/ <span id="totalPagado">0.00</span></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Pendiente:</span>
                                <strong class="text-danger">
                                    S/ <span id="pendiente">0.00</span>
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span>Vuelto:</span>
                                <strong>
                                    S/ <span id="vuelto">0.00</span>
                                </strong>
                            </div>
                        </div>

                        <div id="mensajePago" class="mt-3"></div>

                        <button
                            type="submit"
                            id="btnRegistrar"
                            class="btn btn-success w-100 mt-3"
                            disabled
                        >
                            Registrar venta
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const carrito = {};

    const cuerpoCarrito = document.getElementById('carrito');
    const totalElemento = document.getElementById('total');
    const camposProductos = document.getElementById('camposProductos');
    const listaPagos = document.getElementById('listaPagos');
    const mensajePago = document.getElementById('mensajePago');
    const btnRegistrar = document.getElementById('btnRegistrar');

    let contadorPagos = 1;

    function calcularTotalCentimos() {
        return Object.values(carrito).reduce((total, item) => {
            return total + Math.round(item.precio * 100) * item.cantidad;
        }, 0);
    }

    function obtenerPagos() {
        return Array.from(listaPagos.querySelectorAll('.pago-item')).map(fila => {
            const metodo = fila.querySelector('.metodo-pago').value;
            const importe = parseFloat(fila.querySelector('.importe-pago').value) || 0;

            return {
                metodo: metodo,
                importe: Math.round(importe * 100)
            };
        });
    }

    function actualizarResumenPago() {
        const total = calcularTotalCentimos();
        const pagos = obtenerPagos();

        const pagado = pagos.reduce((suma, pago) => suma + pago.importe, 0);
        const diferencia = total - pagado;

        document.getElementById('resumenTotal').textContent =
            (total / 100).toFixed(2);

        document.getElementById('totalPagado').textContent =
            (pagado / 100).toFixed(2);

        document.getElementById('pendiente').textContent =
            (Math.max(0, diferencia) / 100).toFixed(2);

        document.getElementById('vuelto').textContent =
            (Math.max(0, -diferencia) / 100).toFixed(2);

        const pagosValidos = pagos.length > 0 &&
            pagos.every(pago => pago.importe > 0);

        const pagoExacto = total > 0 && pagado === total;

        if (total === 0) {
            mensajePago.innerHTML =
                '<div class="alert alert-secondary mb-0">Agrega productos para registrar el pago.</div>';
            btnRegistrar.disabled = true;
        } else if (!pagosValidos) {
            mensajePago.innerHTML =
                '<div class="alert alert-warning mb-0">Ingresa un importe mayor a cero en cada método de pago.</div>';
            btnRegistrar.disabled = true;
        } else if (diferencia > 0) {
            mensajePago.innerHTML =
                '<div class="alert alert-warning mb-0">Falta completar el pago de la venta.</div>';
            btnRegistrar.disabled = true;
        } else if (diferencia < 0) {
            mensajePago.innerHTML =
                '<div class="alert alert-danger mb-0">El importe ingresado supera el total. Ajusta los pagos.</div>';
            btnRegistrar.disabled = true;
        } else {
            mensajePago.innerHTML =
                '<div class="alert alert-success mb-0">Pago completo. Puedes registrar la venta.</div>';
            btnRegistrar.disabled = false;
        }
    }

    function actualizarCarrito() {
        cuerpoCarrito.innerHTML = '';

        Object.values(carrito).forEach(item => {
            const fila = document.createElement('tr');

            const nombre = document.createElement('td');
            nombre.textContent = item.nombre;

            const cantidad = document.createElement('td');
            const input = document.createElement('input');

            input.type = 'number';
            input.min = '1';
            input.max = item.stock;
            input.value = item.cantidad;
            input.className = 'form-control form-control-sm';
            input.style.width = '65px';

            input.addEventListener('change', function () {
                item.cantidad = Math.max(
                    1,
                    Math.min(item.stock, parseInt(this.value) || 1)
                );

                actualizarCarrito();
            });

            cantidad.appendChild(input);

            const subtotal = document.createElement('td');
            subtotal.textContent =
                'S/ ' + (item.precio * item.cantidad).toFixed(2);

            const accion = document.createElement('td');
            const eliminar = document.createElement('button');

            eliminar.type = 'button';
            eliminar.className = 'btn btn-sm btn-danger';
            eliminar.textContent = 'X';

            eliminar.addEventListener('click', function () {
                delete carrito[item.id];
                actualizarCarrito();
            });

            accion.appendChild(eliminar);
            fila.append(nombre, cantidad, subtotal, accion);
            cuerpoCarrito.appendChild(fila);
        });

        if (Object.keys(carrito).length === 0) {
            cuerpoCarrito.innerHTML =
                '<tr><td colspan="4" class="text-center text-muted">Carrito vacío</td></tr>';
        }

        const totalCentimos = calcularTotalCentimos();
        const total = totalCentimos / 100;

        totalElemento.textContent = total.toFixed(2);

        camposProductos.innerHTML = '';

        Object.values(carrito).forEach((item, index) => {
            const id = document.createElement('input');
            id.type = 'hidden';
            id.name = `productos[${index}][producto_id]`;
            id.value = item.id;

            const cantidad = document.createElement('input');
            cantidad.type = 'hidden';
            cantidad.name = `productos[${index}][cantidad]`;
            cantidad.value = item.cantidad;

            camposProductos.append(id, cantidad);
        });

        // Si solo existe un método, su importe sigue automáticamente el total.
        const filasPago = listaPagos.querySelectorAll('.pago-item');

        if (filasPago.length === 1) {
            filasPago[0].querySelector('.importe-pago').value =
                total.toFixed(2);
        }

        actualizarResumenPago();
    }

    function agregarFilaPago() {
        const indice = contadorPagos++;

        const fila = document.createElement('div');
        fila.className = 'row g-2 mb-2 pago-item';

        fila.innerHTML = `
            <div class="col-6">
                <label class="form-label">Método</label>
                <select
                    name="pagos[${indice}][metodo_pago]"
                    class="form-select metodo-pago"
                    required
                >
                    <option value="efectivo">Efectivo</option>
                    <option value="yape">Yape</option>
                    <option value="plin">Plin</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="otros">Otros</option>
                </select>
            </div>

            <div class="col-5">
                <label class="form-label">Importe (S/)</label>
                <input
                    type="number"
                    name="pagos[${indice}][importe]"
                    class="form-control importe-pago"
                    min="0.01"
                    step="0.01"
                    value="0.00"
                    required
                >
            </div>

            <div class="col-1 d-flex align-items-end">
                <button
                    type="button"
                    class="btn btn-outline-danger btn-sm eliminarPago"
                >X</button>
            </div>
        `;

        listaPagos.appendChild(fila);
        actualizarResumenPago();
    }

    document.querySelectorAll('.agregarProducto').forEach(boton => {
        boton.addEventListener('click', function () {
            const id = this.dataset.id;
            const stock = parseInt(this.dataset.stock);

            if (carrito[id]) {
                if (carrito[id].cantidad >= stock) {
                    alert('No hay más unidades disponibles.');
                    return;
                }

                carrito[id].cantidad++;
            } else {
                carrito[id] = {
                    id: id,
                    nombre: this.dataset.nombre,
                    precio: parseFloat(this.dataset.precio),
                    stock: stock,
                    cantidad: 1
                };
            }

            actualizarCarrito();
        });
    });

    document.getElementById('buscarProducto').addEventListener('input', function () {
        const texto = this.value.toLowerCase();

        document.querySelectorAll('.producto-item').forEach(elemento => {
            const coincide =
                elemento.dataset.nombre.includes(texto) ||
                elemento.dataset.sku.includes(texto);

            elemento.style.display = coincide ? '' : 'none';
        });
    });

    document.getElementById('agregarPago').addEventListener('click', function () {
        agregarFilaPago();
    });

    listaPagos.addEventListener('input', function (e) {
        if (e.target.classList.contains('importe-pago')) {
            actualizarResumenPago();
        }
    });

    listaPagos.addEventListener('change', function (e) {
        if (e.target.classList.contains('metodo-pago')) {
            actualizarResumenPago();
        }
    });

    listaPagos.addEventListener('click', function (e) {
        if (e.target.classList.contains('eliminarPago')) {
            const filas = listaPagos.querySelectorAll('.pago-item');

            if (filas.length <= 1) {
                return;
            }

            e.target.closest('.pago-item').remove();
            actualizarResumenPago();
        }
    });

    document.getElementById('formVenta').addEventListener('submit', function (e) {
        if (Object.keys(carrito).length === 0) {
            e.preventDefault();
            alert('Agrega al menos un producto.');
            return;
        }

        const total = calcularTotalCentimos();
        const pagos = obtenerPagos();
        const pagado = pagos.reduce((suma, pago) => suma + pago.importe, 0);

        if (
            pagos.length === 0 ||
            pagos.some(pago => pago.importe <= 0) ||
            pagado !== total
        ) {
            e.preventDefault();
            alert('Los pagos deben completar exactamente el total de la venta.');
            return;
        }

        btnRegistrar.disabled = true;
        btnRegistrar.textContent = 'Registrando venta...';
    });

    actualizarCarrito();
});
</script>
@endsection
