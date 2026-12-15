// 1. Hamburger menu di tampilan HP (halaman visitor)
const menuBtn = document.querySelector(".menu-btn");
const menu = document.querySelector("#menu");

function setMenu(buka) {
  menu.classList.toggle("open", buka);
  menuBtn.setAttribute("aria-expanded", buka);
  menuBtn.setAttribute("aria-label", buka ? "Tutup menu" : "Buka menu");
}

if (menuBtn && menu) {
  menuBtn.addEventListener("click", () => setMenu(!menu.classList.contains("open")));
}

// 2. Hamburger menu admin: sidebar tampil sebagai laci di HP
const tombolAdmin = document.querySelector(".menu-btn-admin");
const sidebar = document.querySelector("#sidebar");
const overlay = document.querySelector("#overlay");

function setMenuAdmin(buka) {
  sidebar.classList.toggle("open", buka);
  overlay.classList.toggle("open", buka);
  tombolAdmin.setAttribute("aria-expanded", buka);
  tombolAdmin.setAttribute("aria-label", buka ? "Tutup menu admin" : "Buka menu admin");
}

if (tombolAdmin && sidebar && overlay) {
  tombolAdmin.addEventListener("click", () => setMenuAdmin(!sidebar.classList.contains("open")));
  overlay.addEventListener("click", () => setMenuAdmin(false));
}

// 3. Tombol Escape menutup menu, dan menu tertutup otomatis saat layar melebar
document.addEventListener("keydown", (e) => {
  if (e.key !== "Escape") return;
  if (menuBtn && menu) setMenu(false);
  if (tombolAdmin && sidebar && overlay) setMenuAdmin(false);
});

window.matchMedia("(min-width: 901px)").addEventListener("change", (e) => {
  if (!e.matches) return;
  if (menuBtn && menu) setMenu(false);
  if (tombolAdmin && sidebar && overlay) setMenuAdmin(false);
});

// 4. Konfirmasi sebelum menghapus data (form yang punya atribut data-konfirmasi)
document.querySelectorAll("form[data-konfirmasi]").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (!confirm(form.dataset.konfirmasi)) {
      e.preventDefault();
    }
  });
});
