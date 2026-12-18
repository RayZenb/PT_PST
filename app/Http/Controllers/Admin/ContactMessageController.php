<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\IdCipher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        if (! in_array($status, ['all', 'unread', 'read'], true)) {
            $status = 'all';
        }

        $messages = ContactMessage::query()
            ->when($status === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($status === 'read', fn ($query) => $query->where('is_read', true))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('company', 'like', '%'.$search.'%')
                        ->orWhere('subject', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'status', 'search'));
    }

    public function show(string $token): View
    {
        $message = IdCipher::findOrFail(ContactMessage::class, $token);

        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function toggleRead(string $token): RedirectResponse
    {
        $message = IdCipher::findOrFail(ContactMessage::class, $token);
        $message->update(['is_read' => ! $message->is_read]);

        $statusLabel = $message->is_read ? 'sudah dibaca' : 'belum dibaca';

        return back()->with('success', "Pesan ditandai sebagai {$statusLabel}.");
    }

    public function destroy(string $token): RedirectResponse
    {
        $message = IdCipher::findOrFail(ContactMessage::class, $token);
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Pesan pengunjung berhasil dihapus.');
    }
}
