<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['ticket_id','user_id','sender','message','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
}
