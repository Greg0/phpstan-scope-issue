<?php

declare(strict_types=1);

namespace App\Shared\Interface\Controller;

trait ControllerTrait
{
    public function respond(): string
    {
        return $this->contentA . $this->contentB;
    }
}