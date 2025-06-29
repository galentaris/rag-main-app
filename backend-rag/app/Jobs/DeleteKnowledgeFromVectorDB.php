<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeleteKnowledgeFromVectorDB implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $knowledgeId,
        public string $projectName
    ) {}

    public function handle(): void
    {
        $fastapiUrl = env('RAG_SERVICE_URL');
        $endpoint = $fastapiUrl . '/api/knowledge/v1/delete-knowledge';

        Log::info("Dispatching delete job to FastAPI for knowledge ID: {$this->knowledgeId}");

        try {
            $response = Http::post($endpoint, [
                'knowledge_id' => $this->knowledgeId,
                'project_name' => $this->projectName,
            ]);

            if (!$response->successful()) {
                Log::error("FastAPI failed to delete knowledge ID: {$this->knowledgeId}", [
                    'response' => $response->body()
                ]);
                $this->fail();
            }

            Log::info("FastAPI successfully processed delete for knowledge ID: {$this->knowledgeId}");
        } catch (\Exception $e) {
            Log::critical("Failed to connect to FastAPI for delete job", ['error' => $e->getMessage()]);
            $this->fail($e);
        }
    }
}