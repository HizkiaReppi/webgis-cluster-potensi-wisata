<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ContactMessageController extends Controller
{
    /**
     * Display list of contact messages.
     */
    public function index(): View
    {
        return view('pages.admin.contact-message.index', [
            'unreadCount' => ContactMessage::unread()->count(),
            'totalCount' => ContactMessage::count(),
            'subjekOptions' => ContactMessage::subjekOptions(),
        ]);
    }

    /**
     * Provide server-side data for DataTables.
     */
    public function data(): JsonResponse
    {
        $query = ContactMessage::query()->latest();

        return DataTables::of($query)
            ->addColumn('subjek_label', fn (ContactMessage $pesan) => $pesan->subjek_label)
            ->addColumn('status', fn (ContactMessage $pesan) => $pesan->isUnread() ? 'baru' : 'dibaca')
            ->addColumn('diterima', fn (ContactMessage $pesan) => $pesan->created_at?->translatedFormat('d M Y H:i'))
            ->filterColumn('subjek_label', fn ($query, string $keyword) => $query->where('subjek', 'like', "%{$keyword}%"))
            ->make();
    }

    /**
     * Show a single message and mark it as read.
     */
    public function show(ContactMessage $contactMessage): View
    {
        if ($contactMessage->isUnread()) {
            $contactMessage->update(['read_at' => now()]);
        }

        return view('pages.admin.contact-message.show', [
            'pesan' => $contactMessage,
        ]);
    }

    /**
     * Delete a message.
     */
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-message.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
