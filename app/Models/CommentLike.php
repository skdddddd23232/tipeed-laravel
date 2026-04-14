<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommentLike extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['comment_id','user_id','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
}
