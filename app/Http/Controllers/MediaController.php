<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ComplaintImage;
use App\Models\User;
use App\Models\WorkDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function complaintImage(Request $request, ComplaintImage $image): StreamedResponse
    {
        $complaint = $image->complaint()->with('assignments')->firstOrFail();
        $user = $request->user();
        abort_unless(
            $user instanceof User && (
                $user->role === 'admin'
                || $complaint->user_id === $user->id
                || $complaint->assignments->contains('officer_id', $user->id)
            ),
            404,
        );

        return Storage::disk('local')->response($image->image_path);
    }

    public function workDocument(Request $request, WorkDocument $document): StreamedResponse
    {
        $document->load('assignment.complaint');
        $user = $request->user();
        $complaint = $document->assignment->complaint;
        abort_unless(
            $user instanceof User && (
                $user->role === 'admin'
                || $document->assignment->officer_id === $user->id
                || $complaint->user_id === $user->id
            ),
            404,
        );

        return Storage::disk('local')->response($document->file_path);
    }

    public function announcementImage(Announcement $announcement): StreamedResponse
    {
        abort_unless($announcement->status === 'published' && $announcement->image, 404);

        return Storage::disk('local')->response($announcement->image);
    }
}
