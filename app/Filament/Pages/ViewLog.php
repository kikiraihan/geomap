<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ViewLog extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';
    protected static ?int $navigationSort = 10;
    protected static ?string $navigationLabel = 'System Log';
    protected static ?string $title = 'System Log';

    protected string $view = 'filament.pages.view-log';

    public array $logLines = [];

    public function mount(): void
    {
        $logFile = storage_path('logs/laravel.log');

        if (file_exists($logFile)) {
            $this->logLines = $this->tailCustom($logFile, 1000);
        }
    }

    private function tailCustom(string $filepath, int $lines = 1000): array
    {
        $f = fopen($filepath, 'r');
        $buffer = '';
        $pos = -2;
        $lineCount = 0;
        $results = [];

        fseek($f, $pos, SEEK_END);

        while ($lineCount < $lines && fseek($f, $pos, SEEK_END) === 0) {
            $char = fgetc($f);
            if ($char === "\n") {
                if ($buffer !== '') {
                    $results[] = strrev($buffer);
                }
                $buffer = '';
                $lineCount++;
            } else {
                $buffer .= $char;
            }

            $pos--;
        }

        if ($buffer !== '') {
            $results[] = strrev($buffer);
        }

        fclose($f);

        return array_reverse($results);
    }
}
