<x-filament-panels::page>
    <div class="grid lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8">
            <form wire:submit="save" class="space-y-6">
                {{ $this->form }}
                <div>
                    <x-filament::button type="submit" icon="heroicon-o-check">
                        Save Website CMS, Theme &amp; QR Settings
                    </x-filament::button>
                </div>
            </form>
        </div>

        {{-- Pharmacy Website QR Code Card --}}
        <div class="lg:col-span-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base">Pharmacy Website QR</h3>
                    <p class="text-xs text-gray-500">Customer Counter &amp; Standee Code</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-bold">
                    {{ $qrScanCount }} Scans
                </span>
            </div>

            <div id="website-qr-box" class="bg-white p-4 rounded-2xl border border-gray-200 flex items-center justify-center">
                {!! $websiteQrSvg !!}
            </div>

            <div class="text-[11px] font-mono text-gray-500 break-all bg-gray-50 dark:bg-gray-800 p-2.5 rounded-lg">
                {{ $websiteQrUrl }}
            </div>

            <div class="grid grid-cols-2 gap-2">
                <x-filament::button type="button" wire:click="regenerateQr" color="gray" size="sm">
                    Regenerate QR
                </x-filament::button>
                <a href="{{ route('pharmacy.website-qr-flyer') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                    Print A4 Flyer
                </a>
                <button type="button" onclick="downloadSiteQrSvg()"
                        class="px-3 py-2 rounded-lg border border-gray-300 text-xs font-bold hover:bg-gray-50">
                    Download SVG
                </button>
                <button type="button" onclick="downloadSiteQrPng()"
                        class="px-3 py-2 rounded-lg border border-gray-300 text-xs font-bold hover:bg-gray-50">
                    Download PNG
                </button>
            </div>
        </div>
    </div>

    <script>
        function downloadSiteQrSvg() {
            const svg = document.querySelector('#website-qr-box svg');
            if (!svg) return;
            const blob = new Blob([svg.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'pharmacy-website-qr.svg';
            a.click();
            URL.revokeObjectURL(url);
        }
        function downloadSiteQrPng() {
            const svg = document.querySelector('#website-qr-box svg');
            if (!svg) return;
            const canvas = document.createElement('canvas');
            canvas.width = 800;
            canvas.height = 800;
            const ctx = canvas.getContext('2d');
            const img = new Image();
            const blob = new Blob([svg.outerHTML], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            img.onload = () => {
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, 800, 800);
                ctx.drawImage(img, 0, 0, 800, 800);
                URL.revokeObjectURL(url);
                const a = document.createElement('a');
                a.href = canvas.toDataURL('image/png');
                a.download = 'pharmacy-website-qr.png';
                a.click();
            };
            img.src = url;
        }
    </script>
</x-filament-panels::page>
