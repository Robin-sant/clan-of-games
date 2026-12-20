<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MembershipPlanController;
use App\Http\Controllers\MembershipRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CashClosingController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CustomerMembershipRequestController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\BusinessSettingController;
use App\Http\Controllers\Tienda\ProductoController;
use App\Http\Controllers\Tienda\InventarioController;
use App\Http\Controllers\Tienda\VentaController;
use App\Http\Controllers\Tienda\ReporteController;
use App\Http\Controllers\Tienda\ConfiguracionController;
use App\Http\Controllers\SessionConsumptionController;

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PORTAL PÚBLICO DE CLIENTES
|--------------------------------------------------------------------------
*/

Route::prefix('cliente')->name('customer.')->group(function () {

    Route::get('/registro', [CustomerAuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/registro', [CustomerAuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [CustomerAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [CustomerAuthController::class, 'login'])
        ->name('login.store');

    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->middleware('auth:customer_accounts')
        ->name('logout');

    Route::get('/portal', function () {
        return view('customer.dashboard');
    })->middleware('auth:customer_accounts')->name('dashboard');

    Route::middleware('auth:customer_accounts')->group(function () {

        Route::get('/planes', [CustomerMembershipRequestController::class, 'plans'])
            ->name('plans');

        Route::post('/solicitar-membresia', [
            CustomerMembershipRequestController::class,
            'store'
        ])->name('membership.store');

        Route::get('/mis-solicitudes', [
            CustomerMembershipRequestController::class,
            'requests'
        ])->name('membership-requests');

        Route::get('/mis-membresias', [
            CustomerMembershipRequestController::class,
            'memberships'
        ])->name('memberships');
    });
});


/*
|--------------------------------------------------------------------------
| RUTA PRINCIPAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| MÓDULOS PROTEGIDOS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PRINCIPAL
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | SUBSISTEMA TIENDA
    |--------------------------------------------------------------------------
    */

    Route::prefix('tienda')->name('tienda.')->group(function () {

        // Panel principal de TIENDA
        Route::get('/', function () {
            return view('tienda.dashboard');
        })->name('dashboard');

        // Listar productos
        Route::get('/productos', [ProductoController::class, 'index'])
            ->name('productos.index');

        // Formulario para crear productos
        Route::get('/productos/crear', [ProductoController::class, 'create'])
            ->name('productos.create');

        // Guardar productos
        Route::post('/productos', [ProductoController::class, 'store'])
            ->name('productos.store');

        // Formulario para editar productos
        Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])
            ->name('productos.edit');

        // Actualizar productos
        Route::put('/productos/{producto}', [ProductoController::class, 'update'])
            ->name('productos.update');

        // Eliminar productos
        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
            ->name('productos.destroy');

        // CATEGORÍAS
        Route::resource('categorias', \App\Http\Controllers\Tienda\CategoriaController::class)
            ->except(['show', 'destroy']);

        Route::patch('/categorias/{categoria}/estado', [
            \App\Http\Controllers\Tienda\CategoriaController::class,
            'toggleStatus'
        ])->name('categorias.toggle');
        Route::get('/inventario', [InventarioController::class, 'index'])
            ->name('inventario.index');

        Route::post('/inventario/movimientos', [InventarioController::class, 'store'])
            ->name('inventario.store');
        // MÓDULO DE VENTAS
        Route::get('/ventas', [VentaController::class, 'index'])
            ->name('ventas.index');

        Route::get('/ventas/crear', [VentaController::class, 'create'])
            ->name('ventas.create');

        Route::post('/ventas', [VentaController::class, 'store'])
            ->name('ventas.store');

        Route::get('/ventas/{venta}', [VentaController::class, 'show'])
            ->name('ventas.show');
        Route::post('/ventas/{venta}/anular', [VentaController::class, 'anular'])
        ->name('ventas.anular');
        Route::get('/reportes', [ReporteController::class, 'index'])
        ->name('reportes.index');
        Route::get('/configuracion', [ConfiguracionController::class, 'index'])
        ->name('configuracion.index');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])
        ->name('configuracion.update');
    });


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE MÁQUINAS
    |--------------------------------------------------------------------------
    */

    Route::get('/machines', [MachineController::class, 'index'])
        ->name('machines.index');

    Route::get('/machines/create', [MachineController::class, 'create'])
        ->name('machines.create');

    Route::post('/machines', [MachineController::class, 'store'])
        ->name('machines.store');

    Route::get('/machines/{machine}/edit', [MachineController::class, 'edit'])
        ->name('machines.edit');

    Route::put('/machines/{machine}', [MachineController::class, 'update'])
        ->name('machines.update');

    Route::post('/machines/{machine}/maintenance', [MachineController::class, 'maintenance'])
        ->name('machines.maintenance');

    Route::post('/machines/{machine}/available', [MachineController::class, 'available'])
        ->name('machines.available');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE CLIENTES
    |--------------------------------------------------------------------------
    */

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');


    /*
    |--------------------------------------------------------------------------
    | PLANES DE MEMBRESÍA
    |--------------------------------------------------------------------------
    */

    Route::get('/membership-plans', [MembershipPlanController::class, 'index'])
        ->name('membership-plans.index');

    Route::get('/membership-plans/create', [MembershipPlanController::class, 'create'])
        ->name('membership-plans.create');

    Route::post('/membership-plans', [MembershipPlanController::class, 'store'])
        ->name('membership-plans.store');

    Route::get('/membership-plans/{membershipPlan}/edit', [MembershipPlanController::class, 'edit'])
        ->name('membership-plans.edit');

    Route::put('/membership-plans/{membershipPlan}', [MembershipPlanController::class, 'update'])
        ->name('membership-plans.update');

    Route::patch('/membership-plans/{membershipPlan}/toggle', [MembershipPlanController::class, 'toggleStatus'])
        ->name('membership-plans.toggle');


    /*
    |--------------------------------------------------------------------------
    | SOLICITUDES DE MEMBRESÍA
    |--------------------------------------------------------------------------
    */

    Route::get('/membership-requests', [MembershipRequestController::class, 'index'])
        ->name('membership-requests.index');

    Route::patch('/membership-requests/{membershipRequest}/approve', [MembershipRequestController::class, 'approve'])
        ->name('membership-requests.approve');

    Route::patch('/membership-requests/{membershipRequest}/reject', [MembershipRequestController::class, 'reject'])
        ->name('membership-requests.reject');

    Route::get('/membership-requests/{membershipRequest}/proof', [MembershipRequestController::class, 'showProof'])
        ->name('membership-requests.proof');

    Route::get('/membership-requests/{membershipRequest}/payment-qr', [MembershipRequestController::class, 'showPaymentQr'])
        ->name('membership-requests.payment-qr');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE SESIONES
    |--------------------------------------------------------------------------
    */

    Route::get('/sessions', [SessionController::class, 'index'])
        ->name('sessions.index');

    Route::post('/sessions', [SessionController::class, 'store'])
        ->name('sessions.store');

    Route::post('/sessions/lookup-subscriber', [SessionController::class, 'lookupSubscriber'])
        ->name('sessions.lookup-subscriber');

    Route::post('/sessions/{id}/pause', [SessionController::class, 'pause'])
        ->name('sessions.pause');

    Route::post('/sessions/{id}/resume', [SessionController::class, 'resume'])
        ->name('sessions.resume');

    Route::post('/sessions/{id}/finish', [SessionController::class, 'finish'])
        ->name('sessions.finish');

    Route::patch('/sessions/{id}/details', [SessionController::class, 'updateDetails'])
        ->name('sessions.details');

    Route::patch('/sessions/{id}/change-machine', [SessionController::class, 'changeMachine'])
        ->name('sessions.change-machine');

    Route::get('/sessions/history', [SessionController::class, 'history'])
        ->name('sessions.history');
    // GESTIÓN DE GOLOSINAS POR SESIÓN
    Route::post(
    '/sessions/{sessionId}/consumptions',
    [SessionConsumptionController::class, 'store']
    )->name('sessions.consumptions.store');

    Route::delete(
    '/sessions/{sessionId}/consumptions/{consumptionId}',
    [SessionConsumptionController::class, 'destroy']
    )->name('sessions.consumptions.destroy');    


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE PAGOS
    |--------------------------------------------------------------------------
    */

    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::post('/payments/{id}', [PaymentController::class, 'store'])
        ->name('payments.store');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE CIERRE DE CAJA
    |--------------------------------------------------------------------------
    */

    Route::get('/cash-closing', [CashClosingController::class, 'index'])
        ->name('cash-closing.index');

    Route::post('/cash-closing', [CashClosingController::class, 'store'])
        ->name('cash-closing.store');

    Route::post('/cash-closing/{id}/reopen', [CashClosingController::class, 'reopen'])
        ->name('cash-closing.reopen');

    Route::post('/cash-closing/fund/open', [CashClosingController::class, 'openFund'])
        ->name('cash-closing.fund.open');

    Route::post('/cash-closing/fund/replenish', [CashClosingController::class, 'replenishFund'])
        ->name('cash-closing.fund.replenish');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE GASTOS
    |--------------------------------------------------------------------------
    */

    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');

    Route::post('/expenses', [ExpenseController::class, 'store'])
        ->name('expenses.store');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE REPORTES Y ESTADÍSTICAS
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE CONFIGURACIÓN
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::get('/business-settings', [BusinessSettingController::class, 'index'])
        ->name('business-settings.index');

    Route::put('/business-settings', [BusinessSettingController::class, 'update'])
        ->name('business-settings.update');


    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN DE TARIFAS
    |--------------------------------------------------------------------------
    */

    Route::get('/tariff-settings', [
        \App\Http\Controllers\TariffSettingController::class,
        'index'
    ])->name('tariff-settings.index');

    Route::put('/tariff-settings', [
        \App\Http\Controllers\TariffSettingController::class,
        'update'
    ])->name('tariff-settings.update');


    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN - USUARIOS Y ASESORES
    |--------------------------------------------------------------------------
    */

    Route::prefix('settings/users')
        ->name('settings.users.')
        ->controller(UserManagementController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::patch('/{id}/toggle', 'toggleStatus')->name('toggle');
        });


    /*
    |--------------------------------------------------------------------------
    | MÓDULO DE USUARIOS Y PERMISOS
    |--------------------------------------------------------------------------
    */

    Route::prefix('users')->name('users.')->group(function () {

        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::patch('/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::put('/{id}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });


    /*
    |--------------------------------------------------------------------------
    | CONSULTA DE MEMBRESÍAS
    |--------------------------------------------------------------------------
    */

    Route::get('/memberships', [MembershipController::class, 'index'])
        ->name('memberships.index');


    /*
    |--------------------------------------------------------------------------
    | MÉTODOS DE PAGO
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin/payment-methods')
        ->name('admin.payment-methods.')
        ->controller(PaymentMethodController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{paymentMethod}/edit', 'edit')->name('edit');
            Route::put('/{paymentMethod}', 'update')->name('update');
            Route::patch('/{paymentMethod}/toggle', 'toggle')->name('toggle');
        });
});
