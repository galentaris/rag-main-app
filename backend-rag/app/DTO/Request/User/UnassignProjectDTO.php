<?php

namespace App\DTO\Request\User;

class UnassignProjectDTO
{
    public function __construct(
        public readonly array $projectIds
    ) {}
}
