<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TableauExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    public function __construct(
        private string $titre,
        private array $entetes,
        private array $lignes
    ) {
    }

    public function array(): array
    {
        return $this->lignes;
    }

    public function headings(): array
    {
        return $this->entetes;
    }

    public function title(): string
    {
        return mb_substr($this->titre, 0, 31); // un onglet Excel est limité à 31 caractères
    }
}