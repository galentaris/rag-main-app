<?php

namespace App\DTO\Request\Project;

class UnassignUserDTO
{
    public function __construct(
        public readonly array $userIds
    ) {}
}
