<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use App\Models\Download;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class DownloadController extends Controller
{
  public function download($uploadId)
    {
        $upload = Upload::findOrFail($uploadId);

        // Record download
        $upload->downloads()->create([
            'user_id' => Auth::id(),
            'downloaded_at' => now(),
        ]);

        $fileKey = basename($upload->file_path);

        // Generate temporary URL for secure download (5 min)
        $temporaryUrl = Storage::disk('s3')->temporaryUrl($fileKey, now()->addMinutes(5));

        return redirect($temporaryUrl);
    }

}
