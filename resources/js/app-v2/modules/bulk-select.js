// resources/js/app-v2/modules/bulk-select.js
// Bulk select + delete/undo/permanent delete using fetch (no confirm() spam, no inline PHP)

function getCsrf() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function selectedIds() {
  return Array.from(document.querySelectorAll('.emp_checkbox:checked')).map((x) => x.dataset.empId).filter(Boolean);
}

async function post(url, payload) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': getCsrf(),
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(payload),
  });
  return res.json();
}

export function initBulkSelect() {
  const selectAll = document.querySelector('#select_all');
  const count = document.querySelector('#select_count');

  function syncCount() {
    const n = document.querySelectorAll('.emp_checkbox:checked').length;
    if (count) count.textContent = `${n} Selected`;
  }

  if (selectAll) {
    selectAll.addEventListener('change', () => {
      document.querySelectorAll('.emp_checkbox').forEach((x) => (x.checked = selectAll.checked));
      syncCount();
    });
  }

  document.addEventListener('change', (e) => {
    if (!e.target.classList.contains('emp_checkbox')) return;
    const boxes = document.querySelectorAll('.emp_checkbox');
    const checked = document.querySelectorAll('.emp_checkbox:checked');
    if (selectAll) selectAll.checked = boxes.length === checked.length;
    syncCount();
  });

  // Buttons must provide URLs via data attributes (prevents inline PHP)
  // <button id="delete_records" data-url="...">Delete</button>
  async function handleAction(btnId, verb) {
    const btn = document.querySelector(btnId);
    if (!btn) return;
    btn.addEventListener('click', async () => {
      const ids = selectedIds();
      if (!ids.length) return window.toastr?.warning?.(`Please select products to ${verb}.`);

      const url = btn.getAttribute('data-url');
      if (!url) return;

      const ok = await (window.Swal
        ? window.Swal.fire({ icon: 'warning', title: 'Confirm', text: `Proceed to ${verb} ${ids.length} item(s)?`, showCancelButton: true })
        : Promise.resolve({ isConfirmed: confirm(`Proceed to ${verb} ${ids.length} item(s)?`) }));

      if (!ok?.isConfirmed && ok !== true) return;

      try {
        const resp = await post(url, { talent_id: ids.join(',') });
        if (resp.success) window.toastr?.success?.(resp.success);
        else if (resp.warning) window.toastr?.warning?.(resp.warning);
        else window.toastr?.error?.(resp.error || 'Request failed.');

        setTimeout(() => window.location.reload(), 800);
      } catch {
        window.toastr?.error?.('Bad Request.');
      }
    });
  }

  handleAction('#delete_records', 'delete');
  handleAction('#delete_records_undo', 'undo');
  handleAction('#delete_records_permanently', 'delete permanently');
}

export default initBulkSelect;

