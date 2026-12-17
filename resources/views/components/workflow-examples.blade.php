<section class="job-example" aria-labelledby="example-heading">
    <div>
        <p class="studio-kicker">EXAMPLE · A HOME SERVICE BUSINESS</p>
        <h2 id="example-heading">Enter the job<br>details once.</h2>
        <p>A homeowner asks for an estimate. Follow the address from the first email to the crew’s calendar.</p>
        <a href="{{ route('services.automation-integrations') }}">See how I connect your tools <span aria-hidden="true">↗</span></a>
    </div>
    <fieldset>
        <legend class="sr-only">Compare ways to book the job</legend>
        <div class="job-switch">
            <label><input type="radio" name="workflow" value="manual" class="sr-only">By hand</label>
            <label><input type="radio" name="workflow" value="connected" class="sr-only" checked>With automation</label>
        </div>
        <ol>
            @foreach ([
                ['Request', 'Read the email and copy the address into a spreadsheet.', 'The website saves the customer and job details together.'],
                ['Estimate', 'Retype the details in the quoting tool and set a reminder.', 'Your quoting tool prepares a draft. You check the price and send it.'],
                ['Booking', 'Find the approval email, then enter the address in the calendar.', 'Once approved, the job goes to scheduling with the address already filled in.'],
            ] as [$stage, $manual, $connected])
                <li>
                    <svg viewBox="0 0 48 48" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round">
                        @if ($loop->first)
                            <rect x="5" y="10" width="38" height="28" rx="4"/><path d="M6 12 24 26 42 12"/>
                        @elseif ($loop->last)
                            <rect x="6" y="9" width="36" height="33" rx="4"/><path d="M6 18H42M15 5V13M33 5V13M16 29l6 6 11-12"/>
                        @else
                            <path d="M11 4H29L38 13V44H11ZM28 5V15H37M17 22H32M17 29H32M17 36H25"/>
                        @endif
                    </svg>
                    <div><strong>{{ $stage }}</strong><p class="manual">{{ $manual }}</p><p class="connected">{{ $connected }}</p></div>
                </li>
            @endforeach
        </ol>
    </fieldset>
</section>
