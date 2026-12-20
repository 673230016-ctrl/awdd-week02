<?php
 
declare(strict_types=1);
 
namespace App\Models;
 
use App\Concerns\HasTimestamps;
use App\Contracts\Borrowable;
use DateTimeImmutable;
use InvalidArgumentException;
use LogicException;
 
class Loan
{
    use HasTimestamps;
 
    private ?DateTimeImmutable $returnedAt = null;
 
    public function __construct(
        public readonly Borrowable $item,
        public readonly string $studentId,
        public readonly DateTimeImmutable $borrowedAt,
        public readonly DateTimeImmutable $dueAt,
    ) {
        if ($dueAt <= $borrowedAt) {
            throw new InvalidArgumentException('วันกำหนดคืนต้องอยู่หลังวันยืม');
        }
 
        $item->markBorrowed();
        $this->touch();
    }
 
    public function returnItem(DateTimeImmutable $at): void
    {
        if ($this->returnedAt !== null) {
            throw new LogicException('รายการนี้คืนอุปกรณ์แล้ว');
        }
 
        $this->returnedAt = $at;
        $this->item->markReturned();
        $this->touch();
    }
 
    public function isReturned(): bool
    {
        return $this->returnedAt !== null;
    }
 
    public function isOverdue(DateTimeImmutable $today): bool
    {
        return ! $this->isReturned() && $today > $this->dueAt;
    }
 
    public function daysLate(DateTimeImmutable $today): int
    {
        if (! $this->isOverdue($today)) {
            return 0;
        }
 
        return $this->dueAt->diff($today)->days;
    }
}
