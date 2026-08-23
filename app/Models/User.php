<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'phone',
        'designation',
        'department',
        'join_date',
        'monthly_gross',
        'basic_percent',
        'hra_percent',
        'pan_number',
        'pf_account_no',
        'bank_account_no',
        'bank_ifsc',
        'manager_id',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'join_date' => 'date',
            'monthly_gross' => 'decimal:2',
            'basic_percent' => 'decimal:2',
            'hra_percent' => 'decimal:2',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function directReports()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'current_assignee_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin') || $this->hasRole('admin');
    }

    public function getActiveRoleAttribute()
    {
        $sessionRole = session('active_role');
        if ($sessionRole && ($this->hasRole($sessionRole) || $this->isSuperAdmin())) {
            return $sessionRole;
        }
        return $this->roles->first()?->slug ?? 'developer';
    }
}
