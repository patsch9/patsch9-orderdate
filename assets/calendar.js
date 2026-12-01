(function ($) {
  'use strict';
  function updateWindows(select) {
    const dateField = document.querySelector('select[name="' + select.dataset.dateField + '"]');
    const schedule = JSON.parse(select.dataset.windows);
    const selected = select.value;
    const windows = dateField ? (schedule[dateField.value] || []) : [];
    select.replaceChildren(new Option(select.options[0].textContent, ''));
    windows.forEach(function (window) { select.add(new Option(window.replace('-', '–'), window)); });
    select.value = windows.includes(selected) ? selected : '';
  }
  function enhance() {
    // Keep the native, labeled select available on touch devices and keyboards.
    // Server-provided options remain the authoritative list of allowed dates.
    $('select.p9od-time').each(function () { updateWindows(this); });
  }
  $(document.body).on('change', 'select.p9od-date', function () {
    $('select.p9od-time').each(function () { updateWindows(this); });
  });
  $(enhance);
  $(document.body).on('updated_checkout', enhance);
}(jQuery));
