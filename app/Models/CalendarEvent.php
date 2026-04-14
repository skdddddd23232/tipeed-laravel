<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use HasFactory;
    protected $primaryKey = 'event_id';
    protected $fillable = ['title','description','event_date','created_by'];
    protected function casts(): array { return ['event_date' => 'datetime']; }
    public function author(){ return $this->belongsTo(User::class, 'created_by', 'userid'); }
}
