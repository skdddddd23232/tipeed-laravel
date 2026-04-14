<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $primaryKey = 'ticket_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['ticket_id','user_id','subject','category','priority','description','status'];
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
    public function messages(){ return $this->hasMany(TicketMessage::class, 'ticket_id', 'ticket_id'); }
}
