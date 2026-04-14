<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseChat extends Model
{
    use HasFactory;
    protected $primaryKey = 'chat_id';
    protected $table = 'course_chats';
    protected $fillable = ['course_id','faculty_id','group_name','class_section','description','invite_code','is_coadmin_allowed','is_approval_allowed','is_student_addition_allowed'];
    public function course(){ return $this->belongsTo(Course::class, 'course_id', 'course_id'); }
    public function faculty(){ return $this->belongsTo(User::class, 'faculty_id', 'userid'); }
    public function members(){ return $this->belongsToMany(User::class, 'course_chat_members', 'chat_id', 'user_id')->withPivot('role')->withTimestamps(); }
    public function messages(){ return $this->hasMany(ChatMessage::class, 'chat_id', 'chat_id'); }
}
