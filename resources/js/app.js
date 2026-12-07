/**
 * Pesantren Tebuireng 3 — Main Vite 8 Entry JS (Laravel 13 + Livewire v4 + Tailwind v4)
 * Alpine.js is provided automatically by Livewire v4.
 */
import * as FilePond from 'filepond';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

if (!window.__filepondPluginsRegistered) {
    FilePond.registerPlugin(
        FilePondPluginFileValidateType,
        FilePondPluginImagePreview,
    );
    window.__filepondPluginsRegistered = true;
}

window.FilePond = FilePond;

window.initTebuirengFilePond = function (inputEl, labelText, options = {}) {
    if (!inputEl) return null;

    if (FilePond.find(inputEl)) {
        return FilePond.find(inputEl);
    }

    const label = labelText || 'Pilih berkas';
    const iconMarkup =
        '<div class="flex flex-col items-center justify-center gap-2 pointer-events-none">' +
            '<svg class="w-8 h-8 text-[#143D23]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">' +
                '<rect x="3" y="4" width="18" height="16" rx="2.5"></rect>' +
                '<circle cx="8.5" cy="9.5" r="1.5"></circle>' +
                '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16"></path>' +
            '</svg>' +
            '<span class="text-[11px] font-medium text-[#263029] leading-tight">' + label + '</span>' +
        '</div>';

    const config = {
        acceptedFileTypes: ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'],
        fileValidateTypeLabelExpectedTypes: 'Hanya gambar (JPG, PNG, WEBP)',
        labelFileTypeNotAllowed: 'Format berkas harus berupa gambar',
        labelIdle: iconMarkup,
        allowMultiple: false,
        allowImagePreview: true,
        imagePreviewHeight: 168,
        stylePanelLayout: 'compact circle',
        styleLoadIndicatorPosition: 'center bottom',
        styleButtonRemoveItemPosition: 'center bottom',
        credits: false,
    };

    if (typeof options.upload === 'function') {
        config.server = {
            process: (_fieldName, file, _metadata, load, error, progress) => {
                options.upload(file, load, error, progress);
            },
            revert: (uniqueFileId, load) => {
                if (typeof options.remove === 'function') {
                    options.remove(uniqueFileId);
                }
                load();
            },
        };
    }

    const pond = FilePond.create(inputEl, config);

    if (typeof options.onAddFile === 'function') {
        pond.on('addfile', (err, item) => {
            if (!err && item?.file) options.onAddFile(item.file);
        });
    }

    if (typeof options.onRemoveFile === 'function') {
        pond.on('removefile', () => options.onRemoveFile());
    }

    return pond;
};

window.countdownTimer = function (hoursAhead = 20) {
    return {
        days: '00',
        hours: String(hoursAhead).padStart(2, '0'),
        minutes: '00',
        seconds: '00',
        init() {
            const target = Date.now() + hoursAhead * 3600 * 1000;
            const tick = () => {
                const diff = Math.max(0, target - Date.now());
                this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
            };
            tick();
            setInterval(tick, 1000);
        },
    };
};

