<?php

namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Plan;
use App\Services\SuperAdminAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SuperAdminAnnouncementController extends Controller
{
    public function __construct(
        protected SuperAdminAuditService $audit
    ) {}

    public function index()
    {
        $announcements = Announcement::with(['creator', 'targetPlan'])
            ->withCount('dismissedByUsers')
            ->latest()
            ->paginate(15);

        $plans = Plan::orderBy('price')->get();

        return view('saas.superadmin.announcements.index', compact('announcements', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePayload($request);
        $data['created_by'] = Auth::id();

        $announcement = Announcement::create($data);

        $this->audit->log(
            'announcement.created',
            "Membuat pengumuman baru: {$announcement->title}.",
            $announcement,
            null,
            ['target_audience' => $announcement->target_audience, 'type' => $announcement->type]
        );

        return back()->with('success', "Pengumuman \"{$announcement->title}\" berhasil diterbitkan.");
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $this->validatePayload($request);
        $announcement->update($data);

        $this->audit->log(
            'announcement.updated',
            "Memperbarui pengumuman: {$announcement->title}.",
            $announcement,
            null,
            ['target_audience' => $announcement->target_audience, 'type' => $announcement->type]
        );

        return back()->with('success', "Pengumuman \"{$announcement->title}\" berhasil diperbarui.");
    }

    public function toggleActive(Announcement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);

        $this->audit->log(
            'announcement.toggled',
            ($announcement->is_active ? 'Mengaktifkan' : 'Menonaktifkan') . " pengumuman: {$announcement->title}.",
            $announcement,
            null,
            ['is_active' => $announcement->is_active]
        );

        $state = $announcement->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Pengumuman \"{$announcement->title}\" {$state}.");
    }

    public function destroy(Announcement $announcement)
    {
        $title = $announcement->title;
        $announcement->delete();

        $this->audit->log(
            'announcement.deleted',
            "Menghapus pengumuman: {$title}."
        );

        return back()->with('success', "Pengumuman \"{$title}\" berhasil dihapus.");
    }

    /**
     * Tutup (dismiss) banner pengumuman untuk user tenant yang sedang login.
     */
    public function dismiss(Request $request, Announcement $announcement)
    {
        DB::table('announcement_dismissals')->updateOrInsert(
            [
                'announcement_id' => $announcement->id,
                'user_id' => Auth::id(),
            ],
            [
                'dismissed_at' => now(),
            ]
        );

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
            'type' => 'required|in:info,warning,success,danger',
            'target_audience' => 'required|in:all,trial,active,expired,plan',
            'target_plan_id' => 'nullable|required_if:target_audience,plan|exists:plans,id',
            'is_active' => 'nullable|boolean',
            'is_dismissible' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        return [
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'target_audience' => $validated['target_audience'],
            'target_plan_id' => $validated['target_audience'] === 'plan' ? ($validated['target_plan_id'] ?? null) : null,
            'is_active' => $request->boolean('is_active'),
            'is_dismissible' => $request->boolean('is_dismissible'),
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
        ];
    }
}
