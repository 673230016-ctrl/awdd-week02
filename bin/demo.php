<?php

// 673230016 จ.อ.ศุภกร ปรางค์ธวัช หมู่เรียน 28.5

declare(strict_types=1);
 
require __DIR__ . '/../vendor/autoload.php';
 
use App\Models\Equipment;
use App\Models\Loan;

// สร้างอุปกรณ์ 2 ชิ้น
$camera = new Equipment('EQ-001', 'กล้อง DSLR', 'กล้อง');
$projector = new Equipment(code: 'EQ-002', name: 'โปรเจกเตอร์', category: 'โสตทัศนูปกรณ์');

// แสดงสถานะของอุปกรณ์ (กล้อง DSLR)
echo "[1] {$camera->label()} : {$camera->status()->label()}" . PHP_EOL;
 
// กำหนดข้อมูลการยืมอุปกรณ์ชิ้นแรก (กล้อง DSLR)
$loan = new Loan(
    item: $camera,
    studentId: '673230016',
    borrowedAt: new DateTimeImmutable('2026-12-20'),
    dueAt: new DateTimeImmutable('2027-01-20'),
);
echo "[2] ยืมแล้ว : {$camera->status()->label()}" . PHP_EOL;
 
try {
    new Loan($camera, '673230016', new DateTimeImmutable('2026-11-24'), new DateTimeImmutable('2026-11-27'));
} catch (LogicException $e) {
    echo "[3] ยืมซ้ำไม่ได้ : {$e->getMessage()}" . PHP_EOL;
}
 
$today = new DateTimeImmutable('2027-01-27');
echo '[4] เกินกำหนด ' . $loan->daysLate($today) . ' วัน' . PHP_EOL;
 
$loan->returnItem($today);
echo "[5] คืนแล้ว : {$camera->status()->label()}" . PHP_EOL;
echo "[6] {$projector->label()} : {$projector->status()->label()}" . PHP_EOL;
