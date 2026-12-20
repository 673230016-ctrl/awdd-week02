<?php
 
declare(strict_types=1);
 
require __DIR__ . '/../vendor/autoload.php';
 
use App\Contracts\Borrowable;
use App\Concerns\HasTimestamps;
use App\Enums\EquipmentStatus;
 
foreach (EquipmentStatus::cases() as $status) {
    echo $status->value . ' => ' . $status->label() . PHP_EOL;
}
 
echo interface_exists(Borrowable::class) ? 'Borrowable OK' : 'Borrowable missing';
echo PHP_EOL;
echo trait_exists(HasTimestamps::class) ? 'HasTimestamps OK' : 'HasTimestamps missing';
echo PHP_EOL;

