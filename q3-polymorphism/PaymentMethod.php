<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 3 - Polymorphism
*/

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
