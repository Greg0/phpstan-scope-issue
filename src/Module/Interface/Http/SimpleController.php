<?php

declare(strict_types=1);

namespace App\Module\Interface\Http;

use App\Shared\Interface\Controller\ControllerTrait;

final readonly class SimpleController
{
    use ControllerTrait;

    public function __construct(
        private string $contentA,
        protected string $contentB,
    )
    {
    }

    public function action(): string
    {
        return $this->respond();
    }
}
