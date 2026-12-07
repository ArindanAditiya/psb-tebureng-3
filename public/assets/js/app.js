/**
 * Pesantren Tebuireng 3 — Minimal FilePond Image-Only Helper
 * Frontend-only initializer for image upload inputs (TALL Stack Ready).
 */
window.initTebuirengFilePond = function (inputEl, labelText) {
  if (!inputEl || typeof FilePond === 'undefined') return null;

  if (!window.__filepondPluginsRegistered) {
    if (typeof FilePondPluginFileValidateType !== 'undefined') {
      FilePond.registerPlugin(FilePondPluginFileValidateType);
    }
    if (typeof FilePondPluginImagePreview !== 'undefined') {
      FilePond.registerPlugin(FilePondPluginImagePreview);
    }
    window.__filepondPluginsRegistered = true;
  }

  var label = labelText || 'Pilih berkas';
  var iconMarkup =
    '<div class="flex flex-col items-center justify-center gap-2 pointer-events-none">' +
      '<svg class="w-8 h-8 text-[#143D23]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">' +
        '<rect x="3" y="4" width="18" height="16" rx="2.5"></rect>' +
        '<circle cx="8.5" cy="9.5" r="1.5"></circle>' +
        '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16"></path>' +
      '</svg>' +
      '<span class="text-[11px] font-medium text-[#263029] leading-tight">' + label + '</span>' +
    '</div>';

  return FilePond.create(inputEl, {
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
    credits: false
  });
};
