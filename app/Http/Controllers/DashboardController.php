<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $isAdmin = in_array($user->role, [
            'admin',
            'administrador',
            'administrator'
        ]);

        // Estadísticas generales de máquinas
        $totalMachines = DB::table('machines')->count();

        $availableMachines = DB::table('machines')
            ->where('status', 'available')
            ->count();

        $occupiedMachines = DB::table('machines')
            ->where('status', 'occupied')
            ->count();

        $maintenanceMachines = DB::table('machines')
            ->where('status', 'maintenance')
            ->count();

        $totalCustomers = DB::table('customers')->count();

        // Datos personales del asesor
        $mySessions = DB::table('sessions')
            ->where('started_by', $user->id);

        $myTotalSessions = (clone $mySessions)->count();

        $myActiveSessions = (clone $mySessions)
            ->where('status', 'active')
            ->count();

        $myFinishedSessions = (clone $mySessions)
            ->where('status', 'finished')
            ->count();

        $myIncome = DB::table('session_payments')
            ->where('registered_by', $user->id)
            ->whereIn('payment_method', ['cash', 'yape', 'plin'])
            ->sum('amount');

        return view('dashboard', compact(
            'isAdmin',
            'totalMachines',
            'availableMachines',
            'occupiedMachines',
            'maintenanceMachines',
            'totalCustomers',
            'myTotalSessions',
            'myActiveSessions',
            'myFinishedSessions',
            'myIncome'
        ));
    }
}
