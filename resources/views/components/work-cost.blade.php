<section id="work-cost" class="work-cost" aria-labelledby="cost-heading">
    <div>
        <p class="studio-kicker">THE COST OF REPETITION</p>
        <h2 id="cost-heading">What is busywork costing your business?</h2>
        <p>Try one task, like copying job details from emails into a calendar.</p>
        <div data-cost-controls hidden>
            @foreach ([
                ['people', 'Team members', 5, 100],
                ['minutes', 'Min/day per person', 30, 480],
                ['days', 'Workdays per year', 250, 366],
                ['rate', 'Hourly cost ($)', 35, 500],
            ] as [$key, $label, $value, $max])
                <div class="cost-row">
                    <label for="cost-{{ $key }}">{{ $label }}</label>
                    <input type="number" id="cost-{{ $key }}" data-cost="{{ $key }}" value="{{ $value }}" min="1" max="{{ $max }}" inputmode="numeric" required>
                    <input type="range" aria-label="{{ $label }} slider" min="1" max="{{ $max }}" value="{{ $value }}" data-range="{{ $key }}">
                </div>
            @endforeach
            <button type="button" data-cost-reset>Reset example</button>
        </div>
        <noscript>For example, 5 people spending 30 minutes each over 250 workdays at $35 per hour.</noscript>
    </div>
    <div class="cost-result">
        <div class="cost-dial">
            <svg viewBox="0 0 420 420" aria-hidden="true">
                <circle cx="210" cy="210" r="190" fill="none" stroke="#555451"/>
                <circle cx="210" cy="210" r="170" fill="none" stroke="#403f3c"/>
                @for ($mark = 0; $mark < 96; $mark++)
                    <path transform="rotate({{ $mark * 3.75 }} 210 210)" d="M210 48V{{ 44 - round(40 * ($mark / 96) ** 2) }}" stroke="{{ $mark < 48 ? '#918e86' : '#ff5158' }}" stroke-width="3" />
                @endfor
            </svg>
            <div role="status" aria-atomic="true" data-cost-summary>
                <span>Annual time cost</span>
                <strong data-cost-total>$21,875</strong>
                <span data-cost-hours>625 hours a year</span>
            </div>
        </div>
        <p>Estimated labor cost for this task. Actual savings depend on how much you can automate.</p>
        <a href="{{ route('contact', ['service' => 'support']) }}#inquiry">Talk through this task <span aria-hidden="true">↗</span></a>
    </div>
</section>
