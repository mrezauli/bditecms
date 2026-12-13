<div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl">{{ __('Admit Cards') }}</flux:heading>
            <flux:text class="text-sm text-zinc-500">{{ __('Download the admit card for each examination you applied for.') }}</flux:text>
        </div>
    </div>

    @if ($this->enrollments->isEmpty())
        <div class="flex flex-col items-center justify-center gap-4 py-12">
            <flux:icon name="identification" class="size-16 text-zinc-300 dark:text-zinc-600" />
            <flux:heading size="lg">{{ __('No admit cards yet') }}</flux:heading>
            <flux:text class="text-center">{{ __('Apply for an exam to receive your admit card and roll number.') }}</flux:text>
            <flux:button :href="route('applied.exams')" wire:navigate variant="primary" icon="arrow-top-right-on-square">{{ __('Go to Applied exams') }}</flux:button>
        </div>
    @else
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->enrollments as $enrollment)
                <flux:card class="flex flex-col gap-4" wire:key="enrollment-{{ $enrollment->id }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <flux:heading size="lg">{{ $enrollment->exam?->name ?? __('Exam') }}</flux:heading>
                            <flux:text class="text-sm">{{ $enrollment->exam?->acronym }}</flux:text>
                        </div>
                        @if ($enrollment->payment?->isComplete())
                            <flux:badge color="green" size="sm">{{ __('Paid') }}</flux:badge>
                        @elseif ($enrollment->payment?->isPending())
                            <flux:badge color="yellow" size="sm">{{ __('Pending') }}</flux:badge>
                        @else
                            <flux:badge size="sm">{{ __('Unpaid') }}</flux:badge>
                        @endif
                    </div>

                    <div class="rounded-lg border border-sky-200 bg-sky-50/60 p-3 dark:border-sky-800/40 dark:bg-sky-950/20">
                        <flux:text class="text-xs font-medium uppercase tracking-wide text-sky-700 dark:text-sky-300">{{ __('Roll Number') }}</flux:text>
                        <flux:text class="font-mono text-lg font-bold text-sky-800 dark:text-sky-200">
                            {{ $enrollment->roll_number ?? __('Pending') }}
                        </flux:text>
                    </div>

                    <div class="grid grid-cols-1 gap-3 text-sm md:grid-cols-2">
                        <div>
                            <flux:text class="text-xs font-medium">{{ __('Intake') }}</flux:text>
                            <flux:text>{{ $enrollment->intake?->name ?? '—' }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-xs font-medium">{{ __('Exam Date') }}</flux:text>
                            <flux:text>{{ $enrollment->intake?->exam_date?->format('d M Y') ?? '—' }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-xs font-medium">{{ __('Venue') }}</flux:text>
                            <flux:text>{{ $enrollment->site?->name ?? '—' }}</flux:text>
                        </div>
                        <div>
                            <flux:text class="text-xs font-medium">{{ __('Type') }}</flux:text>
                            <flux:text>{{ $enrollment->type?->name ?? '—' }}</flux:text>
                        </div>
                    </div>

                    <flux:separator />

                    <div class="flex items-center justify-between gap-2">
                        <flux:text class="text-xs text-zinc-500">{{ __('Attendance is recorded by scanning the QR code on your admit card.') }}</flux:text>
                        <flux:button
                            :href="route('admit.card.download', $enrollment)"
                            size="sm"
                            variant="primary"
                            icon="document-arrow-down"
                        >
                            {{ __('Download PDF') }}
                        </flux:button>
                    </div>
                </flux:card>
            @endforeach
        </div>
    @endif
</div>
