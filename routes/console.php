<?php

use App\Models\ProjectInquiry;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('inquiries:mark {id} {outcome}', function (string $id, string $outcome): int {
    if (! ctype_digit($id) || ! in_array($outcome, ['new', 'qualified', 'won', 'declined'], true)) {
        $this->error('Provide the inquiry number and one of new, qualified, won or declined.');

        return 1;
    }

    $inquiry = ProjectInquiry::find($id);
    if (! $inquiry) {
        $this->error('Inquiry not found.');

        return 1;
    }

    $inquiry->outcome = $outcome === 'new' ? null : $outcome;
    $inquiry->saveOrFail();
    $this->info("Inquiry #{$id} marked {$outcome}.");

    return 0;
})->purpose('Record a reviewed inquiry outcome by its notification number');

Artisan::command('inquiries:report {--days=28}', function (): int {
    $days = filter_var($this->option('days'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3650]]);
    if (! $days) {
        $this->error('Choose a reporting window between 1 and 3650 days.');

        return 1;
    }

    $rows = ProjectInquiry::query()
        ->where('created_at', '>=', now()->subDays($days))
        ->selectRaw('referral_source, outcome, count(*) as total')
        ->groupBy('referral_source', 'outcome')
        ->get()
        ->groupBy(fn (ProjectInquiry $group): string => $group->referral_source === 'bni' ? 'BNI link' : 'Other / unknown')
        ->map(fn ($groups, $source): array => [
            $source, $groups->sum('total'), $groups->whereNull('outcome')->sum('total'),
            $groups->where('outcome', 'qualified')->sum('total'),
            $groups->where('outcome', 'won')->sum('total'),
            $groups->where('outcome', 'declined')->sum('total'),
        ]);

    $this->info("Current status of inquiries received in the last {$days} days");
    $this->table(['Source', 'Total', 'Unreviewed', 'Qualified (open)', 'Won', 'Declined'], $rows->values()->all());

    return 0;
})->purpose('Compare BNI referrals and other inquiries without exposing contact details');
