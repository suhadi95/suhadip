<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum GrantStatus: string implements HasColor, HasLabel
{
    case ProposalSubmitted = 'proposal_submitted';
    case UnderReview = 'under_review';
    case Awarded = 'awarded';
    case Rejected = 'rejected';
    case Completed = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::ProposalSubmitted => 'Proposal Diajukan',
            self::UnderReview => 'Dalam Evaluasi',
            self::Awarded => 'Didanai / Diterima',
            self::Rejected => 'Tidak Lolos',
            self::Completed => 'Selesai',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ProposalSubmitted => 'gray',
            self::UnderReview => 'warning',
            self::Awarded => 'success',
            self::Rejected => 'danger',
            self::Completed => 'info',
        };
    }

    public function isAwarded(): bool
    {
        return in_array($this, [self::Awarded, self::Completed], true);
    }
}
