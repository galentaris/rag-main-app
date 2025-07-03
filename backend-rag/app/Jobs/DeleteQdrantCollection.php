<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeleteQdrantCollection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public function __construct(public int $projectId) {}

    public function handle(): void
    {
        $fastapiUrl = env('RAG_SERVICE_URL');
        $endpoint = $fastapiUrl . '/api/project/v1/delete-collection';

        Log::info("Dispatching job to FastAPI to delete collection for project: {$this->projectId}");

        try {
            $response = Http::post($endpoint, ['project_id' => $this->projectId]);

            if (!$response->successful()) {
                Log::error("FastAPI failed to delete collection for project: {$this->projectId}", [
                    'status' => $response->status(), 'response' => $response->body()
                ]);
                $this->fail();
            }
        } catch (\Exception $e) {
            Log::critical("Failed to connect to FastAPI to delete collection for project: {$this->projectId}", [
                'error' => $e->getMessage()
            ]);
            $this->fail($e);
        }
    }
}
