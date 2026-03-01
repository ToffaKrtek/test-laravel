<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\TestJob;
use Illuminate\Routing\Controller;

class QueueController extends Controller
{
  public function processJob(Request $request)
  {
    // Dispatch a test job to the queue
    TestJob::dispatch($request->input('data', 'Default data'));

    return response()->json(['message' => 'Job dispatched to queue']);
  }
}
