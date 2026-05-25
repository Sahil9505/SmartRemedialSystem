<?php

namespace App\Services;

use App\Models\Report;

class ReportHistoryService
{
    public function remember(string $title, string $type, string $fileName, string $format = 'pdf', array $filters = []): void
    {
        Report::query()->create([
            'generated_by' => auth()->id(),
            'title' => $title,
            'type' => $type,
            'format' => $format,
            'file_name' => $fileName,
            'filters' => $filters,
            'generated_at' => now(),
        ]);
    }
}
