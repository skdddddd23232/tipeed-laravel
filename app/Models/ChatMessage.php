<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;
    protected $table = 'chat_messages';
    protected $primaryKey = 'message_id';
    public $timestamps = false;
    protected $fillable = ['chat_id','user_id','message','file_path','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
}
