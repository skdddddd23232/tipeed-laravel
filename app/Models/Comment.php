<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $primaryKey = 'comment_id';
    public $timestamps = false;
    protected $fillable = ['thread_id','user_id','content','parent_id','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
    public function likes(){ return $this->hasMany(CommentLike::class, 'comment_id', 'comment_id'); }
}
