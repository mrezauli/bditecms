<x-filament-panels::page>
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-filament::section>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Attended Today</p>
                    <p class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $this->todayAttendanceCount }}</p>
                </div>
            </x-filament::section>

            <x-filament::section>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Attended</p>
                    <p class="text-3xl font-bold text-success-600 dark:text-success-400">{{ $this->totalAttendanceCount }}</p>
                </div>
            </x-filament::section>
        </div>

        <x-filament::section>
            <x-slot name="heading">
                Scan Admit Card
            </x-slot>
            <x-slot name="description">
                Point the camera at the QR code printed on a candidate's admit card. Attendance is recorded automatically.
            </x-slot>

            <div id="qr-reader" class="min-h-[260px] overflow-hidden rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900"></div>

            <div class="mt-4 flex flex-wrap gap-2">
                <x-filament::button type="button" color="primary" icon="heroicon-o-camera" onclick="window.startAdmitCardScanner()">
                    Start Camera
                </x-filament::button>
                <x-filament::button type="button" color="gray" icon="heroicon-o-stop" onclick="window.stopAdmitCardScanner()">
                    Stop Camera
                </x-filament::button>
            </div>

            <p id="qr-scanner-status" class="mt-2 text-sm text-gray-500 dark:text-gray-400"></p>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">
                Manual Entry
            </x-slot>
            <x-slot name="description">
                Use this when the camera or QR code is unavailable.
            </x-slot>

            <form wire:submit="markManualAttendance" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[220px] flex-1">
                    <label for="manualRollNumber" class="text-sm font-medium">Roll Number</label>
                    <input wire:model="manualRollNumber" id="manualRollNumber" type="text" placeholder="FE-000001"
                        class="filament-forms-text-input-component mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800" />
                    @error('manualRollNumber')
                        <p class="mt-1 text-sm text-danger-600">{{ $message }}</p>
                    @enderror
                </div>

                <x-filament::button type="submit" icon="heroicon-o-check-badge">
                    Mark Attendance
                </x-filament::button>
            </form>
        </x-filament::section>

        @if ($lastScan)
            <x-filament::section>
                <x-slot name="heading">
                    Last Scan
                </x-slot>

                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-filament::badge :color="match ($lastScan['status'] ?? 'danger') {
                            'success' => 'success',
                            'warning' => 'warning',
                            default => 'danger',
                        }">
                            {{ $lastScan['title'] ?? 'Scan result' }}
                        </x-filament::badge>

                        @if (! empty($lastScan['roll_number']))
                            <span class="font-mono text-sm font-semibold">{{ $lastScan['roll_number'] }}</span>
                        @endif
                    </div>

                    @if (! empty($lastScan['name']))
                        <p class="text-sm font-medium">{{ $lastScan['name'] }}</p>
                    @endif

                    @if (! empty($lastScan['exam']))
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $lastScan['exam'] }}</p>
                    @endif

                    <p class="text-sm">{{ $lastScan['message'] ?? '' }}</p>
                </div>
            </x-filament::section>
        @endif
    </div>

    @assets
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    @endassets

    @script
        <script>
            (() => {
                const reader = document.getElementById('qr-reader');
                const status = document.getElementById('qr-scanner-status');

                if (!reader || typeof Html5Qrcode === 'undefined') {
                    return;
                }

                const scanner = new Html5Qrcode('qr-reader');

                window.__bditecAdmitScanner = { scanner, scanning: false };

                window.startAdmitCardScanner = async () => {
                    const state = window.__bditecAdmitScanner;

                    if (state.scanning) {
                        return;
                    }

                    state.scanning = true;

                    if (status) {
                        status.textContent = 'Starting camera…';
                    }

                    try {
                        await state.scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 260, height: 260 } },
                            async (decodedText) => {
                                if (!state.scanning) {
                                    return;
                                }

                                state.scanning = false;

                                if (status) {
                                    status.textContent = 'QR code detected. Recording attendance…';
                                }

                                await $wire.markAttendance(decodedText);

                                await state.scanner.stop().catch(() => {});

                                const freshStatus = document.getElementById('qr-scanner-status');

                                if (freshStatus) {
                                    freshStatus.textContent = 'Scan complete. Start the camera to scan the next candidate.';
                                }
                            },
                            () => {},
                        );
                    } catch (error) {
                        state.scanning = false;

                        if (status) {
                            status.textContent = 'Unable to start the camera. Check camera permissions and try again.';
                        }
                    }
                };

                window.stopAdmitCardScanner = async () => {
                    const state = window.__bditecAdmitScanner;

                    if (!state || !state.scanning) {
                        return;
                    }

                    state.scanning = false;

                    await state.scanner.stop().catch(() => {});

                    if (status) {
                        status.textContent = 'Camera stopped.';
                    }
                };

                if (! window.__bditecAdmitScannerNavBound) {
                    window.__bditecAdmitScannerNavBound = true;

                    document.addEventListener('livewire:navigating', () => {
                        window.stopAdmitCardScanner();
                    });
                }
            })();
        </script>
    @endscript
</x-filament-panels::page>
