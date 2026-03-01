<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Jobs\TestJob;
use Illuminate\Routing\Controller;

class FileController extends Controller
{
  public function upload(Request $request)
  {
    $request->validate([
      'file' => 'required|file|max:10240' // Max 10MB
    ]);

    if ($request->hasFile('file')) {
      $path = $request->file('file')->store('uploads', 'public');
      return response()->json(['message' => 'File uploaded successfully', 'path' => $path]);
    }

    return response()->json(['error' => 'No file uploaded'], 400);
  }
}

