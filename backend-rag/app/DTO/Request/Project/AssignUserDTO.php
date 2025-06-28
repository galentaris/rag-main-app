<?php

namespace App\DTO\Request\Project;

class AssignUserDTO
{
    public function __construct(
        public readonly array $userIds
    ) {}
}
