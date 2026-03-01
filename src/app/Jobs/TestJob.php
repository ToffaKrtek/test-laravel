<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Log\Logger;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TestJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected $data;

  public function __construct($data)
  {
    $this->data = $data;
  }

  public function handle()
  {
    // Simulate some processing work
    Log::info('Processing job with data: ' . $this->data);

    // Simulate processing time
    sleep(2);

    try {
        // Broadcasting an event to notify WebSocket clients
        broadcast(new \App\Events\JobProcessedEvent($this->data))->toOthers();
        Log::info('Successfully broadcast JobProcessedEvent with data: ' . $this->data);
    } catch (\Exception $e) {
        // Log the error but don't fail the job due to broadcast failure
        Log::error('Failed to broadcast JobProcessedEvent: ' . $e->getMessage());
    }
  }
}

