<?php

namespace App\Livewire\Admin;

use App\Models\Classes;
use App\Models\Comment;
use App\Models\EnrollmentPeriod;
use App\Models\Event;
use App\Models\Message;
use App\Models\Post;
use App\Models\Program;
use App\Models\RegistrationStudent;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.attendance')]
#[Title('Dashboard Website & Sekolah')]
class WebDashboard extends Component
{
    public function mount(): void
    {
        if (! Auth::user()?->isAdmin()) {
            $this->redirectRoute('attendance.dashboard');

            return;
        }

        Gate::authorize('manage-admin-resources');
    }

    public function getOverviewProperty(): array
    {
        $ppdbCounts = RegistrationStudent::query()
            ->selectRaw('registration_status, COUNT(*) as total')
            ->groupBy('registration_status')
            ->pluck('total', 'registration_status');

        return [
            'ppdb_total' => (int) $ppdbCounts->sum(),
            'ppdb_pending' => (int) ($ppdbCounts['Pending'] ?? 0),
            'ppdb_accepted' => (int) ($ppdbCounts['Accepted'] ?? 0),
            'ppdb_rejected' => (int) ($ppdbCounts['Rejected'] ?? 0),
            'open_periods' => EnrollmentPeriod::where('status', 'Open')->count(),
            'students' => Student::where('status', 'active')->count(),
            'teachers' => Teacher::count(),
            'classes' => Classes::count(),
            'posts' => Post::count(),
            'events' => Event::count(),
            'programs' => Program::count(),
            'messages' => Message::count(),
            'pending_comments' => Schema::hasColumn('comments', 'is_approved')
                ? Comment::where('is_approved', false)->count()
                : Comment::count(),
            'users' => User::count(),
        ];
    }

    public function getRecentPpdbProperty()
    {
        return RegistrationStudent::query()
            ->with('enrollment')
            ->latest('id')
            ->limit(6)
            ->get();
    }

    public function getRecentMessagesProperty()
    {
        return Message::query()
            ->latest('id')
            ->limit(5)
            ->get();
    }

    public function getRecentPostsProperty()
    {
        return Post::query()
            ->with('category')
            ->latest('id')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.web-dashboard');
    }
}
