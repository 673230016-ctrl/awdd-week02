<?php
 
declare(strict_types=1);
 
namespace App\Models;
 
use App\Concerns\HasTimestamps;
use App\Contracts\Borrowable;
use App\Enums\EquipmentStatus;
use LogicException;
 
class Equipment implements Borrowable
{
    use HasTimestamps;
 
    private EquipmentStatus $status = EquipmentStatus::Available;
 
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly string $category,
    ) {
        $this->touch();
    }
 
    public function label(): string
    {
        return "{$this->code} {$this->name}";
    }
 
    public function status(): EquipmentStatus
    {
        return $this->status;
    }
 
    public function isAvailable(): bool
    {
        return $this->status === EquipmentStatus::Available;
    }
 
    public function markBorrowed(): void
    {
        if (! $this->isAvailable()) {
            throw new LogicException("{$this->label()} ไม่พร้อมให้ยืม");
        }
 
        $this->status = EquipmentStatus::Borrowed;
        $this->touch();
    }
 
    public function markReturned(): void
    {
        $this->status = EquipmentStatus::Available;
        $this->touch();
    }
}
