<?php

namespace App\DTO\Request\Project;

class UpdateProjectDTO
{
    public function __construct(
        public readonly ?string $name
    ) {}
}