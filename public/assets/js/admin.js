/* OUTFIQUE admin panel: presentation behavior only (no requests, no form handling). */
(() => {
  "use strict";
  const src = document.currentScript.src;
  document.documentElement.classList.add("js");

  /* One shared sidebar for every admin page. */
  const buildSidebar = () => {
    const shell = document.querySelector(".admin");
    if (!shell || shell.querySelector(".admin-sidebar")) return;
    const root = new URL("../../admin/", src).href;
    const links = [["Dashboard", "index.php"], ["Products", "products/index.php"], ["Inventory", "inventory/index.php"],
      ["Categories", "categories/index.php"], ["Reports", "reports/sales.php"]]
      .map(([label, path]) => `<a href="${root}${path}">${label}</a>`).join("");
    shell.insertAdjacentHTML("afterbegin", `<aside class="admin-sidebar" id="admin-nav">
      <a class="admin-brand" href="${root}index.php">OUTFIQUE<small>Admin panel</small></a>
      <nav class="admin-nav">${links}<a class="admin-logout" href="${root}login.php">Logout</a></nav></aside>`);
    shell.querySelector(".admin-main").insertAdjacentHTML("afterbegin",
      '<button type="button" class="btn btn-secondary admin-menu" aria-controls="admin-nav" aria-expanded="false">☰ Menu</button>');
  };

  /* Search and filters over the rows already on the page. */
  const initFilters = () => document.querySelectorAll("[data-filter]").forEach((bar) => {
    const table = document.querySelector(bar.dataset.filter);
    const apply = () => table.querySelectorAll("tbody tr").forEach((row) => {
      row.hidden = [...bar.querySelectorAll("[data-key]")].some((control) => {
        const value = control.value.trim().toLowerCase();
        if (!value) return false;
        return control.dataset.key === "search"
          ? !row.textContent.toLowerCase().includes(value)
          : (row.dataset[control.dataset.key] || "").toLowerCase() !== value;
      });
    });
    bar.addEventListener("input", apply);
  });

  /* Low stock means 1 to 5 units. */
  const initStock = () => {
    const update = (input) => {
      const row = input.closest("tr");
      const qty = Number(input.value);
      const [key, label, style] = qty <= 0 ? ["out", "Out of stock", ""] : qty <= 5
        ? ["low", "Low stock", "badge-warning"] : ["in", "In stock", "badge-success"];
      row.dataset.stock = key;
      const badge = row.querySelector("[data-status]");
      badge.className = `badge ${style}`;
      badge.textContent = label;
    };
    document.querySelectorAll("[data-qty]").forEach(update);
    document.addEventListener("input", (event) => {
      if (event.target.matches("[data-qty]")) update(event.target);
    });
  };

  const initBuilder = () => document.querySelectorAll("[data-builder]").forEach((box) => {
    const body = box.querySelector("[data-variants]");
    const colorInput = box.querySelector("[data-colors]");
    let next = 0;
    const generate = () => {
      const sizes = [...box.querySelectorAll("[data-size]:checked")].map((el) => el.value);
      const colors = [...new Set(colorInput.value.split(",").map((c) => c.trim()).filter(Boolean))];
      box.querySelector("[data-message]").textContent =
        sizes.length && colors.length ? "" : "Choose at least one size and enter a color.";
      sizes.forEach((size) => colors.forEach((color) => {
        const key = `${size}|${color.toLowerCase()}`;
        if ([...body.rows].some((row) => row.dataset.key === key)) return;
        const row = body.insertRow();
        row.dataset.key = key;
        const n = next++;
        row.innerHTML = `<td></td><td></td>
          <td><input name="variants[${n}][sku]" aria-label="SKU" required></td>
          <td><input name="variants[${n}][stock]" type="number" min="0" value="0" aria-label="Stock" required></td>
          <td><button type="button" class="btn btn-secondary btn-sm" data-remove>Remove</button></td>`;
        [["size", size], ["color", color]].forEach(([field, value], i) => {
          const hidden = Object.assign(document.createElement("input"), { type: "hidden", name: `variants[${n}][${field}]`, value });
          row.cells[i].append(value, hidden);
        });
      }));
    };
    box.querySelector("[data-generate]").addEventListener("click", generate);
    body.addEventListener("click", (event) => event.target.closest("[data-remove]")?.closest("tr").remove());
  });

  const initProductForm = () => {
    document.querySelectorAll("[data-preview]").forEach((input) => input.addEventListener("change", () => {
      const target = document.querySelector(input.dataset.preview);
      target.querySelectorAll("img").forEach((img) => URL.revokeObjectURL(img.src));
      target.replaceChildren(...[...input.files].map((file) =>
        Object.assign(document.createElement("img"), { src: URL.createObjectURL(file), alt: file.name })));
    }));
    document.querySelectorAll("[data-product]").forEach((form) => {
      const { base_price: base, discount_price: discount } = form.elements;
      const check = () => discount.setCustomValidity(discount.value && Number(discount.value) >= Number(base.value)
        ? "The discounted price must be lower than the base price." : "");
      form.addEventListener("input", check);
      form.addEventListener("submit", check);
    });
  };

  const initCategories = () => {
    const form = document.querySelector("[data-category-form]");
    if (!form) return;
    const title = form.querySelector("h2");
    document.addEventListener("click", (event) => {
      const button = event.target.closest("[data-edit]");
      if (!button) return;
      const { id, name, parent, active } = button.dataset;
      form.elements.id.value = id;
      form.elements.name.value = name;
      form.elements.parent_id.value = parent;
      form.elements.is_active.checked = active === "1";
      title.textContent = "Edit category";
      form.elements.name.focus();
    });
    form.addEventListener("reset", () => {
      form.elements.id.value = "";
      title.textContent = "Add category";
    });
  };

  /* The end date of a report cannot be before its start date. */
  const initDateRange = () => document.querySelectorAll("[data-range]").forEach((form) => {
    const { from, to } = form.elements;
    const sync = () => { to.min = from.value; };
    from.addEventListener("input", sync);
    sync();
  });

  /* Show the empty message only while a table has no rows. */
  const initEmpty = () => document.querySelectorAll("[data-empty]").forEach((message) => {
    message.hidden = Boolean(message.previousElementSibling.querySelector("tbody tr"));
  });

  const init = () => {
    buildSidebar();
    [initFilters, initStock, initBuilder, initProductForm, initCategories, initDateRange, initEmpty].forEach((run) => run());
    const sidebar = document.querySelector(".admin-sidebar");
    const menu = document.querySelector(".admin-menu");

    const setMenu = (open) => {
      sidebar.classList.toggle("is-open", open);
      menu.setAttribute("aria-expanded", String(open));
    };

    if (sidebar && menu) {
      menu.addEventListener("click", () => {
        setMenu(true);
        sidebar.querySelector("a")?.focus();
      });
      document.addEventListener("click", (event) => {
        if (!sidebar.contains(event.target) && !menu.contains(event.target)) setMenu(false);
      });
      document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && sidebar.classList.contains("is-open")) {
          setMenu(false);
          menu.focus();
        }
      });
    }

    /* Highlight the current section, unless the server already marked it. */
    if (!document.querySelector('.admin-nav [aria-current="page"]')) {
      const folder = (path) => path.replace(/[^/]*$/, "");
      const here = folder(location.pathname);
      const match = [...document.querySelectorAll(".admin-nav a")]
        .filter((link) => here.startsWith(folder(link.pathname)))
        .sort((a, b) => folder(b.pathname).length - folder(a.pathname).length)[0];
      match?.setAttribute("aria-current", "page");
    }

    document.addEventListener("click", (event) => {
      event.target.closest("[data-dismiss]")?.closest(".alert")?.remove();
    });
  };

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init);
  else init();
})();

/* Messages disappear on their own. */
document.querySelectorAll(".alert").forEach((alert) => {
  setTimeout(() => alert.remove(), 4000);
});