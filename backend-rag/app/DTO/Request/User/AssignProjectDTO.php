<?php

namespace App\DTO\Request\User;

class AssignProjectDTO
{
    public function __construct(
        public readonly array $projectIds
    ) {}
}