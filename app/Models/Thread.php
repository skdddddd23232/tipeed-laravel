<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thread extends Model
{
    use HasFactory;
    protected $primaryKey = 'thread_id';
    protected $fillable = ['user_id','title','content','image_path','created_at'];
    public $timestamps = false;
    protected $appends = ['score'];
    protected function casts(): array { return ['created_at' => 'datetime']; }

    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
    public function comments(){ return $this->hasMany(Comment::class, 'thread_id', 'thread_id'); }
    public function votes(){ return $this->hasMany(ThreadVote::class, 'thread_id', 'thread_id'); }
    public function getScoreAttribute(): int { return (int)($this->votes()->selectRaw("COALESCE(SUM(CASE WHEN vote='up' THEN 1 WHEN vote='down' THEN -1 ELSE 0 END),0) as s")->value('s') ?? 0); }
}
