(function () {
  'use strict';

  let timer;
  let busy = false;
  let clockOffset = 0;

  function schedule() {
    window.clearTimeout(timer);
    const starts = Array.from(document.querySelectorAll('[data-p9od-open-at], [data-p9od-close-at]'))
      .flatMap((node) => [Number(node.dataset.p9odOpenAt), Number(node.dataset.p9odCloseAt)])
      .filter((value) => Number.isSafeInteger(value) && value > 0);
    if (!starts.length) return;

    const start = Math.min(...starts);
    const remaining = start * 1000 - (Date.now() + clockOffset);
    timer = window.setTimeout(remaining > 0 ? schedule : refresh, Math.max(150, Math.min(remaining + 150, 60000)));
  }

  async function refresh() {
    const region = document.getElementById('p9od-purchase-region');
    if (!region || busy || !window.p9odAvailability) return;
    busy = true;
    const values = Array.from(region.querySelectorAll('input[name], select[name], textarea[name]'))
      .filter((field) => !['hidden', 'file', 'password', 'submit', 'button'].includes(field.type))
      .map((field) => ({ name: field.name, value: field.value, checked: field.checked }));
    const focus = region.contains(document.activeElement) ? document.activeElement.name : '';
    try {
      const url = new URL(window.p9odAvailability.url, window.location.href);
      url.searchParams.set('product_id', region.dataset.productId);
      url.searchParams.set('_p9od', String(Date.now()));
      const response = await window.fetch(url.toString(), { cache: 'no-store', credentials: 'same-origin' });
      if (!response.ok) throw new Error('availability');
      const result = await response.json();
      if (!result.success || !result.data || typeof result.data.html !== 'string') throw new Error('availability');
      clockOffset = Number(result.data.server_time) * 1000 - Date.now();
      const template = document.createElement('template');
      template.innerHTML = result.data.html;
      const replacement = template.content.querySelector('#p9od-purchase-region');
      if (!replacement) throw new Error('availability');
      region.replaceWith(replacement);
      const notice = document.getElementById('p9od-order-notice');
      if (notice) notice.innerHTML = result.data.notice;
      values.forEach((saved) => {
        Array.from(replacement.querySelectorAll('[name]')).filter((field) => field.name === saved.name).forEach((field) => {
          if (field.type === 'checkbox' || field.type === 'radio') {
            if (field.value === saved.value) field.checked = saved.checked;
          } else field.value = saved.value;
        });
      });
      if (window.jQuery) {
        const $ = window.jQuery;
        $(replacement).find('form.variations_form').each(function () { $(this).wc_variation_form(); });
        $(replacement).find('select[name^="attribute_"]').trigger('change');
        $(document.body).trigger('updated_checkout');
      }
      const nextFocus = Array.from(replacement.querySelectorAll('[name]')).find((field) => field.name === focus);
      if (nextFocus) nextFocus.focus();
      schedule();
    } catch (error) {
      let status = document.getElementById('p9od-availability-status');
      if (!status) {
        status = document.createElement('p');
        status.id = 'p9od-availability-status';
        status.setAttribute('role', 'status');
        region.append(status);
      }
      status.textContent = window.p9odAvailability.error;
      timer = window.setTimeout(refresh, 30000);
    } finally { busy = false; }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', schedule, { once: true });
  } else {
    schedule();
  }

  // WooCommerce updates the variation availability markup dynamically.
  if (window.jQuery) {
    window.jQuery(document.body).on('show_variation hide_variation', 'form.variations_form', function () {
      window.setTimeout(schedule, 0);
    });
  }
  document.addEventListener('visibilitychange', function () {
    if (!document.hidden) schedule();
  });
}());
