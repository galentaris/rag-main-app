<?php

namespace App\DTO\Request\Project;

class CreateProjectDTO
{
    public function __construct(
        public readonly string $name
    ) {}
}