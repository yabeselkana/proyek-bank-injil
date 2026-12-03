<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PortalController extends Controller
{
    public function login()
    {
        return view('portal.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi belum sesuai.']);
        }
        $request->session()->regenerate();

        return redirect()->intended('/peserta');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function index(Request $request)
    {
        $courses = $request->user()->courses()->published()->with(['lessons' => fn ($query) => $query->published()])->get();
        $events = Event::published()->where(fn ($query) => $query->where('is_public', true)->orWhereIn('course_id', $courses->pluck('id')))->orderBy('starts_at')->get();
        $participantGroups = $request->user()->participantGroups()->orderBy('name')->with([
            'members' => static function (BelongsToMany $query): void {
                $query->select(['users.id', 'users.name', 'users.participant_category'])->orderBy('users.name');
            },
        ])->get();

        return view('portal.index', compact('courses', 'events', 'participantGroups'));
    }

    private function authorizeLesson(Request $request, Lesson $lesson): void
    {
        abort_unless($lesson->is_published && $lesson->course?->is_published, 404);
        abort_unless($request->user()->courses()->whereKey($lesson->course_id)->exists(), 403);
    }

    public function lesson(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);

        return view('portal.lesson', compact('lesson'));
    }

    public function download(Request $request, Lesson $lesson)
    {
        $this->authorizeLesson($request, $lesson);
        abort_unless($lesson->file_path && str_starts_with($lesson->file_path, 'materials/') && ! str_contains($lesson->file_path, '..'), 404);
        abort_unless(Storage::disk('local')->exists($lesson->file_path), 404);

        return Storage::disk('local')->download($lesson->file_path);
    }
}
