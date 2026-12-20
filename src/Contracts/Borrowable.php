<?php
 
declare(strict_types=1);
 
namespace App\Contracts;
 
interface Borrowable
{
    public function label(): string;
 
    public function isAvailable(): bool;
 
    public function markBorrowed(): void;
 
    public function markReturned(): void;
}
