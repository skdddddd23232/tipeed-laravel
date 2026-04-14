<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityMessage extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['community_id','user_id','message','file_path','created_at'];
    protected function casts(): array { return ['created_at' => 'datetime']; }
    public function user(){ return $this->belongsTo(User::class, 'user_id', 'userid'); }
    public function community(){ return $this->belongsTo(Community::class, 'community_id', 'communities_id'); }
}
