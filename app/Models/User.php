<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'userid';

    protected $fillable = [
        'first_name','last_name','student_id','email','password','role','year_level','is_temp_password','is_active','profile_image',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'is_temp_password' => 'boolean',
            'is_active' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public function getNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function threads() { return $this->hasMany(Thread::class, 'user_id', 'userid'); }
    public function communities() { return $this->belongsToMany(Community::class, 'community_members', 'user_id', 'community_id')->withPivot('role')->withTimestamps(); }
    public function tickets() { return $this->hasMany(Ticket::class, 'user_id', 'userid'); }
}
