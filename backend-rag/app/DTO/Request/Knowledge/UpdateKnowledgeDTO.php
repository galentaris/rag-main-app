<?php
namespace App\DTO\Request\Knowledge;
use Illuminate\Http\UploadedFile;

class UpdateKnowledgeDTO
{
    public function __construct(
        public readonly ?string $title,
        public readonly ?string $type,
        public readonly ?string $content,
        public readonly ?UploadedFile $file,
        public readonly ?int $projectId
    ) {}
}