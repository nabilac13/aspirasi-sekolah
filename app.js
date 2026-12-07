"use strict";

const STORAGE_KEY = "aspirasi-sekolah-prototype-v1";
const CATEGORIES = ["Bangunan dan ruangan", "Meja dan kursi", "Kebersihan", "Listrik", "Air dan sanitasi", "Lainnya"];
const STATUSES = ["menunggu", "diproses", "selesai", "ditolak"];
const STATUS_LABELS = { menunggu: "Menunggu", diproses: "Diproses", selesai: "Selesai", ditolak: "Ditolak" };
const app = document.getElementById("app");
const CURRENT_USER = {
  name: app.dataset.userName,
  username: app.dataset.username,
  role: app.dataset.userRole,
  csrfToken: app.dataset.csrfToken,
  profileImage: app.dataset.profileImage,
  profileError: app.dataset.profileError,
  profileSuccess: app.dataset.profileSuccess
};
const STUDENT_NAME = CURRENT_USER.name;
const STUDENT_CLASS = "Siswa";
const IS_ADMIN_PAGE = CURRENT_USER.role === "admin";
let studentPage = "form";
let selectedId = null;
let adminSearch = "";
let adminStatus = "semua";
let toastTimer;
let mobileSidebarOpen = false;
let sidebarCollapsed = readSidebarPreference();

function readSidebarPreference() {
  try {
    return localStorage.getItem("aspirasi-sidebar-collapsed") === "true";
  } catch (error) {
    console.error("Gagal membaca preferensi sidebar.", error);
    return false;
  }
}

function icon(name, size = 18) {
  const paths = {
    school: '<path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-6h6v6M9 10h.01M15 10h.01"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    history: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2M3 12a9 9 0 0 1 2.6-6.4L8 8"/>',
    reports: '<path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v6h5M9 14h6M9 18h6"/>',
    check: '<path d="m5 12 4 4L19 6"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    pin: '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
    calendar: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
    spark: '<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3ZM19 16l1 2.5 2.5 1-2.5 1L19 23l-1-2.5-2.5-1 2.5-1L19 16Z"/>',
    message: '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>',
    logout: '<path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>',
    menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
    close: '<path d="m18 6-12 12M6 6l12 12"/>',
    upload: '<path d="M12 16V4m0 0L7 9m5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
    trash: '<path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>',
    user: '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>'
  };
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name] || paths.reports}</svg>`;
}

function escapeHTML(value) {
  return String(value ?? "").replace(/[&<>"']/g, character => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
  })[character]);
}

function makeSeedData() {
  const now = Date.now();
  return [
    { id: "ASP-2026-001", student: "Nadia Putri", className: "XII RPL 1", category: "Meja dan kursi", title: "Kursi di lab komputer rusak", description: "Beberapa kursi di baris belakang lab komputer kakinya goyah sehingga kurang aman digunakan.", location: "Lab Komputer", status: "diproses", createdAt: new Date(now - 86400000 * 2).toISOString(), history: [{ status: "menunggu", note: "Pengaduan diterima.", at: new Date(now - 86400000 * 2).toISOString() }, { status: "diproses", note: "Petugas sarana sedang memeriksa kursi yang dilaporkan.", at: new Date(now - 86400000).toISOString() }], feedback: [{ message: "Petugas sarana sedang memeriksa kursi yang dilaporkan.", at: new Date(now - 86400000).toISOString() }] },
    { id: "ASP-2026-002", student: "Rizky Pratama", className: "XI DKV 2", category: "Kebersihan", title: "Tempat sampah dekat kantin penuh", description: "Tempat sampah di sisi timur kantin sering penuh sebelum jam pulang.", location: "Kantin sisi timur", status: "selesai", createdAt: new Date(now - 86400000 * 5).toISOString(), history: [{ status: "menunggu", note: "Pengaduan diterima.", at: new Date(now - 86400000 * 5).toISOString() }, { status: "selesai", note: "Tempat sampah sudah dikosongkan dan jadwal pengangkutan ditambah.", at: new Date(now - 86400000 * 3).toISOString() }], feedback: [{ message: "Tempat sampah sudah dikosongkan dan jadwal pengangkutan ditambah.", at: new Date(now - 86400000 * 3).toISOString() }] },
    { id: "ASP-2026-003", student: "Nadia Putri", className: "XII RPL 1", category: "Listrik", title: "Lampu koridor mati", description: "Dua lampu di koridor lantai dua dekat ruang XII RPL mati.", location: "Koridor lantai 2", status: "menunggu", createdAt: new Date(now - 3600000 * 4).toISOString(), history: [{ status: "menunggu", note: "Pengaduan diterima.", at: new Date(now - 3600000 * 4).toISOString() }], feedback: [] }
  ];
}

function readData() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return makeSeedData();
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed)) throw new Error("Format data penyimpanan tidak sesuai.");
    return parsed;
  } catch (error) {
    console.error("Gagal membaca data aspirasi dari browser.", error);
    return makeSeedData();
  }
}

let aspirations = readData();

function formatDate(value, withTime = false) {
  return new Intl.DateTimeFormat("id-ID", withTime
    ? { day: "numeric", month: "short", year: "numeric", hour: "2-digit", minute: "2-digit" }
    : { day: "numeric", month: "short", year: "numeric" }).format(new Date(value));
}

function badge(status) {
  return `<span class="badge ${escapeHTML(status)}"><span class="badge-dot"></span>${escapeHTML(STATUS_LABELS[status] || status)}</span>`;
}

function toast(message, error = false) {
  const region = document.getElementById("toast-region");
  region.innerHTML = `<div class="toast${error ? " error" : ""}" role="status">${escapeHTML(message)}</div>`;
  window.clearTimeout(toastTimer);
  toastTimer = window.setTimeout(() => { region.innerHTML = ""; }, 3400);
}

function saveData(next) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
    aspirations = next;
    return true;
  } catch (error) {
    console.error("Gagal menyimpan data aspirasi ke browser.", error);
    toast("Data gagal disimpan. Periksa pengaturan penyimpanan browser.", true);
    return false;
  }
}

function navigationButton(page, label, iconName, active) {
  return `<button type="button" class="nav-button${active ? " active" : ""}" data-page="${page}">${icon(iconName)}<span class="nav-label">${label}</span></button>`;
}

function sidebar(isAdmin) {
  const studentLinks = navigationButton("form", "Buat pengaduan", "plus", studentPage === "form")
    + navigationButton("history", "Riwayat saya", "history", studentPage === "history");
  const links = isAdmin ? `<a class="nav-button active" href="admin.php">${icon("reports")}<span class="nav-label">Daftar aspirasi</span></a>` : studentLinks;
  return `<aside class="sidebar" id="app-sidebar">
    <a class="brand" href="index.php"><img class="brand-mark" src="assets/aspirasi-logo.png" alt="Logo Aspirasi Sekolah"><span class="brand-copy"><span class="brand-name">Aspirasi Sekolah</span><span class="brand-tag">Peduli sarana, nyaman belajar</span></span></a>
    <div class="side-label">${isAdmin ? "Menu admin" : "Menu siswa"}</div><nav class="nav-list" aria-label="Navigasi utama">${links}</nav>
    <div class="side-note"><span class="side-note-icon">${icon("message", 17)}</span><strong>Ada yang perlu dibenahi?</strong><p>Masukanmu membantu sekolah menjadi tempat belajar yang lebih nyaman.</p></div>
    <div class="side-foot">Prototype · Data tersimpan di browser ini</div>
  </aside>`;
}

function avatarMarkup(size = "", image = CURRENT_USER.profileImage, name = CURRENT_USER.name) {
  const initials = name.split(/\s+/).map(part => part[0]).slice(0, 2).join("").toUpperCase();
  return image
    ? `<img class="avatar-image${size ? ` ${size}` : ""}" src="${escapeHTML(image)}" alt="Foto profil ${escapeHTML(name)}">`
    : `<span class="avatar${size ? ` ${size}` : ""}">${escapeHTML(initials)}</span>`;
}

function header(isAdmin, title) {
  const isMobile = window.matchMedia("(max-width: 780px)").matches;
  const expanded = isMobile ? mobileSidebarOpen : !sidebarCollapsed;
  const sidebarAction = isMobile ? (mobileSidebarOpen ? "Tutup" : "Buka") : (sidebarCollapsed ? "Buka" : "Ciutkan");
  return `<header class="topbar"><div class="topbar-heading"><button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="${expanded}" aria-label="${sidebarAction} sidebar">${icon("menu", 19)}</button><div><div class="crumb">${isAdmin ? "Ruang admin" : "Ruang siswa"} <span aria-hidden="true">/</span> ${escapeHTML(title)}</div><div class="top-title">${escapeHTML(title)}</div></div></div>
    <div class="top-actions"><button class="profile-trigger" type="button" data-profile-open aria-haspopup="dialog" aria-label="Kelola profil ${escapeHTML(CURRENT_USER.name)}"><span class="profile"><span class="profile-copy"><span class="profile-name">${escapeHTML(CURRENT_USER.name)}</span><span class="profile-role">${isAdmin ? "Administrator" : "Siswa"}</span></span>${avatarMarkup()}</span></button>
    <form class="logout-form" method="post" action="logout.php"><input type="hidden" name="csrf_token" value="${escapeHTML(CURRENT_USER.csrfToken)}"><button class="logout-button" type="submit">${icon("logout", 15)}<span>Keluar</span></button></form></div></header>`;
}

function profileDialog() {
  const image = CURRENT_USER.profileImage
    ? `<img class="profile-preview-image" src="${escapeHTML(CURRENT_USER.profileImage)}" alt="Foto profil saat ini">`
    : `<span class="profile-preview-placeholder">${icon("user", 38)}</span>`;
  const removeForm = CURRENT_USER.profileImage
    ? `<form method="post" action="profile.php"><input type="hidden" name="csrf_token" value="${escapeHTML(CURRENT_USER.csrfToken)}"><input type="hidden" name="operation" value="remove"><button class="profile-remove-button" type="submit">${icon("trash", 16)} Hapus foto profil</button></form>`
    : "";
  return `<dialog class="profile-dialog" id="profile-dialog" aria-labelledby="profile-dialog-title"><section class="profile-dialog-card">
    <button class="profile-dialog-close" type="button" data-profile-close aria-label="Tutup">${icon("close", 19)}</button>
    <div class="profile-dialog-heading"><span class="eyebrow">AKUN ${IS_ADMIN_PAGE ? "ADMIN" : "SISWA"}</span><h2 id="profile-dialog-title">Foto profil</h2><p>Unggah foto JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p></div>
    <div class="profile-preview">${image}</div>
    <form class="profile-upload-form" method="post" action="profile.php" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="${escapeHTML(CURRENT_USER.csrfToken)}"><input type="hidden" name="operation" value="upload">
      <label class="field"><span class="field-label">Pilih foto baru</span><input class="control profile-file-input" type="file" id="profile-image" name="profile_image" accept="image/jpeg,image/png,image/webp" required></label>
      <span class="profile-form-error" aria-live="polite"></span>
      <button class="button profile-save-button" type="submit">${icon("upload", 16)} Simpan foto</button>
    </form>
    ${removeForm}
  </section></dialog>`;
}

function renderForm() {
  return `<div class="hero"><div class="hero-copy"><div class="hero-kicker">${icon("spark", 14)} Suara kamu berarti</div><h2>Ruang belajar nyaman,<br>berawal dari satu laporan.</h2><p>Temukan sarana yang perlu diperbaiki? Ceritakan kepada kami. Setiap masukan akan diteruskan ke tim sekolah.</p></div><img class="hero-art" src="assets/aspirasi-logo.png" alt="Logo Aspirasi Sekolah"></div>
    <div class="grid form-layout"><section class="panel form-panel"><h3 class="panel-title">Ceritakan kebutuhanmu</h3><p class="panel-subtitle">Lengkapi detail berikut supaya sekolah dapat menindaklanjuti laporan dengan tepat.</p>
      <form id="aspiration-form"><div class="form-grid">
        <label class="field full"><span class="field-label">Judul pengaduan <span class="required">*</span></span><input class="control" name="title" required maxlength="150" placeholder="Contoh: Lampu kelas XII RPL mati"></label>
        <label class="field"><span class="field-label">Kategori <span class="required">*</span></span><select class="control" name="category" required><option value="">Pilih kategori</option>${CATEGORIES.map(category => `<option value="${escapeHTML(category)}">${escapeHTML(category)}</option>`).join("")}</select></label>
        <label class="field"><span class="field-label">Lokasi sarana</span><input class="control" name="location" maxlength="150" placeholder="Contoh: Ruang XII RPL"></label>
        <label class="field full"><span class="field-label">Uraian pengaduan <span class="required">*</span></span><textarea class="control textarea" name="description" required minlength="10" maxlength="2000" rows="5" placeholder="Jelaskan kondisi sarana, letak, dan dampaknya terhadap kegiatan belajar..."></textarea><span class="hint">Minimal 10 karakter. Jangan lupa sertakan lokasi yang spesifik.</span></label>
      </div><div class="form-footer"><p><span class="required">*</span> Wajib diisi</p><button class="button" type="submit">Kirim pengaduan ${icon("arrow", 15)}</button></div></form></section>
      <aside class="grid"><div class="guide-card dark"><h3 class="guide-heading">Alur pengaduan</h3><div class="steps"><div class="step"><span class="step-number">01</span><div><strong>Kirim aspirasi</strong><p>Laporanmu tercatat dan masuk antrean.</p></div></div><div class="step"><span class="step-number">02</span><div><strong>Ditinjau sekolah</strong><p>Tim sekolah memeriksa dan memberi kabar progres.</p></div></div><div class="step"><span class="step-number">03</span><div><strong>Pantau penyelesaian</strong><p>Cek perubahan status di menu Riwayat Saya.</p></div></div></div></div>
      <div class="guide-card tips"><h3 class="guide-heading">Tips laporan yang baik</h3><div class="tip"><span>✓</span>Sebutkan lokasi sarana secara jelas.</div><div class="tip"><span>✓</span>Jelaskan kerusakan dan dampaknya.</div><div class="tip"><span>✓</span>Gunakan bahasa yang sopan.</div></div></aside></div>`;
}

function metric(title, value, note, iconName) {
  return `<div class="panel stat-card"><span class="stat-icon">${icon(iconName)}</span><span><span class="stat-label">${title} · ${note}</span><span class="stat-value">${value}</span></span></div>`;
}

function timeline(entries) {
  if (!entries || !entries.length) return '<p class="page-description">Belum ada riwayat pembaruan.</p>';
  return `<div class="timeline">${[...entries].sort((a, b) => new Date(b.at) - new Date(a.at)).map(entry => `<div class="timeline-item"><span class="timeline-dot"></span><div class="timeline-content"><div class="timeline-head">${badge(entry.status)}<time>${formatDate(entry.at, true)}</time></div><p class="timeline-note">${escapeHTML(entry.note || "Status diperbarui.")}</p></div></div>`).join("")}</div>`;
}

function reportList(items, selected, isAdmin) {
  const controls = isAdmin ? `<div class="admin-search-row"><label class="search-wrap"><span class="sr-only">Cari laporan</span>${icon("search", 15)}<input class="control search-control" id="admin-search" type="search" placeholder="Cari judul, siswa, kategori..." value="${escapeHTML(adminSearch)}"></label><select class="control" id="admin-status" aria-label="Filter status"><option value="semua">Semua status</option>${STATUSES.map(status => `<option value="${status}"${adminStatus === status ? " selected" : ""}>${STATUS_LABELS[status]}</option>`).join("")}</select></div>` : "";
  const rows = items.length ? items.map(item => `<button type="button" class="report-row${item.id === selected ? " selected" : ""}" data-report="${escapeHTML(item.id)}"><div class="report-top"><span class="report-id">${escapeHTML(item.id)} · ${formatDate(item.createdAt)}</span>${badge(item.status)}</div><p class="report-title">${escapeHTML(item.title)}</p><span class="report-meta">${isAdmin ? escapeHTML(item.student) : `${icon("pin", 12)}${escapeHTML(item.location || item.category)}`} · ${escapeHTML(item.category)}</span></button>`).join("") : '<div class="empty-state">Belum ada laporan yang cocok.</div>';
  return `<div class="panel list-panel"><div class="list-head"><h3>${isAdmin ? "Semua pengaduan" : "Daftar laporan"}</h3><span class="list-count">${items.length} laporan</span></div>${controls}<div class="report-list">${rows}</div></div>`;
}

function detailPanel(item, isAdmin) {
  if (!item) return `<div class="panel empty-state">${isAdmin ? "Tidak ada aspirasi yang cocok dengan filter." : "Belum ada laporan. Mulai dengan membuat pengaduan baru."}</div>`;
  const student = isAdmin ? `<div class="student-chip"><span class="avatar">${escapeHTML(item.student.split(" ").map(part => part[0]).slice(0, 2).join("").toUpperCase())}</span><div><strong>${escapeHTML(item.student)}</strong><span>${escapeHTML(item.className || "Siswa")} · ${escapeHTML(item.category)}</span></div></div>` : "";
  const info = `<div class="detail-info"><div><span class="info-label">${isAdmin ? "Lokasi sarana" : "Kategori"}</span><span class="info-value">${escapeHTML(isAdmin ? item.location || "—" : item.category)}</span></div><div><span class="info-label">${isAdmin ? "Kategori" : "Lokasi"}</span><span class="info-value">${escapeHTML(isAdmin ? item.category : item.location || "—")}</span></div></div>`;
  const feedback = isAdmin ? `<div class="section-divider"><h4 class="section-heading">Perbarui penanganan</h4><form class="admin-update" id="admin-update"><label class="field"><span class="field-label">Status penyelesaian</span><select class="control" name="status">${STATUSES.map(status => `<option value="${status}"${item.status === status ? " selected" : ""}>${STATUS_LABELS[status]}</option>`).join("")}</select></label><label class="field"><span class="field-label">Umpan balik / catatan progres</span><textarea class="control textarea" name="feedback" rows="3" maxlength="1000" placeholder="Tulis kabar untuk siswa..."></textarea></label><button class="button" type="submit">${icon("check", 16)} Simpan pembaruan</button></form></div><div class="section-divider"><h4 class="section-heading">Riwayat tindakan</h4>${timeline(item.history)}</div>`
    : `<div class="section-divider"><h4 class="section-heading">Perkembangan laporan</h4>${timeline(item.history)}</div><div class="section-divider"><h4 class="section-heading">Kabar dari sekolah</h4>${item.feedback && item.feedback.length ? [...item.feedback].sort((a, b) => new Date(b.at) - new Date(a.at)).map(entry => `<div class="feedback-item"><p>${escapeHTML(entry.message)}</p><time>${formatDate(entry.at, true)}</time></div>`).join("") : '<p class="timeline-note">Belum ada umpan balik. Silakan cek kembali nanti.</p>'}</div>`;
  return `<article class="panel detail"><div class="detail-top"><div><div class="detail-id">${escapeHTML(item.id)} · Dikirim ${formatDate(item.createdAt)}</div><h3 class="detail-title">${escapeHTML(item.title)}</h3></div>${badge(item.status)}</div>${student}<p class="detail-description">${escapeHTML(item.description)}</p>${info}${feedback}</article>`;
}

function renderHistory(mine, selectedItem) {
  const counts = {
    total: mine.length,
    waiting: mine.filter(item => item.status === "menunggu").length,
    progress: mine.filter(item => item.status === "diproses").length,
    done: mine.filter(item => item.status === "selesai").length
  };
  return `<div class="intro-row"><div><div class="eyebrow">Semua laporanmu ada di sini</div><h1 class="page-heading">Riwayat aspirasi</h1><p class="page-description">Pantau progres dan kabar terbaru dari sekolah.</p></div><button class="button" data-page="form">${icon("plus", 16)} Buat pengaduan</button></div>
    <div class="grid stats">${metric("Total laporan", counts.total, "semua aspirasi", "reports")}${metric("Menunggu", counts.waiting, "dalam antrean", "history")}${metric("Diproses", counts.progress, "sedang ditangani", "spark")}${metric("Selesai", counts.done, "sudah ditangani", "check")}</div>
    <div class="grid history-layout">${reportList(mine, selectedItem && selectedItem.id, false)}${detailPanel(selectedItem, false)}</div>`;
}

function renderAdmin(filtered, selectedItem) {
  const counts = {
    total: aspirations.length,
    waiting: aspirations.filter(item => item.status === "menunggu").length,
    progress: aspirations.filter(item => item.status === "diproses").length,
    done: aspirations.filter(item => item.status === "selesai").length
  };
  return `<div class="intro-row"><div><div class="eyebrow">Ringkasan sekolah</div><h1 class="page-heading">Kelola aspirasi siswa</h1><p class="page-description">Tinjau laporan, perbarui status, dan sampaikan progres penanganan.</p></div><div class="button-secondary">${icon("calendar", 15)} Semua waktu</div></div>
    <div class="grid stats">${metric("Total aspirasi", counts.total, "semua laporan", "reports")}${metric("Menunggu", counts.waiting, "perlu ditinjau", "history")}${metric("Diproses", counts.progress, "sedang ditangani", "spark")}${metric("Selesai", counts.done, "sudah ditangani", "check")}</div>
    <div class="grid admin-layout">${reportList(filtered, selectedItem && selectedItem.id, true)}${detailPanel(selectedItem, true)}</div>`;
}

function render() {
  const isAdmin = IS_ADMIN_PAGE;
  const mine = aspirations.filter(item => item.student === STUDENT_NAME).sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
  const filtered = aspirations.filter(item => `${item.id} ${item.title} ${item.student} ${item.category}`.toLowerCase().includes(adminSearch.toLowerCase()) && (adminStatus === "semua" || item.status === adminStatus)).sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
  const displayItems = isAdmin ? filtered : mine;
  const selectedItem = displayItems.find(item => item.id === selectedId) || displayItems[0] || null;
  if (selectedItem && !selectedId) selectedId = selectedItem.id;
  const title = isAdmin ? "Kelola aspirasi" : studentPage === "form" ? "Buat pengaduan" : "Riwayat aspirasi";
  const links = isAdmin ? navigationButton("admin", "Daftar aspirasi", "reports", true)
    : navigationButton("form", "Buat pengaduan", "plus", studentPage === "form") + navigationButton("history", "Riwayat saya", "history", studentPage === "history");
  const page = isAdmin ? renderAdmin(filtered, selectedItem) : studentPage === "form" ? renderForm() : renderHistory(mine, selectedItem);
  const shellClasses = `app-shell${sidebarCollapsed ? " sidebar-collapsed" : ""}${mobileSidebarOpen ? " sidebar-open" : ""}`;
  app.innerHTML = `<div class="${shellClasses}"><button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Tutup navigasi"></button>${sidebar(isAdmin)}<main class="main">${header(isAdmin, title)}<div class="content"><nav class="mobile-nav" aria-label="Navigasi utama">${links}</nav>${page}<footer class="app-footer">© ${new Date().getFullYear()} Aspirasi Sekolah. Semua hak dilindungi.</footer></div></main>${profileDialog()}</div>`;
  if (CURRENT_USER.profileError) toast(CURRENT_USER.profileError, true);
  else if (CURRENT_USER.profileSuccess) toast(CURRENT_USER.profileSuccess);
}

function submitReport(form) {
  const createdAt = new Date().toISOString();
  const id = `ASP-${new Date().getFullYear()}-${String(Date.now()).slice(-6)}`;
  const item = {
    id, student: STUDENT_NAME, className: STUDENT_CLASS,
    title: form.get("title").trim(), category: form.get("category"),
    description: form.get("description").trim(), location: form.get("location").trim(),
    status: "menunggu", createdAt,
    history: [{ status: "menunggu", note: "Pengaduan diterima.", at: createdAt }],
    feedback: []
  };
  if (saveData([item, ...aspirations])) {
    selectedId = id;
    studentPage = "history";
    render();
    toast("Pengaduan berhasil dikirim.");
  }
}

function updateReport(id, nextStatus, feedbackText) {
  if (!STATUSES.includes(nextStatus)) {
    toast("Status yang dipilih tidak valid.", true);
    return;
  }
  const item = aspirations.find(aspiration => aspiration.id === id);
  if (!item) {
    toast("Aspirasi tidak ditemukan.", true);
    return;
  }
  const changedAt = new Date().toISOString();
  const updated = aspirations.map(aspiration => {
    if (aspiration.id !== id) return aspiration;
    const history = [...(aspiration.history || [])];
    const feedback = [...(aspiration.feedback || [])];
    if (nextStatus !== aspiration.status) history.push({ status: nextStatus, note: feedbackText || `Status diubah menjadi ${STATUS_LABELS[nextStatus]}.`, at: changedAt });
    else if (feedbackText) history.push({ status: nextStatus, note: feedbackText, at: changedAt });
    if (feedbackText) feedback.push({ message: feedbackText, at: changedAt });
    return { ...aspiration, status: nextStatus, history, feedback };
  });
  if (saveData(updated)) {
    render();
    toast("Pembaruan aspirasi berhasil disimpan.");
  }
}

app.addEventListener("click", event => {
  const sidebarToggle = event.target.closest("[data-sidebar-toggle]");
  if (sidebarToggle) {
    if (window.matchMedia("(max-width: 780px)").matches) {
      mobileSidebarOpen = !mobileSidebarOpen;
    } else {
      sidebarCollapsed = !sidebarCollapsed;
      try {
        localStorage.setItem("aspirasi-sidebar-collapsed", String(sidebarCollapsed));
      } catch (error) {
        console.error("Gagal menyimpan preferensi sidebar.", error);
      }
    }
    render();
    return;
  }
  if (event.target.closest("[data-sidebar-close]")) {
    mobileSidebarOpen = false;
    render();
    return;
  }
  if (event.target.closest("[data-profile-open]")) {
    document.getElementById("profile-dialog").showModal();
    return;
  }
  if (event.target.closest("[data-profile-close]")) {
    document.getElementById("profile-dialog").close();
    return;
  }
  if (event.target.id === "profile-dialog") {
    event.target.close();
    return;
  }
  const pageButton = event.target.closest("[data-page]");
  if (pageButton) {
    const page = pageButton.dataset.page;
    studentPage = page;
    selectedId = null;
    render();
    return;
  }
  const reportButton = event.target.closest("[data-report]");
  if (reportButton) {
    selectedId = reportButton.dataset.report;
    render();
  }
});

app.addEventListener("change", event => {
  if (event.target.id === "admin-status") {
    adminStatus = event.target.value;
    selectedId = null;
    render();
  }
});

app.addEventListener("input", event => {
  if (event.target.id === "profile-image") {
    const error = app.querySelector(".profile-form-error");
    const file = event.target.files && event.target.files[0];
    if (file && file.size > 2 * 1024 * 1024) {
      event.target.value = "";
      error.textContent = "Ukuran foto maksimal 2 MB.";
      return;
    }
    error.textContent = "";
    return;
  }
  if (event.target.id === "admin-search") {
    const start = event.target.selectionStart;
    adminSearch = event.target.value;
    render();
    const search = document.getElementById("admin-search");
    search.focus();
    search.setSelectionRange(start, start);
  }
});

app.addEventListener("submit", event => {
  if (event.target.id === "aspiration-form") {
    event.preventDefault();
    submitReport(new FormData(event.target));
  } else if (event.target.id === "admin-update") {
    event.preventDefault();
    const form = new FormData(event.target);
    const selected = app.querySelector("[data-report].selected");
    const itemId = selected ? selected.dataset.report : selectedId;
    updateReport(itemId, form.get("status"), form.get("feedback").trim());
  }
});

render();
