(() => {
  const selectAll = document.getElementById("select_all");
  const checkboxes = Array.from(document.querySelectorAll(".emp_checkbox"));

  const undoBtn = document.getElementById("delete_records_undo");
  const trashBtn = document.getElementById("delete_records_permanently");

  const undoIds = document.getElementById("bulkUndoIds");
  const trashIds = document.getElementById("bulkTrashIds");

  const filterSelect = document.getElementById("deletedFilterDays");
  const baseUrl = filterSelect?.dataset?.filterBaseUrl;

  const getSelectedIds = () =>
    checkboxes.filter((c) => c.checked).map((c) => c.value);

  const sync = () => {
    const ids = getSelectedIds();
    const has = ids.length > 0;

    if (undoBtn) undoBtn.disabled = !has;
    if (trashBtn) trashBtn.disabled = !has;

    if (undoIds) undoIds.value = ids.join(",");
    if (trashIds) trashIds.value = ids.join(",");

    if (selectAll) {
      selectAll.checked = ids.length > 0 && ids.length === checkboxes.length;
      selectAll.indeterminate = ids.length > 0 && ids.length < checkboxes.length;
    }
  };

  selectAll?.addEventListener("change", () => {
    checkboxes.forEach((c) => (c.checked = selectAll.checked));
    sync();
  });

  checkboxes.forEach((c) => c.addEventListener("change", sync));

  filterSelect?.addEventListener("change", () => {
    if (!baseUrl) return;

    const days = filterSelect.value;
    const url = new URL(baseUrl, window.location.origin);

    if (days) url.searchParams.set("days", days);
    window.location.assign(url.toString());
  });

  sync();
})();

