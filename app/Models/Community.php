<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;
    protected $primaryKey = 'communities_id';
    protected $fillable = ['name','description','category','privacy','access_code','created_by','status','approval_status','approved_by','approved_at','cover_path'];
    protected function casts(): array { return ['approved_at' => 'datetime']; }
    public function creator(){ return $this->belongsTo(User::class, 'created_by', 'userid'); }
    public function members(){ return $this->belongsToMany(User::class, 'community_members', 'community_id', 'user_id')->withPivot('role')->withTimestamps(); }
    public function messages(){ return $this->hasMany(CommunityMessage::class, 'community_id', 'communities_id'); }
}
