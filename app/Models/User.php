<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'username',
        'password_hash',
        'role',
        'active',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    //Obtener el hash de contraseña del usuario
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    //Indicar a Laravel el nombre de la columna de contraseña
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    // Sesiones iniciadas por el usuario
    public function startedSessions()
    {
        return $this->hasMany(Session::class, 'started_by');
    }

    // Sesiones finalizadas por el usuario
    public function endedSessions()
    {
        return $this->hasMany(Session::class, 'ended_by');
    }

    // Gastos registrados
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    // Pagos de membresías registrados
    public function membershipPayments()
    {
        return $this->hasMany(MembershipPayment::class, 'registered_by');
    }

    // Solicitudes de membresía revisadas
    public function reviewedMembershipRequests()
    {
        return $this->hasMany(MembershipRequest::class, 'reviewed_by');
    }

    // Cierres de caja realizados
    public function cashClosings()
    {
        return $this->hasMany(CashClosing::class, 'closed_by');
    }

    // Cierres de caja reabiertos
    public function reopenedCashClosings()
    {
        return $this->hasMany(CashClosing::class, 'reopened_by');
    }

    // Auditorías realizadas
    public function cashClosingAudits()
    {
        return $this->hasMany(CashClosingAudit::class, 'performed_by');
    }

    //Comprobar si el usuario es administrador
    public function isAdmin(): bool
    {
        return in_array(
            strtolower($this->role ?? ''),
            ['admin', 'administrador', 'administrator'],
            true
        );
    }

    //Comprobar si el usuario es asesor
    public function isAdvisor(): bool
    {
        return strtolower($this->role ?? '') === 'asesor';
    }
}
