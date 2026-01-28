(() => {
  const form = document.getElementById("add-product-form");
  const loader = document.getElementById("loader-product");
  const submitBtn = document.getElementById("upload-product");

  const commercialInput = document.getElementById("commercial");
  const sampleInput = document.getElementById("video");
  const saleFilesInput = document.getElementById("pdf");

  const commercialName = document.getElementById("selected-commercial-file");
  const sampleName = document.getElementById("selected-video-file");
  const saleFilesName = document.getElementById("selected-pdf-file");

  const gallery = document.getElementById("fsGallery");

  const price = document.getElementById("price");
  const digitOnly = document.getElementById("digit-only");

  const MAX_MB = 10;
  const MAX_BYTES = MAX_MB * 1024 * 1024;

  const openModal = (id) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = "block";
    el.setAttribute("aria-hidden", "false");
  };

  const closeModal = (id) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = "none";
    el.setAttribute("aria-hidden", "true");
  };

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-fs-close]");
    if (!btn) return;
    closeModal(btn.getAttribute("data-fs-close"));
  });

  const setFileName = (input, labelEl) => {
    if (!input || !labelEl) return;
    const f = input.files && input.files[0];
    labelEl.textContent = f ? f.name : "No file selected";
  };

  const bytesOk = (file) => (file ? file.size <= MAX_BYTES : true);

  const clearGallery = () => {
    if (!gallery) return;
    gallery.innerHTML = "";
  };

  const addRemoveButton = (onClick) => {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "fs-remove";
    btn.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i><span class="sr-only">Remove</span>';
    btn.addEventListener("click", onClick);
    return btn;
  };

  const addImagePreview = (file) => {
    const wrap = document.createElement("div");
    wrap.className = "fs-preview";

    const img = document.createElement("img");
    img.className = "pip";
    img.alt = file.name;

    const reader = new FileReader();
    reader.onload = (ev) => {
      img.src = ev.target.result;
    };
    reader.readAsDataURL(file);

    wrap.appendChild(img);
    wrap.appendChild(addRemoveButton(() => wrap.remove()));
    gallery.appendChild(wrap);
  };

  const addVideoPreview = (file) => {
    const wrap = document.createElement("div");
    wrap.className = "fs-preview";

    const vid = document.createElement("video");
    vid.controls = true;
    vid.src = URL.createObjectURL(file);

    wrap.appendChild(vid);
    wrap.appendChild(addRemoveButton(() => {
      URL.revokeObjectURL(vid.src);
      wrap.remove();
    }));

    gallery.appendChild(wrap);
  };

  const addGenericFilePreview = (file) => {
    const wrap = document.createElement("div");
    wrap.className = "fs-preview fs-file";

    const name = document.createElement("div");
    name.className = "fs-file-name";
    name.textContent = file.name;

    wrap.appendChild(name);
    wrap.appendChild(addRemoveButton(() => wrap.remove()));
    gallery.appendChild(wrap);
  };

  const previewSaleFiles = () => {
    if (!saleFilesInput || !gallery) return;

    clearGallery();

    const files = Array.from(saleFilesInput.files || []);
    for (const f of files) {
      if (!bytesOk(f)) {
        openModal("fsUploadLimitModal");
        continue;
      }

      const t = (f.type || "").toLowerCase();
      if (t.startsWith("image/")) addImagePreview(f);
      else if (t.startsWith("video/")) addVideoPreview(f);
      else addGenericFilePreview(f);
    }
  };

  // filename labels
  commercialInput?.addEventListener("change", () => setFileName(commercialInput, commercialName));
  sampleInput?.addEventListener("change", () => setFileName(sampleInput, sampleName));
  saleFilesInput?.addEventListener("change", () => {
    if (saleFilesName) {
      const files = Array.from(saleFilesInput.files || []);
      saleFilesName.textContent = files.length ? `${files.length} file(s) selected` : "No file selected";
    }
    previewSaleFiles();
  });

  // price validation (client hint only; server still validates)
  price?.addEventListener("input", () => {
    if (!digitOnly) return;

    // allow digits and one dot
    const v = price.value.trim();
    const ok = /^(\d+(\.\d{0,2})?)?$/.test(v);

    if (!ok) {
      digitOnly.style.display = "";
      digitOnly.textContent = "Only numbers and up to 2 decimals are allowed (e.g., 9.99).";
    } else {
      digitOnly.style.display = "none";
      digitOnly.textContent = "";
    }
  });

  // submit UX
  form?.addEventListener("submit", () => {
    if (submitBtn) submitBtn.disabled = true;
    if (loader) loader.style.display = "";
    // optional: openModal("fsUploadProgressModal");
  });
})();

