<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
        protected $fillable = [
            'name',
            'email',
            'password',
            'role_id',
            'school_id',
            'department_id',
            'status',
            'last_login_at',
        ];
        public function isAdmin(): bool
        {
            return $this->role?->name === 'admin';
        }


        public function isTeacher(): bool
        {
            return $this->role?->name === 'teacher';
        }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
        public function role()
        {
            return $this->belongsTo(Role::class);
        }
        
        public function school()
        {
            return $this->belongsTo(\App\Models\School::class);
        }

        public function department()
        {
            return $this->belongsTo(\App\Models\Department::class);
        }
        protected $hidden = [
            'password',
            'remember_token',
        ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
