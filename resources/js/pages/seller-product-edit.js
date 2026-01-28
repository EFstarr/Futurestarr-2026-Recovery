(() => {
  const form = document.getElementById("edit-product-form");
  const loader = document.getElementById("loader-product");
  const saveBtn = document.getElementById("save-product-btn");

  const price = document.getElementById("price");
  const digitOnly = document.getElementById("digit-only");

  const saleFiles = document.getElementById("sale_files");
  const gallery = document.getElementById("fsEditGallery");

  const MAX_DECIMAL = 2;

  const clearGallery = () => {
    if (gallery) gallery.innerHTML = "";
  };

  const addPreview = (file) => {
    if (!gallery) return;

    const wrap = document.createElement("div");
    wrap.className = "fs-preview";

    const type = (file.type || "").toLowerCase();

    if (type.startsWith("image/")) {
      const img = document.createElement("img");
      img.alt = file.name;
      const reader = new FileReader();
      reader.onload = (e) => (img.src = e.target.result);
      reader.readAsDataURL(file);
      wrap.appendChild(img);
    } else if (type.startsWith("video/")) {
      const vid = document.createElement("video");
      vid.controls = true;
      vid.src = URL.createObjectURL(file);
      wrap.appendChild(vid);
    } else {
      const label = document.createElement("div");
      label.textContent = file.name;
      wrap.appendChild(label);
    }

    gallery.appendChild(wrap);
  };

  saleFiles?.addEventListener("change", () => {
    clearGallery();
    const files = Array.from(saleFiles.files || []);
    files.forEach(addPreview);
  });

  price?.addEventListener("input", () => {
    if (!digitOnly) return;
    const v = price.value.trim();

    // allow digits + optional dot + up to 2 decimals
    const ok = /^(\d+(\.\d{0,2})?)?$/.test(v);

    if (!ok) {
      digitOnly.style.display = "";
      digitOnly.textContent = `Only numbers and up to ${MAX_DECIMAL} decimals are allowed (e.g., 9.99).`;
    } else {
      digitOnly.style.display = "none";
      digitOnly.textContent = "";
    }
  });

  form?.addEventListener("submit", () => {
    if (saveBtn) saveBtn.disabled = true;
    if (loader) loader.style.display = "";
  });
})();

