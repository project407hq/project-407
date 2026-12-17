<x-product-story
    product="saydee"
    name="Saydee"
    title="Saydee — The New Way of Doing CRM"
    status="CRM in development"
    summary="They asked for Friday. You promised to check tomorrow. I’m building Saydee to help you remember what each person said and who needs to follow up."
    problem="After a call, someone writes “Friday” in the customer record. A teammate sees it and assumes the date is confirmed. Now the team has made a promise nobody meant to make."
    solution="I’m building Saydee around people and conversations. You can review what the customer asked for, what you promised, and what’s still open. A contact can stay a contact. If the conversation leads to a quote or a job, the details can follow it."
    :considerations="[
        ['title' => 'Keep the original words', 'description' => 'Check what the customer actually said before you agree to a date.'],
        ['title' => 'Know whose turn it is', 'description' => 'See whether you owe a reply or you’re waiting for the customer to get back to you.'],
        ['title' => 'Confirm a change together', 'description' => 'If someone suggests a new date, the original agreement stands until the change is confirmed.'],
    ]"
    relevance="Think about the last time a teammate had to ask, “Did we promise them that?” I can connect the messages, decisions, and reminders your team relies on so the answer is easy to find."
    availability="The current web app is available for requests, quotes, and jobs. You can try that workflow in the demo without creating an account."
    product-url="https://getsaydee.com"
>
    <x-slot:walkthrough>
        <x-saydee-walkthrough />
    </x-slot:walkthrough>
</x-product-story>
