<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 4 - Abstraction
*/

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
