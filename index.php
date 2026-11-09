<?php
declare(strict_types=1);

$pageTitle = 'Aspirasi Sekolah — Pengaduan Sarana';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f7f4">
  <meta name="description" content="Sampaikan aspirasi dan pantau perbaikan sarana sekolah.">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{font-family:"DM Sans",sans-serif;color:#17231e;background:#f5f7f4;font-synthesis:none;text-rendering:optimizeLegibility}
    *{box-sizing:border-box}body{margin:0;min-width:320px}button,input,select,textarea{font:inherit}button{cursor:pointer}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
    .app-shell{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:252px;padding:27px 19px;background:#142b25;color:#e8f0eb;display:flex;flex-direction:column;z-index:5}
    .brand{display:flex;align-items:center;gap:12px;padding:0 6px}.brand-mark{width:43px;height:43px;border-radius:14px;background:#c9f36b;color:#183322;display:grid;place-items:center}
    .brand-name,.brand-tag{display:block}.brand-name{font-family:Manrope,sans-serif;font-size:15px;font-weight:800;letter-spacing:-.3px}.brand-tag{font-size:11px;color:#9eb3a7;margin-top:3px}
    .side-label{margin:39px 9px 10px;color:#82978c;font-size:10px;font-weight:700;letter-spacing:1.3px;text-transform:uppercase}
    .nav-list{display:grid;gap:5px}.nav-button{display:flex;align-items:center;gap:12px;width:100%;padding:12px 13px;border:0;border-radius:12px;background:transparent;color:#a8bbb0;text-align:left;font-size:13px;font-weight:600;transition:.18s}
    .nav-button:hover{background:#203b32;color:#fff}.nav-button.active{background:#c9f36b;color:#1b3325}.nav-button svg{width:18px;height:18px;flex:none}
    .side-note{margin-top:auto;border:1px solid #335046;background:#1a352c;border-radius:16px;padding:15px}.side-note-icon{color:#c9f36b}.side-note strong{display:block;margin:10px 0 5px;font-size:13px}.side-note p{margin:0;color:#a9bbb0;font-size:11px;line-height:1.65}
    .side-foot{font-size:10px;color:#789086;padding:17px 5px 0}.main{margin-left:252px;min-height:100vh}.topbar{height:78px;background:rgba(255,255,255,.82);border-bottom:1px solid #e8ece8;display:flex;align-items:center;justify-content:space-between;padding:0 43px;position:sticky;top:0;z-index:4;backdrop-filter:blur(16px)}
    .crumb{color:#819087;font-size:11px}.top-title{font-family:Manrope,sans-serif;font-size:17px;font-weight:800;letter-spacing:-.5px;margin-top:3px}.top-actions{display:flex;align-items:center;gap:16px}
    .role-select{border:1px solid #e3e9e3;background:#fff;border-radius:10px;padding:9px 30px 9px 12px;color:#48574e;font-size:12px;outline:none}
    .profile{display:flex;align-items:center;gap:10px}.profile-copy{text-align:right}.profile-name{font-size:12px;font-weight:700}.profile-role{margin-top:3px;font-size:10px;color:#8a978f}.avatar{width:37px;height:37px;border-radius:13px;background:#e8efdf;color:#3e6532;display:grid;place-items:center;font-size:12px;font-weight:800}
    .content{max-width:1450px;padding:34px 43px 54px;margin:auto}.mobile-nav{display:none}.eyebrow{color:#648440;font-size:11px;font-weight:700;letter-spacing:.3px}.page-heading{font-family:Manrope,sans-serif;font-size:29px;letter-spacing:-1.1px;line-height:1.2;margin:8px 0 8px;font-weight:800;color:#1a2a22}.page-description{color:#849088;font-size:13px;line-height:1.65;margin:0}
    .intro-row{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:25px}.primary-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:11px;background:#193b2e;color:#f4f8ef;padding:12px 17px;font-size:12px;font-weight:700;transition:.18s;box-shadow:0 5px 12px #17372b1c}
    .primary-button:hover{background:#27543d;transform:translateY(-1px)}.secondary-button{display:inline-flex;align-items:center;gap:8px;border:1px solid #e4e9e3;background:#fff;color:#435249;border-radius:10px;padding:10px 13px;font-size:12px;font-weight:700}
    .hero{position:relative;overflow:hidden;border-radius:20px;padding:27px 30px;background:linear-gradient(112deg,#183a2e 0%,#255641 100%);color:#fff;margin-bottom:23px;min-height:178px;display:flex;align-items:center;justify-content:space-between}
    .hero:after{content:"";position:absolute;width:270px;height:270px;border:1px solid #ffffff19;border-radius:50%;right:70px;top:-160px;box-shadow:0 0 0 32px #ffffff08,0 0 0 68px #ffffff06}
    .hero-copy{position:relative;z-index:1;max-width:570px}.hero-kicker{display:flex;align-items:center;gap:7px;color:#d0f18a;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase}
    .hero h2{font-family:Manrope,sans-serif;font-size:24px;line-height:1.3;letter-spacing:-.7px;margin:12px 0 7px}.hero p{color:#c0d3c7;font-size:12px;line-height:1.7;max-width:490px;margin:0}
    .hero-art{position:relative;z-index:1;width:104px;height:104px;margin-right:45px;border:1px solid #c9f36b55;border-radius:50%;display:grid;place-items:center;color:#c9f36b;background:#ffffff09}.hero-art svg{width:48px;height:48px}
    .grid{display:grid;gap:16px}.form-layout{grid-template-columns:minmax(0,1.55fr) minmax(250px,.72fr);align-items:start}.panel{background:#fff;border:1px solid #e9ede8;border-radius:17px;box-shadow:0 5px 20px #26392b08}.form-panel{padding:24px}.panel-title{font-family:Manrope,sans-serif;font-size:15px;font-weight:800;letter-spacing:-.3px;margin:0;color:#25342b}.panel-subtitle{color:#929d95;font-size:11px;margin:5px 0 20px;line-height:1.6}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:17px}.field{display:block}.field.full{grid-column:1/-1}.field-label{display:block;font-size:11px;font-weight:700;color:#46544a;margin-bottom:8px}.required{color:#df6c55}
    .control{width:100%;border:1px solid #e4e9e3;background:#fbfcfa;border-radius:10px;padding:12px 13px;color:#27372d;font-size:12px;outline:none;transition:.18s}.control::placeholder{color:#aab3ac}.control:focus{border-color:#77975a;box-shadow:0 0 0 3px #78975a1d;background:#fff}.control.textarea{resize:vertical;min-height:119px;line-height:1.65}
    .hint{display:block;margin-top:6px;color:#99a39b;font-size:10px}.form-footer{border-top:1px solid #edf0ec;margin-top:19px;padding-top:17px;display:flex;justify-content:space-between;align-items:center;gap:10px}.form-footer p{margin:0;color:#929d95;font-size:10px}
    .guide-card{padding:21px;background:#fff;border:1px solid #e9ede8;border-radius:17px}.guide-card.dark{background:#eaf1e4;border-color:#eaf1e4}.guide-heading{font-family:Manrope,sans-serif;font-size:13px;font-weight:800;margin:0 0 16px}.steps{display:grid;gap:15px}.step{display:flex;gap:11px;align-items:flex-start}.step-number{width:25px;height:25px;border-radius:9px;background:#fff;color:#54733c;display:grid;place-items:center;font-size:10px;font-weight:800;flex:none}.step strong{font-size:11px;display:block;margin:2px 0 4px}.step p{font-size:10px;line-height:1.6;color:#78877b;margin:0}.tips{padding:18px 20px}.tip{display:flex;gap:8px;color:#718075;font-size:10px;margin-top:10px;line-height:1.5}.tip span{color:#72984c;font-weight:800}
    .stats{grid-template-columns:repeat(4,minmax(0,1fr));margin:22px 0}.stat-card{padding:17px 18px;display:flex;align-items:center;gap:13px}.stat-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;flex:none}.stat-icon svg{width:18px;height:18px}.stat-label{font-size:10px;color:#8c9890}.stat-value{font-family:Manrope,sans-serif;font-size:21px;font-weight:800;letter-spacing:-.6px;margin-top:3px}
    .history-layout,.admin-layout{grid-template-columns:minmax(280px,.88fr) minmax(0,1.12fr);align-items:start}.list-panel{overflow:hidden}.list-head{padding:18px 19px;border-bottom:1px solid #edf0ec;display:flex;align-items:center;justify-content:space-between}.list-head h3{margin:0;font:800 13px Manrope,sans-serif}.list-count{font-size:10px;color:#929d95}.report-list{max-height:640px;overflow:auto}.report-row{width:100%;display:block;border:0;border-bottom:1px solid #f0f2ef;padding:16px 18px;background:#fff;text-align:left;transition:.15s}.report-row:hover{background:#f8faf6}.report-row.selected{background:#f0f5eb;box-shadow:inset 3px 0 #91b662}.report-top{display:flex;align-items:center;justify-content:space-between;gap:7px}.report-id{font-size:9px;color:#9aa49c;font-weight:700}.report-title{font-size:12px;font-weight:700;color:#334138;margin:9px 0 5px}.report-meta{display:flex;align-items:center;gap:7px;color:#929d95;font-size:10px}.report-meta svg{width:12px;height:12px}
    .badge{display:inline-flex;align-items:center;gap:5px;border-radius:99px;padding:5px 8px;font-size:9px;font-weight:700;white-space:nowrap}.badge-dot{width:5px;height:5px;border-radius:50%;background:currentColor}.badge.menunggu{color:#a77822;background:#fbf2da}.badge.diproses{color:#4975a3;background:#e9f1fb}.badge.selesai{color:#43825c;background:#e8f4eb}.badge.ditolak{color:#b15c54;background:#faecea}
    .detail{padding:22px}.detail-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}.detail-id{font-size:9px;font-weight:700;color:#9aa49c}.detail-title{font:800 17px/1.35 Manrope,sans-serif;letter-spacing:-.4px;margin:6px 0 0;color:#25342b}.detail-description{font-size:11px;line-height:1.8;color:#738077;margin:16px 0}.detail-info{display:grid;grid-template-columns:1fr 1fr;gap:10px;background:#f7f9f6;border-radius:12px;padding:13px}.info-label{font-size:9px;color:#9aa49c;display:block}.info-value{font-size:10px;color:#536157;font-weight:700;display:block;margin-top:5px}.section-divider{border-top:1px solid #edf0ec;margin-top:19px;padding-top:17px}.section-heading{font:800 12px Manrope,sans-serif;margin:0 0 13px}.timeline{display:grid;gap:13px}.timeline-item{display:flex;gap:10px}.timeline-dot{width:8px;height:8px;border-radius:50%;background:#90ad70;margin:4px 1px 0;box-shadow:0 0 0 4px #eff4e9;flex:none}.timeline-content{flex:1}.timeline-head{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.timeline time{font-size:9px;color:#9aa49c}.timeline-note{font-size:10px;line-height:1.6;color:#78847b;margin:6px 0 0}.feedback-item{background:#f0f5eb;padding:12px;border-radius:11px;margin-top:9px}.feedback-item p{font-size:10px;line-height:1.65;color:#526845;margin:0}.feedback-item time{display:block;color:#809272;font-size:9px;margin-top:7px}
    .admin-search-row{padding:14px 17px;border-bottom:1px solid #edf0ec;display:grid;grid-template-columns:1fr 128px;gap:8px}.search-wrap{position:relative}.search-wrap svg{position:absolute;left:11px;top:11px;width:15px;height:15px;color:#99a49b}.search-control{padding-left:33px}.empty-state{text-align:center;padding:35px 20px;color:#9aa49c;font-size:11px}.admin-update{display:grid;gap:13px}.student-chip{display:flex;align-items:center;gap:10px;margin-top:15px;padding:11px;border-radius:11px;background:#f7f9f6}.student-chip .avatar{width:33px;height:33px;border-radius:11px}.student-chip strong{font-size:10px}.student-chip span{display:block;font-size:9px;color:#919c94;margin-top:3px}
    .toast-region{position:fixed;right:22px;bottom:22px;z-index:20;display:grid;gap:8px}.toast{padding:12px 16px;border-radius:11px;background:#183b2e;color:#fff;font-size:11px;box-shadow:0 10px 28px #172c2240;animation:toast-in .2s ease-out}.toast.error{background:#a8463a}@keyframes toast-in{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
    @media(max-width:1050px){.sidebar{width:220px}.main{margin-left:220px}.topbar{padding:0 28px}.content{padding:28px}.form-layout{grid-template-columns:minmax(0,1.3fr) minmax(220px,.7fr)}.history-layout,.admin-layout{grid-template-columns:minmax(250px,.85fr) minmax(0,1.15fr)}}
    @media(max-width:780px){.sidebar{display:none}.main{margin-left:0}.topbar{height:68px;padding:0 19px}.content{padding:24px 18px 40px}.mobile-nav{display:flex;gap:7px;overflow:auto;margin:-5px 0 20px;padding-bottom:3px}.mobile-nav .nav-button{width:auto;white-space:nowrap;background:#fff;border:1px solid #e8ece7;color:#69766d;padding:9px 12px}.mobile-nav .nav-button.active{background:#193b2e;color:#fff;border-color:#193b2e}.intro-row{align-items:flex-start}.form-layout,.history-layout,.admin-layout{grid-template-columns:1fr}.guide-card{display:none}.hero-art{margin-right:8px}.stats{gap:9px}.stat-card{padding:13px 10px;gap:8px}.stat-icon{width:32px;height:32px}.stat-label{font-size:9px}.stat-value{font-size:18px}}
    @media(max-width:520px){.topbar{padding:0 14px}.top-title{font-size:15px}.crumb{font-size:10px}.profile-copy{display:none}.top-actions{gap:9px}.role-select{padding:8px 24px 8px 9px;font-size:11px}.content{padding:20px 14px 34px}.page-heading{font-size:25px}.page-description{font-size:12px}.intro-row{display:block}.intro-row>.primary-button{margin-top:15px}.hero{padding:23px 20px;min-height:165px}.hero h2{font-size:20px}.hero p{font-size:11px}.hero-art{width:60px;height:60px;margin-right:0;flex:none}.hero-art svg{width:30px}.form-panel{padding:19px 16px}.form-grid{grid-template-columns:1fr;gap:14px}.field.full{grid-column:auto}.form-footer{align-items:flex-start;flex-direction:column}.form-footer .primary-button{width:100%}.stats{grid-template-columns:1fr 1fr}.stat-card{padding:13px}.detail{padding:18px}.admin-search-row{grid-template-columns:1fr}.detail-info{gap:7px}.toast-region{left:14px;right:14px;bottom:14px}.toast{text-align:center}}
  </style>
</head>
<body>
  <div id="root"></div>
  <script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
  <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
  <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
  <script type="text/babel">
    const { useEffect, useMemo, useState } = React;
    const STORAGE_KEY = "aspirasi-sekolah-prototype-v1";
    const STUDENT_NAME = "Nadia Putri";
    const STUDENT_CLASS = "XII RPL 1";
    const CATEGORIES = ["Bangunan dan ruangan", "Meja dan kursi", "Kebersihan", "Listrik", "Air dan sanitasi", "Lainnya"];
    const STATUSES = ["menunggu", "diproses", "selesai", "ditolak"];
    const STATUS_LABELS = { menunggu: "Menunggu", diproses: "Diproses", selesai: "Selesai", ditolak: "Ditolak" };

    function makeSeedData() {
      const now = Date.now();
      return [
        { id:"ASP-2026-001", student:"Nadia Putri", className:"XII RPL 1", category:"Meja dan kursi", title:"Kursi di lab komputer rusak", description:"Beberapa kursi di baris belakang lab komputer kakinya goyah sehingga kurang aman digunakan.", location:"Lab Komputer", status:"diproses", createdAt:new Date(now-86400000*2).toISOString(), history:[{status:"menunggu",note:"Pengaduan diterima.",at:new Date(now-86400000*2).toISOString()},{status:"diproses",note:"Petugas sarana sedang memeriksa kursi yang dilaporkan.",at:new Date(now-86400000).toISOString()}], feedback:[{message:"Petugas sarana sedang memeriksa kursi yang dilaporkan.",at:new Date(now-86400000).toISOString()}] },
        { id:"ASP-2026-002", student:"Rizky Pratama", className:"XI DKV 2", category:"Kebersihan", title:"Tempat sampah dekat kantin penuh", description:"Tempat sampah di sisi timur kantin sering penuh sebelum jam pulang.", location:"Kantin sisi timur", status:"selesai", createdAt:new Date(now-86400000*5).toISOString(), history:[{status:"menunggu",note:"Pengaduan diterima.",at:new Date(now-86400000*5).toISOString()},{status:"selesai",note:"Tempat sampah sudah dikosongkan dan jadwal pengangkutan ditambah.",at:new Date(now-86400000*3).toISOString()}], feedback:[{message:"Tempat sampah sudah dikosongkan dan jadwal pengangkutan ditambah.",at:new Date(now-86400000*3).toISOString()}] },
        { id:"ASP-2026-003", student:"Nadia Putri", className:"XII RPL 1", category:"Listrik", title:"Lampu koridor mati", description:"Dua lampu di koridor lantai dua dekat ruang XII RPL mati.", location:"Koridor lantai 2", status:"menunggu", createdAt:new Date(now-3600000*4).toISOString(), history:[{status:"menunggu",note:"Pengaduan diterima.",at:new Date(now-3600000*4).toISOString()}], feedback:[] }
      ];
    }

    function readInitialData() {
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

    function Icon({ name, size=18 }) {
      const common = { width:size, height:size, viewBox:"0 0 24 24", fill:"none", stroke:"currentColor", strokeWidth:"1.8", strokeLinecap:"round", strokeLinejoin:"round", "aria-hidden":true };
      const paths = {
        school:<><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-6h6v6M9 10h.01M15 10h.01"/></>,
        plus:<><path d="M12 5v14M5 12h14"/></>,
        history:<><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2M3 12a9 9 0 0 1 2.6-6.4L8 8"/></>,
        reports:<><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v6h5M9 14h6M9 18h6"/></>,
        check:<><path d="m5 12 4 4L19 6"/></>,
        search:<><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></>,
        pin:<><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></>,
        calendar:<><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></>,
        arrow:<><path d="M5 12h14M13 6l6 6-6 6"/></>,
        spark:<><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3ZM19 16l1 2.5 2.5 1-2.5 1L19 23l-1-2.5-2.5-1 2.5-1L19 16Z"/></>,
        message:<><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></>
      };
      return <svg {...common}>{paths[name] || paths.reports}</svg>;
    }

    function formatDate(value, withTime=false) {
      return new Intl.DateTimeFormat("id-ID", withTime
        ? { day:"numeric", month:"short", year:"numeric", hour:"2-digit", minute:"2-digit" }
        : { day:"numeric", month:"short", year:"numeric" }).format(new Date(value));
    }

    function Badge({ status }) {
      return <span className={`badge ${status}`}><span className="badge-dot" />{STATUS_LABELS[status] || status}</span>;
    }

    function Toast({ toast }) {
      if (!toast) return null;
      return <div className={`toast${toast.error ? " error" : ""}`} role="status">{toast.message}</div>;
    }

    function Metric({ title, value, note, icon, tone }) {
      return <div className="panel stat-card"><span className="stat-icon" style={{ background:tone+"18", color:tone }}><Icon name={icon}/></span><span><span className="stat-label">{title} · {note}</span><span className="stat-value">{value}</span></span></div>;
    }

    function Timeline({ entries, currentStatus }) {
      if (!entries || entries.length === 0) return <p className="page-description">Belum ada riwayat pembaruan.</p>;
      return <div className="timeline">{[...entries].sort((a,b)=>new Date(b.at)-new Date(a.at)).map((entry,index)=><div className="timeline-item" key={`${entry.at}-${index}`}><span className="timeline-dot"/><div className="timeline-content"><div className="timeline-head"><Badge status={entry.status}/><time>{formatDate(entry.at,true)}</time></div><p className="timeline-note">{entry.note || "Status diperbarui."}</p></div></div>)}</div>;
    }

    function DetailPanel({ item, admin, onUpdate }) {
      const [status, setStatus] = useState(item.status);
      const [feedback, setFeedback] = useState("");
      useEffect(()=>{setStatus(item.status);setFeedback("");},[item.id,item.status]);
      function submit(event) {
        event.preventDefault();
        onUpdate(item.id,status,feedback.trim());
        setFeedback("");
      }
      return <article className="panel detail">
        <div className="detail-top"><div><div className="detail-id">{item.id} · Dikirim {formatDate(item.createdAt)}</div><h3 className="detail-title">{item.title}</h3></div><Badge status={item.status}/></div>
        {admin && <div className="student-chip"><span className="avatar">{item.student.split(" ").map(part=>part[0]).slice(0,2).join("").toUpperCase()}</span><div><strong>{item.student}</strong><span>{item.className || "Siswa"} · {item.category}</span></div></div>}
        <p className="detail-description">{item.description}</p>
        <div className="detail-info"><div><span className="info-label">{admin ? "Lokasi sarana" : "Kategori"}</span><span className="info-value">{admin ? (item.location || "—") : item.category}</span></div><div><span className="info-label">{admin ? "Kategori" : "Lokasi"}</span><span className="info-value">{admin ? item.category : (item.location || "—")}</span></div></div>
        {!admin && <><div className="section-divider"><h4 className="section-heading">Perkembangan laporan</h4><Timeline entries={item.history} currentStatus={item.status}/></div><div className="section-divider"><h4 className="section-heading">Kabar dari sekolah</h4>{item.feedback?.length ? [...item.feedback].sort((a,b)=>new Date(b.at)-new Date(a.at)).map((entry,index)=><div className="feedback-item" key={`${entry.at}-${index}`}><p>{entry.message}</p><time>{formatDate(entry.at,true)}</time></div>) : <p className="timeline-note">Belum ada umpan balik. Silakan cek kembali nanti.</p>}</div></>}
        {admin && <><div className="section-divider"><h4 className="section-heading">Perbarui penanganan</h4><form className="admin-update" onSubmit={submit}><label className="field"><span className="field-label">Status penyelesaian</span><select className="control" value={status} onChange={event=>setStatus(event.target.value)}>{STATUSES.map(value=><option key={value} value={value}>{STATUS_LABELS[value]}</option>)}</select></label><label className="field"><span className="field-label">Umpan balik / catatan progres</span><textarea className="control textarea" rows="3" maxLength="1000" placeholder="Tulis kabar untuk siswa..." value={feedback} onChange={event=>setFeedback(event.target.value)}/></label><button className="primary-button" type="submit"><Icon name="check" size={16}/> Simpan pembaruan</button></form></div><div className="section-divider"><h4 className="section-heading">Riwayat tindakan</h4><Timeline entries={item.history} currentStatus={item.status}/></div></>}
      </article>;
    }

    function ReportList({ items, selectedId, onSelect, admin=false, header, search, onSearch, status, onStatus }) {
      return <div className="panel list-panel"><div className="list-head"><h3>{header}</h3><span className="list-count">{items.length} laporan</span></div>
        {admin && <div className="admin-search-row"><label className="search-wrap"><span className="sr-only">Cari laporan</span><Icon name="search" size={15}/><input className="control search-control" type="search" placeholder="Cari judul, siswa, kategori..." value={search} onChange={event=>onSearch(event.target.value)}/></label><select className="control" value={status} onChange={event=>onStatus(event.target.value)} aria-label="Filter status"><option value="semua">Semua status</option>{STATUSES.map(value=><option key={value} value={value}>{STATUS_LABELS[value]}</option>)}</select></div>}
        <div className="report-list">{items.length ? items.map(item=><button type="button" className={`report-row${item.id===selectedId?" selected":""}`} key={item.id} onClick={()=>onSelect(item.id)}><div className="report-top"><span className="report-id">{item.id} · {formatDate(item.createdAt)}</span><Badge status={item.status}/></div><p className="report-title">{item.title}</p><span className="report-meta">{admin ? item.student : <><Icon name="pin" size={12}/>{item.location || item.category}</>} · {admin ? item.category : item.category}</span></button>) : <div className="empty-state">Belum ada laporan yang cocok.</div>}</div>
      </div>;
    }

    function StudentForm({ onSubmit }) {
      const [form,setForm] = useState({title:"",category:"",location:"",description:""});
      function update(event) { setForm(current=>({...current,[event.target.name]:event.target.value})); }
      function submit(event) { event.preventDefault(); onSubmit(form); setForm({title:"",category:"",location:"",description:""}); }
      return <><div className="hero"><div className="hero-copy"><div className="hero-kicker"><Icon name="spark" size={14}/> Suara kamu berarti</div><h2>Ruang belajar nyaman,<br/>berawal dari satu laporan.</h2><p>Temukan sarana yang perlu diperbaiki? Ceritakan kepada kami. Setiap masukan akan diteruskan ke tim sekolah.</p></div><div className="hero-art"><Icon name="school" size={48}/></div></div>
        <div className="grid form-layout"><section className="panel form-panel"><h3 className="panel-title">Ceritakan kebutuhanmu</h3><p className="panel-subtitle">Lengkapi detail berikut supaya sekolah dapat menindaklanjuti laporan dengan tepat.</p><form onSubmit={submit}><div className="form-grid">
          <label className="field full"><span className="field-label">Judul pengaduan <span className="required">*</span></span><input className="control" name="title" required maxLength="150" placeholder="Contoh: Lampu kelas XII RPL mati" value={form.title} onChange={update}/></label>
          <label className="field"><span className="field-label">Kategori <span className="required">*</span></span><select className="control" name="category" required value={form.category} onChange={update}><option value="">Pilih kategori</option>{CATEGORIES.map(category=><option key={category}>{category}</option>)}</select></label>
          <label className="field"><span className="field-label">Lokasi sarana</span><input className="control" name="location" maxLength="150" placeholder="Contoh: Ruang XII RPL" value={form.location} onChange={update}/></label>
          <label className="field full"><span className="field-label">Uraian pengaduan <span className="required">*</span></span><textarea className="control textarea" name="description" required minLength="10" maxLength="2000" rows="5" placeholder="Jelaskan kondisi sarana, letak, dan dampaknya terhadap kegiatan belajar..." value={form.description} onChange={update}/><span className="hint">Minimal 10 karakter. Jangan lupa sertakan lokasi yang spesifik.</span></label>
        </div><div className="form-footer"><p><span className="required">*</span> Wajib diisi</p><button className="primary-button" type="submit">Kirim pengaduan <Icon name="arrow" size={15}/></button></div></form></section>
          <aside className="grid"><div className="guide-card dark"><h3 className="guide-heading">Alur pengaduan</h3><div className="steps"><div className="step"><span className="step-number">01</span><div><strong>Kirim aspirasi</strong><p>Laporanmu tercatat dan masuk antrean.</p></div></div><div className="step"><span className="step-number">02</span><div><strong>Ditinjau sekolah</strong><p>Tim sekolah memeriksa dan memberi kabar progres.</p></div></div><div className="step"><span className="step-number">03</span><div><strong>Pantau penyelesaian</strong><p>Cek perubahan status di menu Riwayat Saya.</p></div></div></div></div><div className="guide-card tips"><h3 className="guide-heading">Tips laporan yang baik</h3><div className="tip"><span>✓</span>Sebutkan lokasi sarana secara jelas.</div><div className="tip"><span>✓</span>Jelaskan kerusakan dan dampaknya.</div><div className="tip"><span>✓</span>Gunakan bahasa yang sopan.</div></div></aside></div>
      </>;
    }

    function App() {
      const [aspirations,setAspirations] = useState(readInitialData);
      const [role,setRole] = useState("siswa");
      const [studentPage,setStudentPage] = useState("form");
      const [selectedId,setSelectedId] = useState(null);
      const [adminSearch,setAdminSearch] = useState("");
      const [adminStatus,setAdminStatus] = useState("semua");
      const [toast,setToast] = useState(null);
      useEffect(()=>{ if(!toast) return undefined; const timer=window.setTimeout(()=>setToast(null),3400); return ()=>window.clearTimeout(timer); },[toast]);
      function notify(message,error=false) { setToast({message,error}); }
      function save(next) {
        try { localStorage.setItem(STORAGE_KEY,JSON.stringify(next)); setAspirations(next); return true; }
        catch(error) { console.error("Gagal menyimpan data aspirasi ke browser.",error); notify("Data gagal disimpan. Periksa pengaturan penyimpanan browser.",true); return false; }
      }
      const mine = useMemo(()=>aspirations.filter(item=>item.student===STUDENT_NAME).sort((a,b)=>new Date(b.createdAt)-new Date(a.createdAt)),[aspirations]);
      const filteredAdmin = useMemo(()=>aspirations.filter(item=>`${item.id} ${item.title} ${item.student} ${item.category}`.toLowerCase().includes(adminSearch.toLowerCase())&&(adminStatus==="semua"||item.status===adminStatus)).sort((a,b)=>new Date(b.createdAt)-new Date(a.createdAt)),[aspirations,adminSearch,adminStatus]);
      const displayItems = role==="admin" ? filteredAdmin : mine;
      const selectedItem = displayItems.find(item=>item.id===selectedId) || displayItems[0] || null;
      function submitReport(form) {
        const createdAt=new Date().toISOString();
        const id=`ASP-${new Date().getFullYear()}-${String(Date.now()).slice(-6)}`;
        const item={id,student:STUDENT_NAME,className:STUDENT_CLASS,title:form.title.trim(),category:form.category,description:form.description.trim(),location:form.location.trim(),status:"menunggu",createdAt,history:[{status:"menunggu",note:"Pengaduan diterima.",at:createdAt}],feedback:[]};
        if(save([item,...aspirations])) { setSelectedId(id);setStudentPage("history");notify("Pengaduan berhasil dikirim."); }
      }
      function updateReport(id,nextStatus,feedbackText) {
        if(!STATUSES.includes(nextStatus)) { notify("Status yang dipilih tidak valid.",true);return; }
        const item=aspirations.find(aspiration=>aspiration.id===id);
        if(!item) { notify("Aspirasi tidak ditemukan.",true);return; }
        const changedAt=new Date().toISOString();
        const updated=aspirations.map(aspiration=>{
          if(aspiration.id!==id)return aspiration;
          const history=[...(aspiration.history||[])];
          const feedback=[...(aspiration.feedback||[])];
          if(nextStatus!==aspiration.status)history.push({status:nextStatus,note:feedbackText||`Status diubah menjadi ${STATUS_LABELS[nextStatus]}.`,at:changedAt});
          else if(feedbackText)history.push({status:nextStatus,note:feedbackText,at:changedAt});
          if(feedbackText)feedback.push({message:feedbackText,at:changedAt});
          return {...aspiration,status:nextStatus,history,feedback};
        });
        if(save(updated))notify("Pembaruan aspirasi berhasil disimpan.");
      }
      function changeRole(value) { setRole(value);setSelectedId(null); }
      const counts={total:aspirations.length,waiting:aspirations.filter(item=>item.status==="menunggu").length,progress:aspirations.filter(item=>item.status==="diproses").length,done:aspirations.filter(item=>item.status==="selesai").length};
      const studentCounts={total:mine.length,waiting:mine.filter(item=>item.status==="menunggu").length,progress:mine.filter(item=>item.status==="diproses").length,done:mine.filter(item=>item.status==="selesai").length};
      const isAdmin=role==="admin";
      const title=isAdmin?"Kelola aspirasi":studentPage==="form"?"Buat pengaduan":"Riwayat aspirasi";
      function selectPage(page) { setStudentPage(page);setSelectedId(null); }
      function navButton(page,label,icon,active) { return <button type="button" className={`nav-button${active?" active":""}`} onClick={()=>selectPage(page)} key={page}><Icon name={icon}/>{label}</button>; }
      return <div className="app-shell">
        <aside className="sidebar"><div className="brand"><span className="brand-mark"><Icon name="school" size={22}/></span><span><span className="brand-name">Aspirasi Sekolah</span><span className="brand-tag">Peduli sarana, nyaman belajar</span></span></div>
          <div className="side-label">{isAdmin?"Menu admin":"Menu siswa"}</div><nav className="nav-list" aria-label="Navigasi utama">{isAdmin?navButton("admin","Daftar aspirasi","reports",true):<>{navButton("form","Buat pengaduan","plus",studentPage==="form")}{navButton("history","Riwayat saya","history",studentPage==="history")}</>}</nav>
          <div className="side-note"><span className="side-note-icon"><Icon name="message" size={17}/></span><strong>Ada yang perlu dibenahi?</strong><p>Masukanmu membantu sekolah menjadi tempat belajar yang lebih nyaman.</p></div><div className="side-foot">Prototype · Data tersimpan di browser ini</div>
        </aside>
        <main className="main"><header className="topbar"><div><div className="crumb">{isAdmin?"Ruang admin":"Ruang siswa"} <span aria-hidden="true">/</span> {title}</div><div className="top-title">{title}</div></div><div className="top-actions"><label><span className="sr-only">Mode tampilan</span><select className="role-select" value={role} onChange={event=>changeRole(event.target.value)}><option value="siswa">Mode siswa</option><option value="admin">Mode admin</option></select></label><div className="profile"><div className="profile-copy"><div className="profile-name">{isAdmin?"Admin Sekolah":STUDENT_NAME}</div><div className="profile-role">{isAdmin?"Administrator":`Siswa · ${STUDENT_CLASS}`}</div></div><span className="avatar">{isAdmin?"AS":"NP"}</span></div></div></header>
          <div className="content"><nav className="mobile-nav" aria-label="Navigasi utama">{isAdmin?navButton("admin","Daftar aspirasi","reports",true):<>{navButton("form","Buat pengaduan","plus",studentPage==="form")}{navButton("history","Riwayat saya","history",studentPage==="history")}</>}</nav>
            {!isAdmin&&studentPage==="form"&&<StudentForm onSubmit={submitReport}/>}
            {!isAdmin&&studentPage==="history"&&<><div className="intro-row"><div><div className="eyebrow">Semua laporanmu ada di sini</div><h1 className="page-heading">Riwayat aspirasi</h1><p className="page-description">Pantau progres dan kabar terbaru dari sekolah.</p></div><button className="primary-button" onClick={()=>selectPage("form")}><Icon name="plus" size={16}/> Buat pengaduan</button></div><div className="grid stats"><Metric title="Total laporan" value={studentCounts.total} note="semua aspirasi" icon="reports" tone="#739451"/><Metric title="Menunggu" value={studentCounts.waiting} note="dalam antrean" icon="history" tone="#c39b45"/><Metric title="Diproses" value={studentCounts.progress} note="sedang ditangani" icon="spark" tone="#5d87b4"/><Metric title="Selesai" value={studentCounts.done} note="sudah ditangani" icon="check" tone="#4d9469"/></div><div className="grid history-layout"><ReportList header="Daftar laporan" items={mine} selectedId={selectedItem?.id} onSelect={setSelectedId}/>{selectedItem?<DetailPanel item={selectedItem} admin={false}/>:<div className="panel empty-state">Belum ada laporan. Mulai dengan membuat pengaduan baru.</div>}</div></>}
            {isAdmin&&<><div className="intro-row"><div><div className="eyebrow">Ringkasan sekolah</div><h1 className="page-heading">Kelola aspirasi siswa</h1><p className="page-description">Tinjau laporan, perbarui status, dan sampaikan progres penanganan.</p></div><div className="secondary-button"><Icon name="calendar" size={15}/> Semua waktu</div></div><div className="grid stats"><Metric title="Total aspirasi" value={counts.total} note="semua laporan" icon="reports" tone="#739451"/><Metric title="Menunggu" value={counts.waiting} note="perlu ditinjau" icon="history" tone="#c39b45"/><Metric title="Diproses" value={counts.progress} note="sedang ditangani" icon="spark" tone="#5d87b4"/><Metric title="Selesai" value={counts.done} note="sudah ditangani" icon="check" tone="#4d9469"/></div><div className="grid admin-layout"><ReportList header="Semua pengaduan" items={filteredAdmin} selectedId={selectedItem?.id} onSelect={setSelectedId} admin search={adminSearch} onSearch={setAdminSearch} status={adminStatus} onStatus={setAdminStatus}/>{selectedItem?<DetailPanel key={selectedItem.id} item={selectedItem} admin onUpdate={updateReport}/>:<div className="panel empty-state">Tidak ada aspirasi yang cocok dengan filter.</div>}</div></>}
          </div>
        </main><div className="toast-region" aria-live="polite"><Toast toast={toast}/></div>
      </div>;
    }

    ReactDOM.createRoot(document.getElementById("root")).render(<App/>);
  </script>
</body>
</html>
