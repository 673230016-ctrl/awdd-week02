<?php
  
 declare(strict_types=1);
  
 namespace App\Enums;
  
 enum EquipmentStatus: string
 {
     case Available = 'available';
     case Borrowed = 'borrowed';
     case Maintenance = 'maintenance';
  
     public function label(): string
     {
         return match ($this) {
             self::Available => 'พร้อมให้ยืม',
             self::Borrowed => 'ถูกยืม',
             self::Maintenance => 'ส่งซ่อม',
         };
     }
}
