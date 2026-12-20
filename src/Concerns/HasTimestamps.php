<?php
 
declare(strict_types=1);
 
namespace App\Concerns;
 
use DateTimeImmutable;
 
trait HasTimestamps
{
    private ?DateTimeImmutable $updatedAt = null;
 
    public function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
 
    public function updatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }
}