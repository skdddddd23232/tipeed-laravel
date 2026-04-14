<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $primaryKey = 'report_id';
    protected $fillable = ['report_code','user_id','thread_id','comment_id','reported_content','description','status','created_at'];
    public $timestamps = false;
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
}
