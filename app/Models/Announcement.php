<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    protected $primaryKey = 'announcement_id';
    protected $fillable = ['title','content','type','created_by'];
    public function author(){ return $this->belongsTo(User::class, 'created_by', 'userid'); }
}
