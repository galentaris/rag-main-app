<?php

namespace App\Jobs;

use App\Models\Knowledge;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessKnowledge implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * agar tidak membanjiri log atau API.
     */
    public $tries = 3;

    public function __construct(
        public Knowledge $knowledge
    ) {
        // Solusi Terbaik: Eager load relasi SEBELUM job diserialisasi.
        $this->knowledge->loadMissing('project');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $fastapiUrl = env('RAG_SERVICE_URL', 'http://fastapi_app:8080');
        $endpoint = $fastapiUrl . '/api/knowledge/v1/process-knowledge';

        // Pengecekan keamanan tambahan jika relasi belum ter-load
        if (!$this->knowledge->project) {
            $this->fail('Job failed because the associated project could not be loaded.');
            Log::error("Knowledge ID {$this->knowledge->id} is missing a valid project relationship.");
            return;
        }

        Log::info("Dispatching job to FastAPI for knowledge ID: {$this->knowledge->id}");

        try {
            $response = Http::post($endpoint, [
                'knowledge_id' => $this->knowledge->id,
                'title' => $this->knowledge->title,
                'file_path' => $this->knowledge->file_path,
                'content' => $this->knowledge->content,
                'project_id' => $this->knowledge->project_id,
                'project_name' => $this->knowledge->project->name,
                'type' => $this->knowledge->type
            ]);

            if ($response->successful()) {
                Log::info("FastAPI successfully processed knowledge ID: {$this->knowledge->id}");
            } else {
                Log::error("FastAPI failed to process knowledge ID: {$this->knowledge->id}", [
                    'status' => $response->status(), 'response' => $response->body()
                ]);
                $this->fail();
            }

        } catch (\Exception $e) {
            Log::critical("Failed to connect to FastAPI for knowledge ID: {$this->knowledge->id}", [
                'error' => $e->getMessage()
            ]);
            $this->fail($e);
        }
    }
}