<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * List only the authenticated user's documents (no cross-user access possible).
     */
    public function index()
    {
        $documents = auth()->user()
            ->documents()
            ->latest()
            ->get();

        return view('documents.index', compact('documents'));
    }

    /**
     * Handle profile document upload from the profile page.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'document'      => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp'],
            'document_type' => ['required', 'string', 'max:50'],
        ]);

        $user = auth()->user();
        $file = $request->file('document');

        $path = $file->store('documents/' . $user->id, 'public');

        $user->documents()->create([
            'title'     => $request->document_type . ' — ' . $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Document uploaded successfully.');
    }

    /**
     * Securely serve a document download.
     * Enforces ownership — users cannot download other users' files.
     */
    public function download(Document $document)
    {
        $user = auth()->user();

        // ── Ownership check ────────────────────────────────────────────────
        if ($document->user_id !== $user->id) {
            Log::warning('Unauthorized document download attempt', [
                'user_id'     => $user->id,
                'document_id' => $document->id,
                'ip'          => request()->ip(),
            ]);
            abort(403, 'You are not authorized to download this document.');
        }

        // ── File existence check ───────────────────────────────────────────
        if (!Storage::disk('public')->exists($document->file_path)) {
            Log::error('Document file missing from storage', [
                'document_id' => $document->id,
                'file_path'   => $document->file_path,
            ]);
            abort(404, 'The requested file could not be found. Please contact support.');
        }

        Log::info('Document downloaded', [
            'user_id'     => $user->id,
            'document_id' => $document->id,
        ]);

        $filename = $document->title . ($document->file_type ? '.' . $document->file_type : '');

        return Storage::disk('public')->download($document->file_path, $filename);
    }
}
