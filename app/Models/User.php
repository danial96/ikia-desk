<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar',
        'phone', 'department', 'is_active', 'permissions',
        // Bitrix migration fields
        'bitrix_id', 'first_name', 'last_name', 'position',
        'work_email', 'work_phone', 'personal_phone', 'skype',
        'gender', 'birthday', 'hired_date', 'time_zone',
        'last_login_at', 'bitrix_photo_url', 'last_seen_at',
        'notify_messages', 'notify_messages_sound', 'notify_tasks', 'notify_tasks_sound',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen_at'      => 'datetime',
            'last_login_at'     => 'datetime',
            'password'  => 'hashed',
            'is_active' => 'boolean',
            'permissions' => 'array',
            'notify_messages'       => 'boolean',
            'notify_messages_sound' => 'boolean',
            'notify_tasks'          => 'boolean',
            'notify_tasks_sound'    => 'boolean',
        ];
    }

    /** The timezone this user's dates/times should be shown in — falls back to the app default (Asia/Karachi) if they never set one. */
    public function viewTz(): string { return $this->time_zone ?: config('app.timezone'); }

    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdmin(): bool { return in_array($this->role, ['super_admin', 'admin']); }
    public function canViewAllTasks(): bool { return $this->isSuperAdmin() || !empty($this->permissions['view_all_tasks']); }
    public function canCreateProjects(): bool { return $this->isAdmin() || !empty($this->permissions['create_projects']); }
    /** Admins, and anyone switched on for "create tasks"; only such people may own a task. */
    public function canCreateTasks(): bool { return $this->isAdmin() || !empty($this->permissions['create_tasks']); }

    /** Ids of the active people who may be handed a task's ownership (see TaskController::changeOwner). Cached 60 s. */
    public static function ownerCandidateIds(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('owner_candidate_ids', 60, fn () =>
            static::where('is_active', true)->get(['id', 'role', 'permissions'])
                ->filter(fn (User $u) => $u->canCreateTasks())->pluck('id')->map(fn ($i) => (int) $i)->values()->all()
        );
    }
    /** The sidebar's Payment Terminal tab: the super admin, and anyone an admin switched it on for on the Permissions page. */
    public function canAccessPaymentTerminal(): bool { return $this->isSuperAdmin() || !empty($this->permissions['access_payment_terminal']); }

    public function apiTokens() { return $this->hasMany(ApiToken::class); }
    public function departments() { return $this->belongsToMany(Department::class, 'department_user'); }
    public function projects() { return $this->hasMany(Project::class, 'created_by'); }
    public function tasks() { return $this->hasMany(Task::class, 'assigned_to'); }
    public function createdTasks() { return $this->hasMany(Task::class, 'created_by'); }
    public function taskMemberships() { return $this->hasMany(TaskMember::class); }
    public function conversations() { return $this->belongsToMany(Conversation::class, 'conversation_members')->withPivot('last_read_at'); }
    public function messages() { return $this->hasMany(Message::class); }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        // Own-server initials avatar (was ui-avatars.com: ~25 external requests per page load)
        return url('/avatar-initials?n=' . rawurlencode($this->name));
    }
}
