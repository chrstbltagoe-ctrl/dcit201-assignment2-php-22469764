<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 4 - Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
