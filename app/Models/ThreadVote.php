<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThreadVote extends Model
{
    use HasFactory;
    protected $table = 'thread_vote';
    public $timestamps = false;
    protected $fillable = ['user_id','thread_id','vote','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
}
