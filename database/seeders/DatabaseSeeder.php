<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CalendarEvent;
use App\Models\Community;
use App\Models\Course;
use App\Models\CourseChat;
use App\Models\Thread;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@tipeed.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'year_level' => 0,
            'is_active' => 1,
        ]);

        $faculty = User::create([
            'first_name' => 'Faculty',
            'last_name' => 'Member',
            'email' => 'faculty@tipeed.test',
            'password' => Hash::make('password'),
            'role' => 'faculty',
            'year_level' => 0,
            'is_active' => 1,
        ]);

        $student = User::create([
            'first_name' => 'Student',
            'last_name' => 'User',
            'email' => 'student@tipeed.test',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => '2026-0001',
            'year_level' => 2,
            'is_active' => 1,
        ]);

        $course = Course::create(['course_code' => 'BSIT', 'course_name' => 'Bachelor of Science in Information Technology']);

        $chat = CourseChat::create([
            'course_id' => $course->course_id,
            'faculty_id' => $faculty->userid,
            'group_name' => 'BSIT General Chat',
            'class_section' => '2A',
            'description' => 'Main class discussion room.',
            'invite_code' => 'WELCOME1',
        ]);
        $chat->members()->attach([$faculty->userid => ['role' => 'faculty'], $student->userid => ['role' => 'student']]);

        Announcement::create([
            'title' => 'Welcome to TiPeed',
            'content' => 'This Laravel rebuild keeps the same spirit of your original campus platform.',
            'type' => 'general',
            'created_by' => $admin->userid,
        ]);

        CalendarEvent::create([
            'title' => 'Orientation',
            'description' => 'Initial orientation event.',
            'event_date' => now()->addDays(3),
            'created_by' => $admin->userid,
        ]);

        $community = Community::create([
            'name' => 'Campus Creators',
            'description' => 'A community for sharing ideas and projects.',
            'category' => 'Student Life',
            'privacy' => 'public',
            'created_by' => $student->userid,
            'status' => 'approved',
            'approval_status' => 'approved',
        ]);
        $community->members()->attach([$student->userid => ['role' => 'owner'], $faculty->userid => ['role' => 'member']]);

        Thread::create([
            'user_id' => $student->userid,
            'title' => 'First post',
            'content' => 'The feed, tickets, communities, calendar, and course chat are now under one Laravel app.',
            'created_at' => now(),
        ]);

        Ticket::create([
            'ticket_id' => 'TIC-DEMO001',
            'user_id' => $student->userid,
            'subject' => 'Demo support request',
            'category' => 'general',
            'priority' => 'medium',
            'description' => 'This is a seeded ticket.',
            'status' => 'open',
        ]);
    }
}
