<?php

namespace App\Models\Enums;

enum StatusEnum: string
{
    case APPLY = 'tA';
    case APPLIED = 'Ad';
    case INTERVIEW = 'I';
    case INTERVIEWED = 'Id';

    public function label(): string {
        return match($this) {
            StatusEnum::APPLY => 'To apply',
            StatusEnum::APPLIED => 'Applied',
            StatusEnum::INTERVIEW => 'Interview Pending',
            StatusEnum::INTERVIEWED => 'Interview done'
        };
    }
}
