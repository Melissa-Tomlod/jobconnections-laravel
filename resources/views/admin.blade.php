<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — JobConnections</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --navy:#0d1b3e;--navy2:#0a1428;--navy3:#06101e;
  --blue:#1a56db;--blue-l:#4f83f7;--blue-d:#1240a8;
  --rose:#d64f6e;--rose-l:#f28ba0;
  --steel:#dfc28f;
  --green:#22c55e;--red:#ef4444;--amber:#f59e0b;
  --white:#fff;--muted:#8a95a3;
  --border:rgba(255,255,255,.08);--border2:rgba(26,86,219,.2);
  --card:rgba(255,255,255,.03);--card2:rgba(26,86,219,.06);
  --sidebar-w:240px;
}
html,body{height:100%;background:var(--navy3);color:var(--white);font-family:'DM Sans',sans-serif;overflow-x:hidden}
button{-webkit-tap-highlight-color:transparent;cursor:pointer;font-family:inherit}
input,select,textarea{font-family:inherit;font-size:14px}

/* ── LOGIN ── */
#login-screen{position:fixed;inset:0;background:linear-gradient(145deg,#04091a,#0d1b3e 50%,#04091a);display:flex;align-items:center;justify-content:center;z-index:9999}
#login-screen.hidden{display:none}
.login-box{width:min(400px,calc(100vw - 32px));background:rgba(255,255,255,.04);border:1px solid var(--border2);border-radius:20px;padding:40px;-webkit-backdrop-filter:blur(20px);backdrop-filter:blur(20px);text-align:center;animation:fadeUp .5s ease both}
.login-logo{font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--white);margin-bottom:4px}
.login-sub{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--steel);margin-bottom:32px}
.login-label{display:block;text-align:left;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px}
.login-input{width:100%;padding:11px 14px;background:rgba(255,255,255,.06);border:1.5px solid var(--border);border-radius:9px;color:var(--white);font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s;margin-bottom:16px}
.login-input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(26,86,219,.15)}
.login-input.er{border-color:var(--red);box-shadow:0 0 0 3px rgba(239,68,68,.12);animation:shakeX .35s ease}
.login-btn{width:100%;padding:12px;background:linear-gradient(135deg,var(--blue),var(--blue-d));color:#fff;font-weight:700;font-size:13px;letter-spacing:.08em;text-transform:uppercase;border:none;border-radius:9px;cursor:pointer;transition:filter .2s,transform .2s;margin-top:4px}
.login-btn:hover{filter:brightness(1.1);transform:translateY(-1px)}
.login-err{font-size:13px;color:var(--red);margin-top:12px;min-height:18px}
.login-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(26,86,219,.12);border:1px solid var(--border2);padding:4px 12px;border-radius:100px;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--blue-l);margin-bottom:24px}

/* ── LAYOUT ── */
#app{display:none;height:100vh;overflow:hidden}
#app.show{display:flex}
.sidebar{width:var(--sidebar-w);background:rgba(255,255,255,.02);border-right:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;overflow-y:auto}
.main{flex:1;display:flex;flex-direction:column;overflow:hidden}
.topbar{height:56px;background:rgba(255,255,255,.02);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 24px;flex-shrink:0}
.content{flex:1;overflow-y:auto;padding:28px 28px}

/* ── SIDEBAR ── */
.sb-logo{padding:20px 18px 16px;border-bottom:1px solid var(--border)}
.sb-logo-name{font-family:'Playfair Display',serif;font-size:15px;font-weight:700;color:var(--white)}
.sb-logo-sub{font-size:9px;letter-spacing:.18em;text-transform:uppercase;color:var(--steel);margin-top:2px}
.sb-badge{display:inline-block;background:rgba(26,86,219,.2);color:var(--blue-l);font-size:9px;font-weight:700;letter-spacing:.1em;padding:2px 8px;border-radius:100px;margin-top:6px}
.sb-section{padding:16px 12px 8px;font-size:9px;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.sb-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:9px;cursor:pointer;transition:background .18s,color .18s;color:rgba(255,255,255,.55);font-size:13px;font-weight:500;margin:2px 6px;border:1px solid transparent}
.sb-item svg{flex-shrink:0;opacity:.6}
.sb-item:hover{background:rgba(255,255,255,.055);color:rgba(255,255,255,.9)}
.sb-item.active{background:rgba(26,86,219,.15);border-color:rgba(26,86,219,.25);color:var(--blue-l)}
.sb-item.active svg{opacity:1}
.sb-count{margin-left:auto;background:var(--blue);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:100px;min-width:20px;text-align:center}
.sb-count.red{background:var(--red)}
.sb-bottom{margin-top:auto;padding:16px;border-top:1px solid var(--border)}
.sb-user{display:flex;align-items:center;gap:10px}
.sb-avatar{width:32px;height:32px;background:linear-gradient(135deg,var(--blue),var(--rose));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0}
.sb-uname{font-size:12px;font-weight:600;color:var(--white)}
.sb-urole{font-size:10px;color:var(--muted)}
.logout-btn{margin-left:auto;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:var(--red);padding:5px 10px;border-radius:7px;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s}
.logout-btn:hover{background:rgba(239,68,68,.2)}

/* ── TOPBAR ── */
.tb-title{font-size:16px;font-weight:700;color:var(--white)}
.tb-right{display:flex;align-items:center;gap:12px}
.tb-storage{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--muted);background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:7px;padding:4px 10px}
.tb-storage-dot{width:6px;height:6px;border-radius:50%;background:var(--green);flex-shrink:0}
.tb-storage-dot.warn{background:var(--amber)}
.refresh-btn{background:rgba(26,86,219,.1);border:1px solid var(--border2);color:var(--blue-l);padding:6px 12px;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px}
.refresh-btn:hover{background:rgba(26,86,219,.2)}
.refresh-btn.spinning svg{animation:spin .7s linear infinite}

/* ── STATS GRID ── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:28px}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px 22px 20px;position:relative;overflow:hidden;transition:transform .3s var(--ease-out),box-shadow .3s ease,border-color .3s;display:flex;flex-direction:column;gap:0}
.stat-card:hover{transform:translateY(-3px);border-color:var(--border2);box-shadow:0 12px 32px rgba(0,0,0,.2)}
/* Glowing bottom accent line */
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;border-radius:0 0 16px 16px;opacity:.7}
.stat-card.blue::after{background:linear-gradient(90deg,var(--blue),var(--blue-l))}
.stat-card.rose::after{background:linear-gradient(90deg,var(--rose),var(--rose-l))}
.stat-card.green::after{background:linear-gradient(90deg,var(--blue-l),var(--blue))}
.stat-card.amber::after{background:linear-gradient(90deg,var(--steel),#c8963e)}
/* Top row: icon right, number left */
.stat-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px}
.stat-icon{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon.blue{background:rgba(26,86,219,.18)}
.stat-icon.rose{background:rgba(214,79,110,.18)}
.stat-icon.green{background:rgba(79,131,247,.15)}
.stat-icon.amber{background:rgba(223,194,143,.2)}
.stat-n{font-family:'Playfair Display',serif;font-size:38px;font-weight:900;line-height:1;color:var(--white);letter-spacing:-.5px}
.stat-l{font-size:12px;font-weight:600;color:var(--muted);letter-spacing:.04em;text-transform:uppercase}

/* ── SECTION HEADER ── */
.sec-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px}
.sec-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--white)}
.sec-sub{font-size:12px;color:var(--muted);margin-top:2px}

/* ── SEARCH & FILTER ── */
.filter-row{display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.search-wrap{flex:1;min-width:200px;position:relative}
.search-wrap svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);pointer-events:none;opacity:.45}
.search-inp{width:100%;padding:9px 12px 9px 36px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:9px;color:var(--white);font-size:13px;outline:none;transition:border-color .2s}
.search-inp:focus{border-color:var(--blue)}
.search-inp::placeholder{color:var(--muted)}
.filter-sel{padding:9px 36px 9px 12px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:9px;color:var(--white);font-size:13px;outline:none;cursor:pointer;min-width:130px}
.filter-sel:focus{border-color:var(--blue)}
.filter-sel option{background:var(--navy2);color:var(--white)}

/* ── TABLE ── */
.table-wrap{background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden}
.tbl{width:100%;border-collapse:collapse}
.tbl th{padding:11px 14px;text-align:left;font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);background:rgba(255,255,255,.02);border-bottom:1px solid var(--border)}
.tbl td{padding:12px 14px;font-size:13px;border-bottom:1px solid rgba(255,255,255,.04);vertical-align:middle}
.tbl tr:last-child td{border-bottom:none}
.tbl tr:hover td{background:rgba(255,255,255,.025)}
.tbl-empty{text-align:center;padding:48px 20px;color:var(--muted);font-size:14px}
.tbl-loading{text-align:center;padding:48px;color:var(--muted)}

/* ── BADGES ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:100px;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;white-space:nowrap}
.badge.pending{background:rgba(245,158,11,.15);color:var(--amber)}
.badge.resolved{background:rgba(34,197,94,.15);color:var(--green)}
.badge.received{background:rgba(26,86,219,.15);color:var(--blue-l)}
.badge.reviewed{background:rgba(159,122,234,.15);color:#c4b5fd}
.badge.hired{background:rgba(34,197,94,.15);color:var(--green)}
.badge.rejected{background:rgba(239,68,68,.15);color:var(--red)}
.badge.seeker{background:rgba(26,86,219,.1);color:var(--blue-l)}
.badge.employer{background:rgba(245,158,11,.1);color:var(--amber)}

/* ── ACTIONS ── */
.action-btn{padding:5px 10px;border-radius:6px;font-size:11px;font-weight:600;border:1px solid;cursor:pointer;transition:all .18s;display:inline-flex;align-items:center;gap:4px}
.action-btn.view{background:rgba(26,86,219,.1);border-color:rgba(26,86,219,.25);color:var(--blue-l)}
.action-btn.view:hover{background:rgba(26,86,219,.2)}
.action-btn.resolve{background:rgba(34,197,94,.1);border-color:rgba(34,197,94,.25);color:var(--green)}
.action-btn.resolve:hover{background:rgba(34,197,94,.2)}
.action-btn.reject{background:rgba(239,68,68,.1);border-color:rgba(239,68,68,.2);color:var(--red)}
.action-btn.reject:hover{background:rgba(239,68,68,.2)}
.action-btn.del{background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.18);color:var(--red)}
.action-btn.del:hover{background:rgba(239,68,68,.18)}
.actions-cell{display:flex;gap:6px;flex-wrap:wrap}

/* ── MODAL ── */
.modal-bg{position:fixed;inset:0;background:rgba(4,9,26,.88);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);z-index:5000;display:flex;align-items:center;justify-content:center;padding:20px;animation:fadeIn .2s ease}
.modal-bg.hidden{display:none}
.modal{background:var(--navy2);border:1px solid var(--border2);border-radius:18px;width:min(560px,calc(100vw - 32px));max-height:90vh;overflow-y:auto;animation:scaleIn .28s ease}
.modal::-webkit-scrollbar{width:4px}
.modal::-webkit-scrollbar-thumb{background:rgba(26,86,219,.3);border-radius:10px}
.modal-hdr{padding:22px 24px 0;display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
.modal-title{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--white)}
.modal-close{width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.08);border:none;color:var(--white);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;flex-shrink:0}
.modal-close:hover{background:rgba(255,255,255,.15);transform:rotate(90deg)}
.modal-body{padding:20px 24px 24px}
.modal-field{margin-bottom:16px}
.modal-label{font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.modal-val{font-size:14px;color:var(--white);line-height:1.6;word-break:break-word}
.modal-val.msg{background:rgba(255,255,255,.04);border-radius:8px;padding:10px 12px;font-size:13px;color:rgba(255,255,255,.75);font-style:italic}
.modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.modal-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px;padding-top:20px;border-top:1px solid var(--border)}
.modal-btn{padding:9px 18px;border-radius:8px;font-size:12px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;border:none;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:6px}
.modal-btn.primary{background:linear-gradient(135deg,var(--blue),var(--blue-d));color:#fff}
.modal-btn.primary:hover{filter:brightness(1.1)}
.modal-btn.success{background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.3);color:var(--green)}
.modal-btn.success:hover{background:rgba(34,197,94,.25)}
.modal-btn.danger{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:var(--red)}
.modal-btn.danger:hover{background:rgba(239,68,68,.22)}
.modal-btn.secondary{background:rgba(255,255,255,.06);border:1px solid var(--border);color:rgba(255,255,255,.7)}
.modal-btn.secondary:hover{background:rgba(255,255,255,.1)}
.modal-status-sel{padding:8px 36px 8px 12px;background:rgba(255,255,255,.06);border:1.5px solid var(--border);border-radius:8px;color:var(--white);font-size:13px;outline:none;width:100%;margin-bottom:8px}
.modal-status-sel option{background:var(--navy2)}

/* ── JOBS SECTION ── */
.job-card-overlay-btns{position:absolute;top:10px;right:10px;display:flex;gap:6px;opacity:0;transition:opacity .2s}
.job-card:hover .job-card-overlay-btns{opacity:1}
.jc-edit-btn{display:flex;align-items:center;gap:5px;padding:5px 10px;border-radius:7px;font-size:11px;font-weight:700;border:none;cursor:pointer;background:rgba(26,86,219,.85);color:#fff;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);transition:background .2s}
.jc-edit-btn:hover{background:var(--blue)}
.jc-btn-edit{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 12px;border-radius:8px;font-size:12px;font-weight:700;border:1.5px solid rgba(26,86,219,.35);background:rgba(26,86,219,.12);color:var(--blue-l);cursor:pointer;transition:all .2s;font-family:inherit}
.jc-btn-edit:hover{background:rgba(26,86,219,.25);border-color:var(--blue-l)}
.jc-btn-del{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;padding:9px 12px;border-radius:8px;font-size:12px;font-weight:700;border:1.5px solid rgba(239,68,68,.25);background:rgba(239,68,68,.08);color:var(--red);cursor:pointer;transition:all .2s;font-family:inherit}
.jc-btn-del:hover{background:rgba(239,68,68,.2);border-color:var(--red)}
.job-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.job-card{background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:border-color .3s,transform .3s}
.job-card:hover{border-color:var(--border2);transform:translateY(-3px)}
.job-card-img{height:130px;overflow:hidden;position:relative}
.job-card-img img{width:100%;height:100%;object-fit:cover}
.job-card-img-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(6,16,30,.7),transparent)}
.job-card-cat{position:absolute;top:10px;left:10px;background:var(--blue);color:#fff;font-size:9px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:3px 8px;border-radius:100px}
.job-card-body{padding:14px}
.job-card-title{font-family:'Playfair Display',serif;font-size:15px;font-weight:700;color:var(--white);margin-bottom:6px}
.job-card-meta{font-size:11px;color:var(--muted);margin-bottom:12px;display:flex;flex-direction:column;gap:3px}
.job-card-sal{font-size:12px;font-weight:700;color:var(--steel)}
.job-card-actions{display:flex;gap:8px}

/* ── JOB CARD BUTTONS ── */
.job-card-overlay-btns{position:absolute;top:10px;right:10px;display:flex;gap:6px;opacity:0;transition:opacity .2s}
.job-card:hover .job-card-overlay-btns{opacity:1}
.jc-edit-btn{display:none}
.jc-btn-edit,.jc-btn-del{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;border:1.5px solid;cursor:pointer;transition:all .2s;font-family:inherit}
.jc-btn-edit{background:rgba(26,86,219,.12);border-color:rgba(26,86,219,.3);color:var(--blue-l)}
.jc-btn-edit:hover{background:rgba(26,86,219,.25);transform:translateY(-1px)}
.jc-btn-del{background:rgba(239,68,68,.1);border-color:rgba(239,68,68,.25);color:var(--red)}
.jc-btn-del:hover{background:rgba(239,68,68,.22);transform:translateY(-1px)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-group{margin-bottom:0}
.form-group.full{grid-column:1/-1}
.form-label{display:block;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px}
.form-inp{width:100%;padding:10px 13px;background:rgba(255,255,255,.05);border:1.5px solid var(--border);border-radius:9px;color:var(--white);font-size:13px;outline:none;transition:border-color .2s,box-shadow .2s}
.form-inp:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(26,86,219,.1)}
.form-inp::placeholder{color:var(--muted)}
.form-inp.er{border-color:var(--red);box-shadow:0 0 0 3px rgba(239,68,68,.1)}
.form-inp option{background:var(--navy2)}
select.form-inp,select.filter-sel,select.modal-status-sel{-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a95a3' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6,9 12,15 18,9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px}
select.form-inp::-ms-expand,select.filter-sel::-ms-expand,select.modal-status-sel::-ms-expand{display:none}
.form-ta{resize:vertical;min-height:80px}
.req-star{color:var(--red);margin-left:2px}
.field-err{font-size:11px;color:var(--red);margin-top:4px}

/* ── ALERT ── */
.alert{padding:11px 14px;border-radius:9px;font-size:13px;font-weight:500;display:flex;align-items:flex-start;gap:9px;margin-bottom:14px;animation:fadeUp .25s ease}
.alert.err{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);color:#fca5a5}
.alert.ok{background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);color:#86efac}
.alert.info{background:rgba(26,86,219,.08);border:1px solid rgba(26,86,219,.2);color:var(--blue-l)}
.alert svg{flex-shrink:0;margin-top:1px}

/* ── TOAST ── */
.toast-wrap{position:fixed;bottom:24px;right:24px;z-index:9998;display:flex;flex-direction:column;gap:8px;pointer-events:none;max-width:min(340px,calc(100vw - 48px))}
.toast{background:var(--navy2);color:var(--white);padding:11px 16px;border-radius:11px;font-size:13px;border-left:4px solid var(--blue);box-shadow:0 8px 32px rgba(0,0,0,.4);pointer-events:all;display:flex;align-items:center;gap:10px;animation:toastIn .3s ease;cursor:pointer}
.toast.ok{border-left-color:var(--green)}.toast.err{border-left-color:var(--red)}.toast.warn{border-left-color:var(--amber)}

/* ── SPINNER ── */
.spn{width:18px;height:18px;border:2.5px solid rgba(255,255,255,.2);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;flex-shrink:0}
.spn.blue{border-color:rgba(26,86,219,.2);border-top-color:var(--blue)}

/* ── PAGINATION ── */
.pagination{display:flex;align-items:center;justify-content:space-between;margin-top:14px;flex-wrap:wrap;gap:10px}
.page-info{font-size:12px;color:var(--muted)}
.page-btns{display:flex;gap:6px}
.page-btn{padding:5px 12px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:7px;color:rgba(255,255,255,.6);font-size:12px;cursor:pointer;transition:all .18s}
.page-btn:hover{background:rgba(255,255,255,.1);color:var(--white)}
.page-btn.active{background:var(--blue);border-color:var(--blue);color:#fff}
.page-btn:disabled{opacity:.35;cursor:not-allowed}

/* ── SECTION VIEW ── */
.view{display:none}.view.active{display:block}


/* ── IMAGE PICKER ── */
.img-picker{border:1.5px dashed var(--border);border-radius:12px;overflow:hidden;transition:border-color .25s}
.img-picker:focus-within,.img-picker:hover{border-color:var(--blue-l)}
.img-tabs{display:flex;border-bottom:1px solid var(--border)}
.img-tab{flex:1;padding:9px;text-align:center;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;cursor:pointer;color:var(--muted);background:transparent;border:none;transition:all .2s;position:relative}
.img-tab.active{color:var(--blue-l);background:rgba(26,86,219,.08)}
.img-tab.active::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--blue-l)}
.img-tab-body{padding:14px}
.img-tab-body.hidden{display:none}
.img-drop{border:2px dashed rgba(26,86,219,.3);border-radius:10px;padding:28px 16px;text-align:center;cursor:pointer;transition:all .25s;position:relative;background:rgba(26,86,219,.03)}
.img-drop:hover,.img-drop.dragover{border-color:var(--blue-l);background:rgba(26,86,219,.08)}
.img-drop input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.img-drop-icon{color:var(--blue-l);margin-bottom:8px;display:flex;justify-content:center}
.img-drop-txt{font-size:13px;color:rgba(255,255,255,.6);margin-bottom:4px}
.img-drop-sub{font-size:11px;color:var(--muted)}
.img-preview{position:relative;border-radius:10px;overflow:hidden;margin-top:10px;display:none}
.img-preview.show{display:block;animation:fadeUp .3s ease}
.img-preview img{width:100%;height:140px;object-fit:cover;display:block;border-radius:10px}
.img-preview-remove{position:absolute;top:8px;right:8px;width:26px;height:26px;background:rgba(0,0,0,.65);border:none;border-radius:50%;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;transition:background .2s}
.img-preview-remove:hover{background:rgba(239,68,68,.8)}
.img-uploading{display:none;align-items:center;gap:8px;font-size:12px;color:var(--muted);margin-top:8px;justify-content:center}
.img-uploading.show{display:flex;animation:fadeUp .2s ease}

/* ── ANIMATIONS ── */
@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:none}}
@keyframes pulse-ring{0%{box-shadow:0 0 0 0 rgba(26,86,219,.4)}70%{box-shadow:0 0 0 8px rgba(26,86,219,0)}100%{box-shadow:0 0 0 0 rgba(26,86,219,0)}}
@keyframes rowIn{from{opacity:0;transform:translateX(-8px)}to{opacity:1;transform:none}}
@keyframes countUp{from{opacity:0;transform:translateY(6px) scale(.9)}to{opacity:1;transform:none}}
@keyframes glow{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.2)}50%{box-shadow:0 0 12px 3px rgba(34,197,94,.12)}}

.stat-n{animation:countUp .5s ease both}
.tbl tbody tr{animation:rowIn .3s ease both}
.tbl tbody tr:nth-child(1){animation-delay:.03s}
.tbl tbody tr:nth-child(2){animation-delay:.06s}
.tbl tbody tr:nth-child(3){animation-delay:.09s}
.tbl tbody tr:nth-child(4){animation-delay:.12s} 
.tbl tbody tr:nth-child(5){animation-delay:.15s}
.job-card{animation:fadeUp .4s ease both}
.job-card:nth-child(1){animation-delay:.05s}
.job-card:nth-child(2){animation-delay:.1s}
.job-card:nth-child(3){animation-delay:.15s}
.job-card:nth-child(4){animation-delay:.2s}

/* ── AUTO-REFRESH INDICATOR ── */
.auto-refresh{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--muted);background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:7px;padding:4px 10px}
.ar-dot{width:7px;height:7px;border-radius:50%;background:var(--green);flex-shrink:0;animation:glow 2s ease-in-out infinite}
.ar-countdown{font-family:'DM Mono',monospace;font-size:11px;color:var(--muted);min-width:20px}

/* ── NEW ITEM INDICATOR ── */
.new-dot{width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block;margin-right:4px;flex-shrink:0;animation:pulse-ring 1.5s ease-in-out infinite}
.row-new td{background:rgba(34,197,94,.04)!important}

/* ── MODAL ENTRANCE ── */
.modal-bg:not(.hidden) .modal{animation:scaleIn .28s cubic-bezier(.34,1.56,.64,1) both}


/* ── THEME MODES ── */
:root{--theme-transition:.25s ease}

/* Default (current dark blue) — already set in :root */

/* Dark mode */
[data-theme="dark"]{
  --navy:#0a0f1a;--navy2:#060c14;--navy3:#03070f;
  --border:rgba(255,255,255,.07);--border2:rgba(26,86,219,.18);
  --card:rgba(255,255,255,.025);--card2:rgba(26,86,219,.05);
  --white:#fff;--muted:#6b7585;
  --bg-body:#03070f;--bg-sidebar:rgba(255,255,255,.015);
  --bg-topbar:rgba(255,255,255,.015);
  --text-primary:#fff;--text-secondary:rgba(255,255,255,.55);
}

/* Light mode — soft grey-blue, modern admin feel */
[data-theme="light"]{
  --border:rgba(0,0,0,.09);--border2:rgba(26,86,219,.2);
  --card:rgba(255,255,255,.8);--muted:#64748b;
}
[data-theme="light"] body{background:#eef0f5;color:#1a2540}
[data-theme="light"] .content{background:#eef0f5}

/* Sidebar */
[data-theme="light"] .sidebar{background:#16253d;border-color:rgba(255,255,255,.07)}
[data-theme="light"] .sb-logo-name{color:#fff}
[data-theme="light"] .sb-logo-sub{color:#dfc28f}
[data-theme="light"] .sb-badge{background:rgba(223,194,143,.2);color:#dfc28f}
[data-theme="light"] .sb-section{color:rgba(255,255,255,.3);font-weight:700}
[data-theme="light"] .sb-item{color:rgba(255,255,255,.5)}
[data-theme="light"] .sb-item:hover{background:rgba(255,255,255,.08);color:rgba(255,255,255,.9)}
[data-theme="light"] .sb-item.active{background:rgba(79,131,247,.2);border-color:rgba(79,131,247,.35);color:#93c5fd}
[data-theme="light"] .sb-item svg{opacity:.55}
[data-theme="light"] .sb-item.active svg{opacity:1}
[data-theme="light"] .sb-count{background:#4f83f7}
[data-theme="light"] .sb-count.red{background:#f87171}
[data-theme="light"] .sb-bottom{border-color:rgba(255,255,255,.07)}
[data-theme="light"] .sb-uname{color:#fff}
[data-theme="light"] .sb-urole{color:rgba(255,255,255,.4)}
[data-theme="light"] .logout-btn{background:rgba(248,113,113,.12);border-color:rgba(248,113,113,.25);color:#fca5a5}
[data-theme="light"] .sb-avatar{background:linear-gradient(135deg,#4f83f7,#d64f6e)}

/* Topbar */
[data-theme="light"] .topbar{background:#fff;border-color:rgba(0,0,0,.07);box-shadow:0 1px 4px rgba(0,0,0,.06)}
[data-theme="light"] .tb-title{color:#1a2540;font-weight:700}
[data-theme="light"] .tb-storage{background:#f1f5f9;border-color:rgba(0,0,0,.08);color:#64748b}
[data-theme="light"] .refresh-btn{background:#f1f5f9;border-color:rgba(0,0,0,.08);color:#1a56db}
[data-theme="light"] .refresh-btn:hover{background:#e2e8f0}
[data-theme="light"] .theme-cycle-btn{background:#f1f5f9;border-color:rgba(0,0,0,.08);color:#64748b}
[data-theme="light"] .theme-cycle-btn:hover{background:#e2e8f0;color:#1a56db}

/* Stat cards — redesigned: gradient accent left border + subtle bg */
[data-theme="light"] .stat-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:16px;box-shadow:0 2px 14px rgba(0,0,0,.07);padding:22px 22px 20px}
[data-theme="light"] .stat-card::after{opacity:.85}
[data-theme="light"] .stat-icon.blue{background:#eff6ff}
[data-theme="light"] .stat-icon.rose{background:#fff1f3}
[data-theme="light"] .stat-icon.amber{background:#faf5eb}
[data-theme="light"] .stat-icon.green{background:#eff6ff}
[data-theme="light"] .stat-card.green::after{background:linear-gradient(90deg,#1a56db,#4f83f7)}
[data-theme="light"] .stat-card.amber::after{background:linear-gradient(90deg,#c8963e,#dfc28f)}
[data-theme="light"] .stat-n{color:#1a2540;font-size:38px}
[data-theme="light"] .stat-l{color:#64748b}

/* Table */
[data-theme="light"] .table-wrap{background:#fff;border-color:rgba(0,0,0,.07);box-shadow:0 2px 12px rgba(0,0,0,.05)}
[data-theme="light"] .tbl th{background:#f8fafc;color:#94a3b8;border-color:rgba(0,0,0,.06)}
[data-theme="light"] .tbl td{border-color:rgba(0,0,0,.05);color:#1a2540}
[data-theme="light"] .tbl tr:hover td{background:#f8fafc}
[data-theme="light"] .tbl-empty{color:#94a3b8}

/* Badges */
[data-theme="light"] .badge.pending{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
[data-theme="light"] .badge.resolved{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
[data-theme="light"] .badge.received{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe}
[data-theme="light"] .badge.reviewed{background:#ede9fe;color:#5b21b6;border:1px solid #ddd6fe}
[data-theme="light"] .badge.hired{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
[data-theme="light"] .badge.rejected{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
[data-theme="light"] .badge.seeker{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe}
[data-theme="light"] .badge.employer{background:#fef3c7;color:#92400e;border:1px solid #fde68a}

/* Alerts */
[data-theme="light"] .alert.err{background:#fef2f2;border-color:#fecaca;color:#991b1b}
[data-theme="light"] .alert.ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
[data-theme="light"] .alert.info{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}

/* Toast — always dark for readability */
[data-theme="light"] .toast{background:#1a2540;color:#fff}
[data-theme="light"] .toast.ok{border-left-color:#22c55e}
[data-theme="light"] .toast.err{border-left-color:#ef4444}
[data-theme="light"] .toast.warn{border-left-color:#f59e0b}

/* Search & filters */
[data-theme="light"] .search-inp{background:#fff;border-color:rgba(0,0,0,.1);color:#1a2540}
[data-theme="light"] .search-inp::placeholder{color:#94a3b8}
[data-theme="light"] .search-inp:focus{border-color:#1a56db;box-shadow:0 0 0 3px rgba(26,86,219,.08)}
[data-theme="light"] .filter-sel{background:#fff;border-color:rgba(0,0,0,.1);color:#1a2540}

/* Job cards */
[data-theme="light"] .job-card{background:#fff;border-color:rgba(0,0,0,.07);box-shadow:0 2px 12px rgba(0,0,0,.06)}
[data-theme="light"] .job-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.1);border-color:rgba(26,86,219,.2)}
[data-theme="light"] .job-card-title{color:#1a2540}
[data-theme="light"] .job-card-meta{color:#64748b}
[data-theme="light"] .job-card-sal{color:#1a56db;font-weight:700}

/* Section headers */
[data-theme="light"] .sec-title{color:#1a2540}
[data-theme="light"] .sec-sub{color:#94a3b8}
[data-theme="light"] .page-info{color:#94a3b8}
[data-theme="light"] .page-btn{background:#fff;border-color:rgba(0,0,0,.09);color:#64748b}
[data-theme="light"] .page-btn:hover{background:#f1f5f9;color:#1a2540}
[data-theme="light"] .page-btn.active{background:#1a56db;border-color:#1a56db;color:#fff}

/* Modals */
[data-theme="light"] .modal-bg{background:rgba(15,23,42,.55)}
[data-theme="light"] .modal{background:#fff;border-color:rgba(0,0,0,.1);box-shadow:0 24px 64px rgba(0,0,0,.18)}
[data-theme="light"] .modal-title{color:#1a2540}
[data-theme="light"] .modal-label{color:#94a3b8}
[data-theme="light"] .modal-val{color:#1a2540}
[data-theme="light"] .modal-val.msg{background:#f8fafc;color:#475569;border:1px solid rgba(0,0,0,.07)}
[data-theme="light"] .modal-close{background:#f1f5f9;color:#64748b}
[data-theme="light"] .modal-close:hover{background:#fee2e2;color:#dc2626}
[data-theme="light"] .modal-actions{border-color:rgba(0,0,0,.07)}
[data-theme="light"] .modal-btn.secondary{background:#f1f5f9;border-color:rgba(0,0,0,.09);color:#475569}
[data-theme="light"] .modal-status-sel{background:#fff;border-color:rgba(0,0,0,.1);color:#1a2540}
[data-theme="light"] .modal-status-sel option{background:#fff;color:#1a2540}
[data-theme="light"] .mobr{background:#f8fafc}

/* Forms */
[data-theme="light"] .form-label{color:#475569;font-weight:700}
[data-theme="light"] .form-inp{background:#fff;border-color:rgba(0,0,0,.1);color:#1a2540}
[data-theme="light"] .form-inp:focus{border-color:#1a56db;box-shadow:0 0 0 3px rgba(26,86,219,.08)}
[data-theme="light"] .form-inp::placeholder{color:#94a3b8}
[data-theme="light"] .form-inp option{background:#fff;color:#1a2540}
[data-theme="light"] .field-err{color:#dc2626}
[data-theme="light"] .req-star{color:#dc2626}

/* Image picker */
[data-theme="light"] .img-picker{border-color:rgba(0,0,0,.1);background:#fff}
[data-theme="light"] .img-tabs{border-color:rgba(0,0,0,.07)}
[data-theme="light"] .img-tab{color:#64748b;background:#f8fafc}
[data-theme="light"] .img-tab.active{color:#1a56db;background:#fff}
[data-theme="light"] .img-drop{background:#f8fafc;border-color:rgba(26,86,219,.2)}
[data-theme="light"] .img-drop:hover{background:#eff6ff;border-color:rgba(26,86,219,.35)}
[data-theme="light"] .img-drop-txt{color:#475569}
[data-theme="light"] .img-drop-sub{color:#94a3b8}

/* Login */
[data-theme="light"] #login-screen{background:linear-gradient(145deg,#cbd5e8,#eef0f5 50%,#cbd5e8)}
[data-theme="light"] .login-box{background:#fff;border-color:rgba(0,0,0,.1);box-shadow:0 24px 64px rgba(0,0,0,.12)}
[data-theme="light"] .login-logo{color:#1a2540}
[data-theme="light"] .login-sub{color:#64748b}
[data-theme="light"] .login-label{color:#64748b}
[data-theme="light"] .login-input{background:#f8fafc;border-color:rgba(0,0,0,.1);color:#1a2540}
[data-theme="light"] .login-input::placeholder{color:#94a3b8}
[data-theme="light"] .login-input:focus{border-color:#1a56db;background:#fff}
[data-theme="light"] .login-err{color:#dc2626}
[data-theme="light"] .login-badge{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}

/* Action buttons */
[data-theme="light"] .action-btn.view{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}
[data-theme="light"] .action-btn.view:hover{background:#dbeafe}
[data-theme="light"] .action-btn.resolve{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
[data-theme="light"] .action-btn.resolve:hover{background:#dcfce7}
[data-theme="light"] .action-btn.del{background:#fef2f2;border-color:#fecaca;color:#991b1b}
[data-theme="light"] .jc-btn-edit{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}
[data-theme="light"] .jc-btn-edit:hover{background:#dbeafe}
[data-theme="light"] .jc-btn-del{background:#fef2f2;border-color:#fecaca;color:#991b1b}
[data-theme="light"] .jc-btn-del:hover{background:#fee2e2}

[data-theme="light"] #job-stats-body td{color:#1a2540}
[data-theme="light"] .jobs-err{background:#fef2f2;border-color:#fecaca}

/* Dark mode overrides (stronger blacks) */
[data-theme="dark"] body{background:#03070f}
[data-theme="dark"] .sidebar{background:rgba(255,255,255,.015)}
[data-theme="dark"] .topbar{background:rgba(255,255,255,.015)}
[data-theme="dark"] .stat-card{background:rgba(255,255,255,.025)}
[data-theme="dark"] .table-wrap{background:rgba(255,255,255,.025)}
[data-theme="dark"] .job-card{background:rgba(255,255,255,.025)}
[data-theme="dark"] .modal{background:#060c14}
[data-theme="dark"] .content{background:#03070f}

/* Theme cycle button */
.theme-cycle-btn{width:36px;height:36px;border-radius:9px;border:1px solid var(--border);background:rgba(255,255,255,.05);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--muted);transition:background .2s,border-color .2s,color .2s;flex-shrink:0;position:relative;overflow:hidden}
.theme-cycle-btn:hover{background:rgba(26,86,219,.15);border-color:var(--border2);color:var(--blue-l)}
.theme-cycle-btn svg{position:absolute;transition:transform .35s cubic-bezier(.34,1.56,.64,1),opacity .25s ease}
.theme-cycle-btn svg.hide{transform:rotate(-90deg) scale(.5);opacity:0}
.theme-cycle-btn svg.show{transform:rotate(0deg) scale(1);opacity:1}
.theme-cycle-btn.spin svg.show{animation:iconSpin .4s cubic-bezier(.34,1.56,.64,1)}
@keyframes iconSpin{0%{transform:rotate(-120deg) scale(.4);opacity:0}100%{transform:rotate(0deg) scale(1);opacity:1}}
[data-theme="light"] .theme-cycle-btn{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.1);color:#64748b}
[data-theme="light"] .theme-cycle-btn:hover{background:rgba(26,86,219,.1);border-color:rgba(26,86,219,.3);color:#1a56db}
[data-theme="dark"] .theme-cycle-btn{background:rgba(255,255,255,.04);border-color:rgba(255,255,255,.07)}

/* ── KEYFRAMES ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes scaleIn{from{opacity:0;transform:scale(.93) translateY(8px)}to{opacity:1;transform:none}}
@keyframes toastIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:none}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes shakeX{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-5px)}40%,80%{transform:translateX(5px)}}

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .sidebar{width:200px}
}
@media(max-width:700px){
  #app{flex-direction:column}
  .sidebar{width:100%;height:auto;border-right:none;border-bottom:1px solid var(--border);flex-direction:row;overflow-x:auto}
  .sb-logo,.sb-section,.sb-bottom{display:none}
  .sb-item{padding:10px 12px;border-radius:8px;flex-direction:column;gap:3px;font-size:10px;min-width:60px;text-align:center}
  .sb-item svg{margin:0 auto}
  .sb-count{font-size:8px;padding:1px 5px}
  .content{padding:16px}
  .stats-grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .form-grid,.modal-grid{grid-template-columns:1fr}
  .topbar{padding:0 14px}
}
@media(max-width:480px){
  .stats-grid{grid-template-columns:1fr 1fr}
  .stat-n{font-size:24px}
  .job-cards{grid-template-columns:1fr}
  .filter-row{flex-direction:column}
  .search-wrap{min-width:unset}
}
</style>
</head>
<body>

<!-- LOGIN -->
<div id="login-screen">
  <div class="login-box">
    <div class="login-badge">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Admin Access Only
    </div>
    <div class="login-logo">JobConnections</div>
    <div class="login-sub">Administration Panel</div>
    <label class="login-label" for="token-input">Admin Token</label>
    <input type="password" id="token-input" class="login-input" placeholder="Enter admin token..." autocomplete="current-password"/>
    <button class="login-btn" onclick="doLogin()">
      <span id="login-btn-text">Sign In</span>
    </button>
    <div class="login-err" id="login-err"></div>
  </div>
</div>

<!-- MAIN APP -->
<div id="app">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sb-logo">
      <div class="sb-logo-name">JobConnections</div>
      <div class="sb-logo-sub">Admin Panel</div>
      <div class="sb-badge" id="storage-badge">JSON Storage</div>
    </div>
    <div class="sb-section">Overview</div>
    <div class="sb-item active" onclick="showView('dashboard')" id="nav-dashboard">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Dashboard
    </div>
    <div class="sb-section">Data</div>
    <div class="sb-item" onclick="showView('inquiries')" id="nav-inquiries">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      Inquiries
      <span class="sb-count red" id="pending-badge" style="display:none">0</span>
    </div>
    <div class="sb-item" onclick="showView('applications')" id="nav-applications">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
      Applications
      <span class="sb-count" id="apps-badge" style="display:none">0</span>
    </div>
    <div class="sb-section">Jobs</div>
    <div class="sb-item" onclick="showView('jobs')" id="nav-jobs">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      Job Listings
    </div>
    <div class="sb-bottom">
      <div class="sb-user">
        <div class="sb-avatar">A</div>
        <div>
          <div class="sb-uname">Administrator</div>
          <div class="sb-urole">Full Access</div>
        </div>
        <button class="logout-btn" onclick="doLogout()">Out</button>
      </div>
    </div>
  </div>

  <!-- MAIN -->
  <div class="main">
    <div class="topbar">
      <div class="tb-title" id="topbar-title">Dashboard</div>
      <div class="tb-right">
        <div class="tb-storage">
          <span class="tb-storage-dot" id="storage-dot"></span>
          <span id="storage-label">Loading...</span>
        </div>
        <button class="theme-cycle-btn" id="theme-cycle-btn" onclick="cycleTheme()" title="Switch theme"></button>

        <button class="refresh-btn" onclick="refreshCurrent()" id="refresh-btn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23,4 23,10 17,10"/><polyline points="1,20 1,14 7,14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
          Refresh
        </button>
      </div>
    </div>
    <div class="content">
      <!-- DASHBOARD -->
      <div class="view active" id="view-dashboard">
        <div class="stats-grid" id="stats-grid">
          <div class="stat-card blue">
            <div class="stat-top">
              <div>
                <div class="stat-n" id="s-inq">—</div>
                <div class="stat-l" style="margin-top:6px">Total Inquiries</div>
              </div>
              <div class="stat-icon blue"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#4f83f7" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
            </div>
          </div>
          <div class="stat-card rose">
            <div class="stat-top">
              <div>
                <div class="stat-n" id="s-apps">—</div>
                <div class="stat-l" style="margin-top:6px">Total Applications</div>
              </div>
              <div class="stat-icon rose"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#f28ba0" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg></div>
            </div>
          </div>
          <div class="stat-card amber">
            <div class="stat-top">
              <div>
                <div class="stat-n" id="s-pend">—</div>
                <div class="stat-l" style="margin-top:6px">Pending Inquiries</div>
              </div>
              <div class="stat-icon amber"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#dfc28f" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
            </div>
          </div>
          <div class="stat-card green">
            <div class="stat-top">
              <div>
                <div class="stat-n" id="s-jobs">—</div>
                <div class="stat-l" style="margin-top:6px">Active Jobs</div>
              </div>
              <div class="stat-icon green"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#4f83f7" stroke-width="2"><polyline points="22,4 12,14.01 9,11.01"/><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/></svg></div>
            </div>
          </div>
        </div>
        <div class="table-wrap">
          <div style="padding:16px 18px;border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between">
            <div><div style="font-size:14px;font-weight:700">Applications by Job</div><div style="font-size:11px;color:var(--muted);margin-top:2px">Live counts</div></div>
          </div>
          <table class="tbl">
            <thead><tr><th>Job Title</th><th>Applications</th><th>Status</th></tr></thead>
            <tbody id="job-stats-body"><tr><td colspan="3" class="tbl-loading"><div class="spn blue"></div></td></tr></tbody>
          </table>
        </div>
      </div>

      <!-- INQUIRIES -->
      <div class="view" id="view-inquiries">
        <div class="sec-hdr">
          <div><div class="sec-title">Contact Inquiries</div><div class="sec-sub">All submitted contact forms</div></div>
          <button class="refresh-btn" onclick="loadInquiries()"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23,4 23,10 17,10"/><polyline points="1,20 1,14 7,14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg> Refresh</button>
        </div>
        <div class="filter-row">
          <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input class="search-inp" id="inq-search" placeholder="Search name, email..." oninput="renderInquiries()"/>
          </div>
          <select class="filter-sel" id="inq-status-filter" onchange="renderInquiries()">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="resolved">Resolved</option>
          </select>
          <select class="filter-sel" id="inq-type-filter" onchange="renderInquiries()">
            <option value="">All Types</option>
            <option value="Job Seeker">Job Seeker</option>
            <option value="Employer / Company">Employer</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Type</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody id="inq-body"><tr><td colspan="7" class="tbl-loading"><div class="spn blue"></div></td></tr></tbody>
          </table>
        </div>
        <div class="pagination" id="inq-pagination"></div>
      </div>

      <!-- APPLICATIONS -->
      <div class="view" id="view-applications">
        <div class="sec-hdr">
          <div><div class="sec-title">Job Applications</div><div class="sec-sub">All submitted job applications</div></div>
          <button class="refresh-btn" onclick="loadApplications()"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23,4 23,10 17,10"/><polyline points="1,20 1,14 7,14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg> Refresh</button>
        </div>
        <div class="filter-row">
          <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input class="search-inp" id="app-search" placeholder="Search name, email, job..." oninput="renderApplications()"/>
          </div>
          <select class="filter-sel" id="app-job-filter" onchange="renderApplications()">
            <option value="">All Jobs</option>
          </select>
          <select class="filter-sel" id="app-status-filter" onchange="renderApplications()">
            <option value="">All Status</option>
            <option value="received">Received</option>
            <option value="reviewed">Reviewed</option>
            <option value="hired">Hired</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Applied For</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody id="app-body"><tr><td colspan="7" class="tbl-loading"><div class="spn blue"></div></td></tr></tbody>
          </table>
        </div>
        <div class="pagination" id="app-pagination"></div>
      </div>

      <!-- JOBS -->
      <div class="view" id="view-jobs">
        <div class="sec-hdr">
          <div><div class="sec-title">Job Listings</div><div class="sec-sub">Manage open positions</div></div>
          <button class="refresh-btn" onclick="openAddJob()" style="background:rgba(34,197,94,.1);border-color:rgba(34,197,94,.3);color:var(--green)">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Job
          </button>
        </div>
        <div class="job-cards" id="jobs-grid">
          <div style="text-align:center;padding:48px;color:var(--muted)"><div class="spn blue"></div></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- INQUIRY DETAIL MODAL -->
<div class="modal-bg hidden" id="inq-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div class="modal-title" id="inq-modal-title">Inquiry Detail</div>
      <button class="modal-close" onclick="closeModal('inq-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="modal-grid">
        <div class="modal-field"><div class="modal-label">First Name</div><div class="modal-val" id="im-fname">—</div></div>
        <div class="modal-field"><div class="modal-label">Last Name</div><div class="modal-val" id="im-lname">—</div></div>
        <div class="modal-field"><div class="modal-label">Email</div><div class="modal-val" id="im-email">—</div></div>
        <div class="modal-field"><div class="modal-label">Phone</div><div class="modal-val" id="im-phone">—</div></div>
        <div class="modal-field"><div class="modal-label">Type</div><div class="modal-val" id="im-type">—</div></div>
        <div class="modal-field"><div class="modal-label">Date</div><div class="modal-val" id="im-date">—</div></div>
      </div>
      <div class="modal-field" id="im-msg-wrap"><div class="modal-label">Message</div><div class="modal-val msg" id="im-msg">—</div></div>
      <div class="modal-field">
        <div class="modal-label">Update Status</div>
        <select class="modal-status-sel" id="im-status-sel">
          <option value="pending">Pending</option>
          <option value="resolved">Resolved</option>
        </select>
      </div>
      <div id="im-alert"></div>
      <div class="modal-actions">
        <button class="modal-btn success" onclick="updateInquiryStatus()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
          Save Status
        </button>
        <button class="modal-btn secondary" onclick="closeModal('inq-modal')">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- APPLICATION DETAIL MODAL -->
<div class="modal-bg hidden" id="app-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div class="modal-title" id="app-modal-title">Application Detail</div>
      <button class="modal-close" onclick="closeModal('app-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="modal-grid">
        <div class="modal-field"><div class="modal-label">First Name</div><div class="modal-val" id="am-fname">—</div></div>
        <div class="modal-field"><div class="modal-label">Last Name</div><div class="modal-val" id="am-lname">—</div></div>
        <div class="modal-field"><div class="modal-label">Email</div><div class="modal-val" id="am-email">—</div></div>
        <div class="modal-field"><div class="modal-label">Phone</div><div class="modal-val" id="am-phone">—</div></div>
        <div class="modal-field"><div class="modal-label">Applied For</div><div class="modal-val" id="am-job">—</div></div>
        <div class="modal-field"><div class="modal-label">Date</div><div class="modal-val" id="am-date">—</div></div>
      </div>
      <div class="modal-field"><div class="modal-label">Experience</div><div class="modal-val" id="am-exp">—</div></div>
      <div class="modal-field" id="am-msg-wrap"><div class="modal-label">Cover Message</div><div class="modal-val msg" id="am-msg">—</div></div>
      <div class="modal-field">
        <div class="modal-label">Update Status</div>
        <select class="modal-status-sel" id="am-status-sel">
          <option value="received">Received</option>
          <option value="reviewed">Reviewed</option>
          <option value="hired">Hired</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>
      <div id="am-alert"></div>
      <div class="modal-actions">
        <button class="modal-btn success" onclick="updateAppStatus()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
          Save Status
        </button>
        <button class="modal-btn secondary" onclick="closeModal('app-modal')">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ADD/EDIT JOB MODAL -->
<div class="modal-bg hidden" id="job-modal">
  <div class="modal">
    <div class="modal-hdr">
      <div class="modal-title" id="job-modal-title">Add New Job</div>
      <button class="modal-close" onclick="closeModal('job-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div id="job-form-alert"></div>
      <div class="form-grid">
        <div class="form-group"><label class="form-label">Job Title<span class="req-star">*</span></label><input class="form-inp" id="jf-title" placeholder="e.g. Bartender"/><div class="field-err" id="jf-title-err"></div></div>
        <div class="form-group"><label class="form-label">Category<span class="req-star">*</span></label>
          <div style="position:relative">
            <input class="form-inp" id="jf-cat" placeholder="e.g. Hospitality, Healthcare..." list="cat-list" autocomplete="off"/>
            <datalist id="cat-list">
              <option value="Hospitality">
              <option value="Healthcare">
              <option value="Engineering">
              <option value="Information Technology">
              <option value="Finance">
              <option value="Construction">
              <option value="Education">
              <option value="Other">
            </datalist>
          </div>
          <div class="field-err" id="jf-cat-err"></div>
        </div>
        <div class="form-group"><label class="form-label">Location<span class="req-star">*</span></label><input class="form-inp" id="jf-loc" placeholder="e.g. Dubai, UAE"/><div class="field-err" id="jf-loc-err"></div></div>
        <div class="form-group"><label class="form-label">Job Type</label><select class="form-inp" id="jf-type"><option value="Full-time">Full-time</option><option value="Part-time">Part-time</option><option value="Contract">Contract</option></select></div>
        <div class="form-group"><label class="form-label">Salary Range<span class="req-star">*</span></label><input class="form-inp" id="jf-sal" placeholder="e.g. USD 2,500–3,200/mo"/><div class="field-err" id="jf-sal-err"></div></div>
        <div class="form-group full">
          <label class="form-label">Job Image</label>
          <div class="img-picker" id="img-picker">
            <div class="img-tabs">
              <button class="img-tab active" onclick="switchImgTab('upload')" id="tab-upload" type="button">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:inline;margin-right:4px"><polyline points="16,16 12,12 8,16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0018 9h-1.26A8 8 0 103 16.3"/></svg>
                Upload File
              </button>
              <button class="img-tab" onclick="switchImgTab('url')" id="tab-url" type="button">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:inline;margin-right:4px"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                Paste URL
              </button>
            </div>
            <div class="img-tab-body" id="img-body-upload">
              <div class="img-drop" id="img-drop"
                ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
                <input type="file" id="jf-img-file" accept="image/*" onchange="handleFileSelect(event)"/>
                <div class="img-drop-icon">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="16,16 12,12 8,16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0018 9h-1.26A8 8 0 103 16.3"/></svg>
                </div>
                <div class="img-drop-txt">Drop image here or <span style="color:var(--blue-l);font-weight:600">click to browse</span></div>
                <div class="img-drop-sub">PNG, JPG, WEBP — max 5MB</div>
              </div>
              <div class="img-uploading" id="img-uploading">
                <div class="spn blue"></div>
                <span id="img-upload-status">Processing image...</span>
              </div>
              <div class="img-preview" id="img-preview">
                <img id="img-preview-img" src="" alt="Preview"/>
                <button class="img-preview-remove" onclick="clearImage()" type="button" title="Remove image">✕</button>
              </div>
            </div>
            <div class="img-tab-body hidden" id="img-body-url">
              <input class="form-inp" id="jf-img" placeholder="https://images.unsplash.com/..." oninput="previewUrl(this.value)" style="margin-bottom:10px"/>
              <div class="img-preview" id="img-url-preview">
                <img id="img-url-preview-img" src="" alt="Preview" onerror="this.parentElement.classList.remove('show')"/>
                <button class="img-preview-remove" onclick="clearUrlPreview()" type="button" title="Remove">✕</button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group full"><label class="form-label">Description<span class="req-star">*</span></label><textarea class="form-inp form-ta" id="jf-desc" placeholder="Job description..."></textarea><div class="field-err" id="jf-desc-err"></div></div>
        <div class="form-group full"><label class="form-label">Requirements (one per line)</label><textarea class="form-inp form-ta" id="jf-req" placeholder="2+ years experience&#10;Valid passport&#10;..."></textarea></div>
      </div>
      <div class="modal-actions">
        <button class="modal-btn primary" onclick="saveJob()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
          <span id="job-save-text">Save Job</span>
        </button>
        <button class="modal-btn secondary" onclick="closeModal('job-modal')">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- CONFIRM DELETE MODAL -->
<div class="modal-bg hidden" id="confirm-modal">
  <div class="modal" style="max-width:380px">
    <div class="modal-hdr"><div class="modal-title">Confirm Delete</div><button class="modal-close" onclick="closeModal('confirm-modal')">✕</button></div>
    <div class="modal-body">
      <p style="color:rgba(255,255,255,.7);font-size:14px;line-height:1.6" id="confirm-msg">Are you sure?</p>
      <div class="modal-actions">
        <button class="modal-btn danger" id="confirm-ok-btn">Delete</button>
        <button class="modal-btn secondary" onclick="closeModal('confirm-modal')">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast-wrap" id="toast-wrap"></div>

<script>
'use strict';

// ── CONFIG ──────────────────────────────────────────────────────────
const API = "http://localhost:3002";
const PAGE_SIZE = 15;
let TOKEN = '';
let currentView = 'dashboard';
let allInquiries = [], allApplications = [], allJobs = [];
let inqPage = 1, appPage = 1;
let editingJobId = null;
let currentInqId = null, currentAppId = null;

// ── LOGIN ────────────────────────────────────────────────────────────
async function doLogin() {
  const inp = document.getElementById('token-input');
  const err = document.getElementById('login-err');
  const btn = document.getElementById('login-btn-text');
  const token = inp.value.trim();
  if (!token) { showLoginErr('Please enter your admin token.'); return; }

  btn.textContent = 'Verifying...';
  err.textContent = '';
  inp.classList.remove('er');

  try {
    const res = await fetch(`${API}/api/stats`, { headers: { Authorization: `Bearer ${token}` } });
    if (res.status === 401) { showLoginErr('Invalid token. Access denied.'); btn.textContent = 'Sign In'; return; }
    if (!res.ok) { showLoginErr('Server error. Try again.'); btn.textContent = 'Sign In'; return; }
    TOKEN = token;
    sessionStorage.setItem('jc_admin_token', TOKEN);
    document.getElementById('login-screen').classList.add('hidden');
    document.getElementById('app').classList.add('show');
    initApp();
  } catch(e) {
    showLoginErr('Cannot connect to server. Make sure it is running.');
    btn.textContent = 'Sign In';
  }
}

function showLoginErr(msg) {
  const err = document.getElementById('login-err');
  const inp = document.getElementById('token-input');
  err.textContent = msg;
  inp.classList.add('er');
  setTimeout(() => inp.classList.remove('er'), 500);
}

document.getElementById('token-input').addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });

// Auto-restore session
const saved = sessionStorage.getItem('jc_admin_token');
if (saved) {
  TOKEN = saved;
  document.getElementById('login-screen').classList.add('hidden');
  document.getElementById('app').classList.add('show');
  initApp();
}

// ── INIT ─────────────────────────────────────────────────────────────
async function initApp() {
  loadCustomCategories();
  await loadHealth();
  await loadDashboard();
  await loadInquiries();
  await loadApplications();
  loadJobs();
  // Set initial counts for change detection
  prevInqCount = allInquiries.length;
  prevAppCount = allApplications.length;
  startAutoRefresh();
}

async function loadHealth() {
  try {
    const r = await apiGet('/health');
    const isSQL = r.storage === 'sqlserver';
    document.getElementById('storage-label').textContent = isSQL ? 'SQL Server' : 'JSON Storage';
    document.getElementById('storage-dot').className = 'tb-storage-dot' + (isSQL ? '' : ' warn');
    document.getElementById('storage-badge').textContent = isSQL ? 'SQL Server' : 'JSON Storage';
  } catch(e) {
    document.getElementById('storage-label').textContent = 'Offline';
    document.getElementById('storage-dot').className = 'tb-storage-dot warn';
  }
}

// ── NAVIGATION ───────────────────────────────────────────────────────
function showView(view) {
  document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
  document.querySelectorAll('.sb-item').forEach(i => i.classList.remove('active'));
  document.getElementById(`view-${view}`).classList.add('active');
  document.getElementById(`nav-${view}`).classList.add('active');
  currentView = view;
  const titles = { dashboard:'Dashboard', inquiries:'Contact Inquiries', applications:'Job Applications', jobs:'Job Listings' };
  document.getElementById('topbar-title').textContent = titles[view] || view;
}

function refreshCurrent() {
  const btn = document.getElementById('refresh-btn');
  btn.classList.add('spinning');
  setTimeout(() => btn.classList.remove('spinning'), 800);
  if (currentView === 'dashboard') loadDashboard();
  else if (currentView === 'inquiries') loadInquiries();
  else if (currentView === 'applications') loadApplications();
  else if (currentView === 'jobs') loadJobs();
  loadHealth();
}

// ── API HELPERS ──────────────────────────────────────────────────────
async function apiGet(path) {
  const r = await fetch(`${API}${path}`, { headers: { Authorization: `Bearer ${TOKEN}` } });
  if (r.status === 401) { handleUnauth(); throw new Error('Unauthorized'); }
  const j = await r.json();
  if (!j.success && r.status !== 200) throw new Error(j.error || 'Request failed');
  return j;
}

async function apiPost(path, data) {
  const r = await fetch(`${API}${path}`, {
    method: 'POST', headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${TOKEN}` },
    body: JSON.stringify(data)
  });
  if (r.status === 401) { handleUnauth(); throw new Error('Unauthorized'); }
  return r.json();
}

async function apiPatch(path, data) {
  const r = await fetch(`${API}${path}`, {
    method: 'PATCH', headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${TOKEN}` },
    body: JSON.stringify(data)
  });
  if (r.status === 401) { handleUnauth(); throw new Error('Unauthorized'); }
  return r.json();
}

async function apiDelete(path) {
  const r = await fetch(`${API}${path}`, { method: 'DELETE', headers: { Authorization: `Bearer ${TOKEN}` } });
  if (r.status === 401) { handleUnauth(); throw new Error('Unauthorized'); }
  return r.json();
}

function handleUnauth() {
  sessionStorage.removeItem('jc_admin_token');
  TOKEN = '';
  document.getElementById('app').classList.remove('show');
  document.getElementById('login-screen').classList.remove('hidden');
  showLoginErr('Session expired. Please sign in again.');
}

// ── DASHBOARD ────────────────────────────────────────────────────────
async function loadDashboard() {
  try {
    const r = await apiGet('/api/stats');
    const d = r.data;
    document.getElementById('s-inq').textContent = d.totalInquiries ?? 0;
    document.getElementById('s-apps').textContent = d.totalApplications ?? 0;
    document.getElementById('s-pend').textContent = d.pendingInquiries ?? 0;
    document.getElementById('s-jobs').textContent = d.jobStats?.length ?? 0;
    const badge = document.getElementById('pending-badge');
    if (d.pendingInquiries > 0) { badge.style.display = ''; badge.textContent = d.pendingInquiries; }
    else badge.style.display = 'none';
    // Job stats table
    const tbody = document.getElementById('job-stats-body');
    if (!d.jobStats || d.jobStats.length === 0) {
      tbody.innerHTML = '<tr><td colspan="3" class="tbl-empty">No job data available.</td></tr>';
      return;
    }
    tbody.innerHTML = d.jobStats.map(j => `
      <tr>
        <td style="font-weight:600">${esc(j.title)}</td>
        <td><span style="font-family:'DM Mono',monospace;font-size:15px;font-weight:500;color:var(--blue-l)">${j.apps}</span></td>
        <td><span class="badge ${j.apps > 0 ? 'received' : 'pending'}">${j.apps > 0 ? 'Has Applicants' : 'No Applicants'}</span></td>
      </tr>`).join('');
  } catch(e) {
    toast('Failed to load dashboard: ' + e.message, 'err');
  }
}

// ── INQUIRIES ────────────────────────────────────────────────────────
async function loadInquiries() {
  document.getElementById('inq-body').innerHTML = '<tr><td colspan="7" class="tbl-loading"><div class="spn blue"></div></td></tr>';
  try {
    const r = await apiGet('/api/inquiries');
    allInquiries = r.data || [];
    const appsBadge = document.getElementById('apps-badge');
    appsBadge.style.display = allInquiries.length > 0 ? '' : 'none';
    appsBadge.textContent = allInquiries.length;
    inqPage = 1;
    renderInquiries();
  } catch(e) {
    document.getElementById('inq-body').innerHTML = `<tr><td colspan="7" class="tbl-empty" style="color:var(--red)">Error: ${esc(e.message)}</td></tr>`;
  }
}

function renderInquiries() {
  const q = document.getElementById('inq-search').value.toLowerCase();
  const sf = document.getElementById('inq-status-filter').value;
  const tf = document.getElementById('inq-type-filter').value;
  let data = allInquiries.filter(i => {
    const name = `${i.fname} ${i.lname}`.toLowerCase();
    const matchQ = !q || name.includes(q) || i.email?.toLowerCase().includes(q) || i.phone?.includes(q);
    const matchS = !sf || i.status === sf;
    const matchT = !tf || i.type === tf;
    return matchQ && matchS && matchT;
  });
  const total = data.length;
  const pages = Math.ceil(total / PAGE_SIZE) || 1;
  if (inqPage > pages) inqPage = pages;
  const slice = data.slice((inqPage-1)*PAGE_SIZE, inqPage*PAGE_SIZE);
  const tbody = document.getElementById('inq-body');
  if (slice.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7" class="tbl-empty">No inquiries found.</td></tr>';
    document.getElementById('inq-pagination').innerHTML = '';
    return;
  }
  tbody.innerHTML = slice.map(i => `
    <tr>
      <td style="font-weight:600">${esc(i.fname)} ${esc(i.lname||'')}</td>
      <td style="font-family:'DM Mono',monospace;font-size:12px">${esc(i.email||'—')}</td>
      <td>${esc(i.phone||'—')}</td>
      <td><span class="badge ${i.type==='Job Seeker'?'seeker':'employer'}">${esc(i.type||'—')}</span></td>
      <td><span class="badge ${i.status||'pending'}">${esc(i.status||'pending')}</span></td>
      <td style="font-size:11px;color:var(--muted)">${fmtDate(i.createdAt)}</td>
      <td><div class="actions-cell">
        <button class="action-btn view" onclick="viewInquiry('${i.id}')">View</button>
        ${i.status!=='resolved'?`<button class="action-btn resolve" onclick="quickResolve('${i.id}')">Resolve</button>`:''}
      </div></td>
    </tr>`).join('');
  renderPagination('inq-pagination', inqPage, pages, (p)=>{ inqPage=p; renderInquiries(); });
}

function viewInquiry(id) {
  const i = allInquiries.find(x => x.id === id);
  if (!i) return;
  currentInqId = id;
  document.getElementById('inq-modal-title').textContent = `${i.fname} ${i.lname||''} — Inquiry`;
  document.getElementById('im-fname').textContent = i.fname||'—';
  document.getElementById('im-lname').textContent = i.lname||'—';
  document.getElementById('im-email').textContent = i.email||'—';
  document.getElementById('im-phone').textContent = i.phone||'—';
  document.getElementById('im-type').textContent = i.type||'—';
  document.getElementById('im-date').textContent = fmtDate(i.createdAt);
  document.getElementById('im-msg').textContent = i.message||'No message provided.';
  document.getElementById('im-status-sel').value = i.status||'pending';
  document.getElementById('im-alert').innerHTML = '';
  document.getElementById('inq-modal').classList.remove('hidden');
}

async function quickResolve(id) {
  try {
    const r = await apiPatch(`/api/inquiries/${id}`, { status: 'resolved' });
    if (r.success) {
      const i = allInquiries.find(x => x.id === id);
      if (i) i.status = 'resolved';
      renderInquiries();
      toast('Inquiry marked as resolved.', 'ok');
      loadDashboard();
    } else toast(r.error||'Failed to update.', 'err');
  } catch(e) { toast('Error: ' + e.message, 'err'); }
}

async function updateInquiryStatus() {
  const status = document.getElementById('im-status-sel').value;
  const alertEl = document.getElementById('im-alert');
  try {
    const r = await apiPatch(`/api/inquiries/${currentInqId}`, { status });
    if (r.success) {
      const i = allInquiries.find(x => x.id === currentInqId);
      if (i) i.status = status;
      renderInquiries();
      alertEl.innerHTML = '<div class="alert ok"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>Status updated successfully.</div>';
      loadDashboard();
      setTimeout(() => closeModal('inq-modal'), 1200);
    } else {
      alertEl.innerHTML = `<div class="alert err"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>${esc(r.error||'Update failed.')}</div>`;
    }
  } catch(e) {
    alertEl.innerHTML = `<div class="alert err">Error: ${esc(e.message)}</div>`;
  }
}

// ── APPLICATIONS ─────────────────────────────────────────────────────
async function loadApplications() {
  document.getElementById('app-body').innerHTML = '<tr><td colspan="7" class="tbl-loading"><div class="spn blue"></div></td></tr>';
  try {
    const r = await apiGet('/api/applications');
    allApplications = r.data || [];
    const badge = document.getElementById('apps-badge');
    badge.style.display = allApplications.length > 0 ? '' : 'none';
    badge.textContent = allApplications.length;
    // Populate job filter
    const jobs = [...new Set(allApplications.map(a => a.jobTitle).filter(Boolean))];
    const sel = document.getElementById('app-job-filter');
    sel.innerHTML = '<option value="">All Jobs</option>' + jobs.map(j => `<option value="${esc(j)}">${esc(j)}</option>`).join('');
    appPage = 1;
    renderApplications();
  } catch(e) {
    document.getElementById('app-body').innerHTML = `<tr><td colspan="7" class="tbl-empty" style="color:var(--red)">Error: ${esc(e.message)}</td></tr>`;
  }
}

function renderApplications() {
  const q = document.getElementById('app-search').value.toLowerCase();
  const jf = document.getElementById('app-job-filter').value;
  const sf = document.getElementById('app-status-filter').value;
  let data = allApplications.filter(a => {
    const name = `${a.fname} ${a.lname}`.toLowerCase();
    const matchQ = !q || name.includes(q) || a.email?.toLowerCase().includes(q) || a.jobTitle?.toLowerCase().includes(q);
    const matchJ = !jf || a.jobTitle === jf;
    const matchS = !sf || a.status === sf;
    return matchQ && matchJ && matchS;
  });
  const total = data.length;
  const pages = Math.ceil(total / PAGE_SIZE) || 1;
  if (appPage > pages) appPage = pages;
  const slice = data.slice((appPage-1)*PAGE_SIZE, appPage*PAGE_SIZE);
  const tbody = document.getElementById('app-body');
  if (slice.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7" class="tbl-empty">No applications found.</td></tr>';
    document.getElementById('app-pagination').innerHTML = '';
    return;
  }
  tbody.innerHTML = slice.map(a => `
    <tr>
      <td style="font-weight:600">${esc(a.fname)} ${esc(a.lname||'')}</td>
      <td style="font-family:'DM Mono',monospace;font-size:12px">${esc(a.email||'—')}</td>
      <td>${esc(a.phone||'—')}</td>
      <td style="font-weight:500;color:var(--blue-l)">${esc(a.jobTitle||'—')}</td>
      <td><span class="badge ${a.status||'received'}">${esc(a.status||'received')}</span></td>
      <td style="font-size:11px;color:var(--muted)">${fmtDate(a.createdAt)}</td>
      <td><div class="actions-cell">
        <button class="action-btn view" onclick="viewApp('${a.id}')">View</button>
      </div></td>
    </tr>`).join('');
  renderPagination('app-pagination', appPage, pages, (p)=>{ appPage=p; renderApplications(); });
}

function viewApp(id) {
  const a = allApplications.find(x => x.id === id);
  if (!a) return;
  currentAppId = id;
  document.getElementById('app-modal-title').textContent = `${a.fname} ${a.lname||''} — Application`;
  document.getElementById('am-fname').textContent = a.fname||'—';
  document.getElementById('am-lname').textContent = a.lname||'—';
  document.getElementById('am-email').textContent = a.email||'—';
  document.getElementById('am-phone').textContent = a.phone||'—';
  document.getElementById('am-job').textContent = a.jobTitle||'—';
  document.getElementById('am-date').textContent = fmtDate(a.createdAt);
  document.getElementById('am-exp').textContent = a.experience||'Not specified';
  document.getElementById('am-msg').textContent = a.message||'No cover message provided.';
  document.getElementById('am-status-sel').value = a.status||'received';
  document.getElementById('am-alert').innerHTML = '';
  document.getElementById('app-modal').classList.remove('hidden');
}

async function updateAppStatus() {
  const status = document.getElementById('am-status-sel').value;
  const alertEl = document.getElementById('am-alert');
  try {
    const r = await apiPatch(`/api/applications/${currentAppId}`, { status });
    if (r.success) {
      const a = allApplications.find(x => x.id === currentAppId);
      if (a) a.status = status;
      renderApplications();
      alertEl.innerHTML = '<div class="alert ok"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>Status updated successfully.</div>';
      setTimeout(() => closeModal('app-modal'), 1200);
    } else {
      alertEl.innerHTML = `<div class="alert err"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>${esc(r.error||'Update failed.')}</div>`;
    }
  } catch(e) {
    alertEl.innerHTML = `<div class="alert err">Error: ${esc(e.message)}</div>`;
  }
}

// ── JOBS ─────────────────────────────────────────────────────────────
async function loadJobs() {
  document.getElementById('jobs-grid').innerHTML = '<div style="text-align:center;padding:48px;color:var(--muted)"><div class="spn blue"></div></div>';
  try {
    const r = await apiGet('/api/jobs');
    allJobs = r.data || [];
    renderJobs();
  } catch(e) {
    document.getElementById('jobs-grid').innerHTML = `<div style="color:var(--red);padding:24px">Error loading jobs: ${esc(e.message)}</div>`;
  }
}

function renderJobs() {
  const grid = document.getElementById('jobs-grid');
  if (allJobs.length === 0) {
    grid.innerHTML = '<div style="color:var(--muted);padding:48px;text-align:center;grid-column:1/-1">No jobs found. Add one!</div>';
    return;
  }
  grid.innerHTML = allJobs.map(j => `
    <div class="job-card">
      <div class="job-card-img">
        <img src="${esc(j.imageUrl||'https://images.unsplash.com/photo-1521737852567-6949f3f9f2b5?w=400&q=70')}" alt="${esc(j.title)}" onerror="this.src='https://images.unsplash.com/photo-1521737852567-6949f3f9f2b5?w=400&q=70'"/>
        <div class="job-card-img-ov"></div>
        <span class="job-card-cat">${esc(j.category||'')}</span>
        <div class="job-card-overlay-btns">
          <button class="jc-edit-btn" onclick="editJob(${j.id})" title="Edit job">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
          </button>
        </div>
      </div>
      <div class="job-card-body">
        <div class="job-card-title">${esc(j.title)}</div>
        <div class="job-card-meta">
          <span><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;vertical-align:middle;margin-right:4px;opacity:.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>${esc(j.location||'')}</span>
          <span><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;vertical-align:middle;margin-right:4px;opacity:.5"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>${esc(j.jobType||'Full-time')}</span>
        </div>
        <div class="job-card-sal">${esc(j.salary||'')}</div>
        <div class="job-card-actions" style="margin-top:14px">
          <button class="jc-btn-edit" onclick="editJob(${j.id})">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
          </button>
          <button class="jc-btn-del" onclick="confirmDelete(${j.id},'${esc(j.title)}')">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3,6 5,6 21,6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
            Delete
          </button>
        </div>
      </div>
    </div>`).join('');
}

function openAddJob() {
  editingJobId = null;
  document.getElementById('job-modal-title').textContent = 'Add New Job';
  document.getElementById('job-save-text').textContent = 'Save Job';
  ['jf-title','jf-cat','jf-loc','jf-sal','jf-img','jf-desc','jf-req'].forEach(id => { const el=document.getElementById(id); if(el) el.value=''; });
  document.getElementById('jf-type').value = 'Full-time';
  document.getElementById('job-form-alert').innerHTML = '';
  clearJobErrors();
  resetImagePicker();
  document.getElementById('job-modal').classList.remove('hidden');
}

function editJob(id) {
  const j = allJobs.find(x => x.id === id);
  if (!j) return;
  editingJobId = id;
  document.getElementById('job-modal-title').textContent = 'Edit Job';
  document.getElementById('job-save-text').textContent = 'Update Job';
  document.getElementById('jf-title').value = j.title||'';
  document.getElementById('jf-cat').value = j.category||'';  document.getElementById('jf-loc').value = j.location||'';
  document.getElementById('jf-type').value = j.jobType||'Full-time';
  document.getElementById('jf-sal').value = j.salary||'';
  document.getElementById('jf-desc').value = j.description||'';
  document.getElementById('jf-req').value = (j.requirements||[]).join('\n');
  document.getElementById('job-form-alert').innerHTML = '';
  clearJobErrors();
  resetImagePicker();
  // If job has an image URL, switch to URL tab and show it
  if (j.imageUrl) {
    switchImgTab('url');
    document.getElementById('jf-img').value = j.imageUrl;
    previewUrl(j.imageUrl);
  }
  document.getElementById('job-modal').classList.remove('hidden');
}

function clearJobErrors() {
  ['jf-title','jf-cat','jf-loc','jf-sal','jf-desc'].forEach(id => {
    const el = document.getElementById(`${id}-err`);
    const inp = document.getElementById(id);
    if (el) el.textContent = '';
    if (inp) inp.classList.remove('er');
  });
}

function saveCustomCategory(cat) {
  if (!cat) return;
  const dl = document.getElementById('cat-list');
  if (!dl) return;
  const existing = [...dl.options].map(o => o.value.toLowerCase());
  if (!existing.includes(cat.toLowerCase())) {
    const opt = document.createElement('option');
    opt.value = cat;
    dl.appendChild(opt);
    // Persist to localStorage so it survives page refresh
    try {
      const saved = JSON.parse(localStorage.getItem('jc_custom_cats') || '[]');
      if (!saved.includes(cat)) { saved.push(cat); localStorage.setItem('jc_custom_cats', JSON.stringify(saved)); }
    } catch(e) {}
  }
}

function loadCustomCategories() {
  try {
    const saved = JSON.parse(localStorage.getItem('jc_custom_cats') || '[]');
    const dl = document.getElementById('cat-list');
    if (!dl) return;
    const existing = [...dl.options].map(o => o.value.toLowerCase());
    saved.forEach(cat => {
      if (!existing.includes(cat.toLowerCase())) {
        const opt = document.createElement('option');
        opt.value = cat;
        dl.appendChild(opt);
      }
    });
  } catch(e) {}
}

async function saveJob() {
  clearJobErrors();
  const title = document.getElementById('jf-title').value.trim();
  const cat   = document.getElementById('jf-cat').value.trim();
  const loc   = document.getElementById('jf-loc').value.trim();
  const sal   = document.getElementById('jf-sal').value.trim();
  const desc  = document.getElementById('jf-desc').value.trim();
  const type  = document.getElementById('jf-type').value;
  const reqs  = document.getElementById('jf-req').value.split('\n').map(s=>s.trim()).filter(Boolean);
  const alertEl = document.getElementById('job-form-alert');

  // Get image — either uploaded base64 or pasted URL
  const imgTab = document.getElementById('tab-upload').classList.contains('active') ? 'upload' : 'url';
  let img = '';
  if (imgTab === 'upload') {
    img = window._uploadedImgBase64 || '';
  } else {
    img = document.getElementById('jf-img').value.trim();
  }

  let valid = true;
  if (!title) { setFieldErr('jf-title','Job title is required.'); valid=false; }
  if (!cat)   { setFieldErr('jf-cat','Category is required.'); valid=false; }
  if (!loc)   { setFieldErr('jf-loc','Location is required.'); valid=false; }
  if (!sal)   { setFieldErr('jf-sal','Salary range is required.'); valid=false; }
  if (!desc)  { setFieldErr('jf-desc','Description is required.'); valid=false; }
  if (!valid) { alertEl.innerHTML = '<div class="alert err">Please fix the errors above.</div>'; return; }

  const data = { title, category:cat, location:loc, jobType:type, salary:sal, imageUrl:img, description:desc, requirements:reqs };
  document.getElementById('job-save-text').textContent = 'Saving...';

  try {
    let r;
    if (editingJobId) r = await apiPatch(`/api/jobs/${editingJobId}`, data);
    else r = await apiPost('/api/jobs', data);

    if (r.success) {
      saveCustomCategory(cat);
      toast(editingJobId ? 'Job updated successfully.' : 'Job added successfully.', 'ok');
      closeModal('job-modal');
      loadJobs();
      loadDashboard();
    } else {
      alertEl.innerHTML = `<div class="alert err">${esc(r.error||'Failed to save job.')}</div>`;
    }
  } catch(e) {
    alertEl.innerHTML = `<div class="alert err">Error: ${esc(e.message)}</div>`;
  }
  document.getElementById('job-save-text').textContent = editingJobId ? 'Update Job' : 'Save Job';
}

function setFieldErr(id, msg) {
  document.getElementById(id).classList.add('er');
  document.getElementById(`${id}-err`).textContent = msg;
}

function confirmDelete(id, title) {
  document.getElementById('confirm-msg').textContent = `Delete "${title}"? This cannot be undone.`;
  document.getElementById('confirm-ok-btn').onclick = async () => {
    try {
      const r = await apiDelete(`/api/jobs/${id}`);
      if (r.success) {
        toast('Job deleted.', 'ok');
        closeModal('confirm-modal');
        loadJobs();
        loadDashboard();
      } else toast(r.error||'Delete failed.', 'err');
    } catch(e) { toast('Error: ' + e.message, 'err'); }
  };
  document.getElementById('confirm-modal').classList.remove('hidden');
}


// ── IMAGE PICKER ─────────────────────────────────────────────────────
window._uploadedImgBase64 = '';

function switchImgTab(tab) {
  const isUpload = tab === 'upload';
  document.getElementById('tab-upload').classList.toggle('active', isUpload);
  document.getElementById('tab-url').classList.toggle('active', !isUpload);
  document.getElementById('img-body-upload').classList.toggle('hidden', !isUpload);
  document.getElementById('img-body-url').classList.toggle('hidden', isUpload);
}

function resetImagePicker() {
  window._uploadedImgBase64 = '';
  switchImgTab('upload');
  document.getElementById('img-preview').classList.remove('show');
  document.getElementById('img-preview-img').src = '';
  document.getElementById('img-uploading').classList.remove('show');
  const fileInput = document.getElementById('jf-img-file');
  if (fileInput) fileInput.value = '';
  clearUrlPreview();
}

function handleFileSelect(e) {
  const file = e.target.files[0];
  if (file) processImageFile(file);
}

function handleDragOver(e) {
  e.preventDefault();
  document.getElementById('img-drop').classList.add('dragover');
}

function handleDragLeave(e) {
  document.getElementById('img-drop').classList.remove('dragover');
}

function handleDrop(e) {
  e.preventDefault();
  document.getElementById('img-drop').classList.remove('dragover');
  const file = e.dataTransfer.files[0];
  if (file && file.type.startsWith('image/')) processImageFile(file);
  else toast('Please drop an image file (PNG, JPG, WEBP).', 'err');
}

function processImageFile(file) {
  if (file.size > 5 * 1024 * 1024) { toast('Image too large. Max size is 5MB.', 'err'); return; }
  if (!file.type.startsWith('image/')) { toast('Only image files are accepted.', 'err'); return; }
  const uploading = document.getElementById('img-uploading');
  const preview   = document.getElementById('img-preview');
  const status    = document.getElementById('img-upload-status');
  uploading.classList.add('show');
  preview.classList.remove('show');
  status.textContent = 'Processing image...';
  const reader = new FileReader();
  reader.onload = (e) => {
    window._uploadedImgBase64 = e.target.result;
    document.getElementById('img-preview-img').src = e.target.result;
    uploading.classList.remove('show');
    preview.classList.add('show');
    status.textContent = 'Ready';
    toast('Image loaded: ' + file.name, 'ok');
  };
  reader.onerror = () => {
    uploading.classList.remove('show');
    toast('Failed to read image file.', 'err');
  };
  reader.readAsDataURL(file);
}

function clearImage() {
  window._uploadedImgBase64 = '';
  document.getElementById('img-preview').classList.remove('show');
  document.getElementById('img-preview-img').src = '';
  const fileInput = document.getElementById('jf-img-file');
  if (fileInput) fileInput.value = '';
}

let _urlPreviewTimer = null;
function previewUrl(val) {
  clearTimeout(_urlPreviewTimer);
  const preview = document.getElementById('img-url-preview');
  const img     = document.getElementById('img-url-preview-img');
  if (!val || !val.startsWith('http')) { preview.classList.remove('show'); return; }
  _urlPreviewTimer = setTimeout(() => {
    img.src = val;
    img.onload  = () => preview.classList.add('show');
    img.onerror = () => preview.classList.remove('show');
  }, 600);
}

function clearUrlPreview() {
  const el = document.getElementById('jf-img');
  if (el) el.value = '';
  document.getElementById('img-url-preview').classList.remove('show');
  document.getElementById('img-url-preview-img').src = '';
}

// ── AUTO-REFRESH ──────────────────────────────────────────────────────
const AUTO_REFRESH_INTERVAL = 30; // seconds
let arSeconds = AUTO_REFRESH_INTERVAL;
let arTimer = null;
let prevInqCount = 0, prevAppCount = 0;

function startAutoRefresh() {
  arSeconds = AUTO_REFRESH_INTERVAL;
  clearInterval(arTimer);
  arTimer = setInterval(async () => {
    arSeconds--;
    if (arSeconds <= 0) {
      arSeconds = AUTO_REFRESH_INTERVAL;
      await silentRefresh();
    }
  }, 1000);
}

async function silentRefresh() {
  try {
    // ── Inquiries: only re-render if data actually changed ──
    const ri = await apiGet('/api/inquiries');
    const newInqs = ri.data || [];
    const inqChanged = JSON.stringify(newInqs) !== JSON.stringify(allInquiries);
    if (newInqs.length > prevInqCount && prevInqCount > 0) {
      const diff = newInqs.length - prevInqCount;
      toast(`New: ${diff} new inquir${diff>1?'ies':'y'} received!`, 'ok');
      const badge = document.getElementById('pending-badge');
      if (badge) { badge.style.animation = 'none'; setTimeout(() => badge.style.animation = '', 10); }
    }
    prevInqCount = newInqs.length;
    if (inqChanged) {
      allInquiries = newInqs;
      renderInquiries();
    }

    // ── Applications: only re-render if data actually changed ──
    const ra = await apiGet('/api/applications');
    const newApps = ra.data || [];
    const appsChanged = JSON.stringify(newApps) !== JSON.stringify(allApplications);
    if (newApps.length > prevAppCount && prevAppCount > 0) {
      const diff = newApps.length - prevAppCount;
      toast(`New: ${diff} new application${diff>1?'s':''} received!`, 'ok');
    }
    prevAppCount = newApps.length;
    if (appsChanged) {
      allApplications = newApps;
      renderApplications();
    }

    // ── Dashboard stats: only update numbers, no full re-render ──
    const rs = await apiGet('/api/stats');
    if (rs?.data) {
      const d = rs.data;
      const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el && el.textContent !== String(val)) el.textContent = val ?? 0;
      };
      setVal('s-inq', d.totalInquiries);
      setVal('s-apps', d.totalApplications);
      setVal('s-pend', d.pendingInquiries);
      setVal('s-jobs', d.jobStats?.length);
      const pb = document.getElementById('pending-badge');
      if (pb) {
        pb.style.display = d.pendingInquiries > 0 ? '' : 'none';
        pb.textContent = d.pendingInquiries;
      }
    }
  } catch(e) {
    // Silent fail — never show errors during auto-refresh
    console.warn('[AUTO-REFRESH]', e.message);
  }
}

// ── MODAL HELPERS ────────────────────────────────────────────────────
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
document.querySelectorAll('.modal-bg').forEach(bg => bg.addEventListener('click', e => { if (e.target === bg) bg.classList.add('hidden'); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') document.querySelectorAll('.modal-bg:not(.hidden)').forEach(m => m.classList.add('hidden')); });

// ── PAGINATION ───────────────────────────────────────────────────────
function renderPagination(containerId, current, total, cb) {
  const el = document.getElementById(containerId);
  if (total <= 1) { el.innerHTML = ''; return; }
  const start = (current-1)*PAGE_SIZE+1;
  const end = Math.min(current*PAGE_SIZE, (allInquiries.length||allApplications.length));
  el.innerHTML = `
    <span class="page-info">Page ${current} of ${total}</span>
    <div class="page-btns">
      <button class="page-btn" onclick="(${cb})(${current-1})" ${current<=1?'disabled':''}>← Prev</button>
      ${Array.from({length:Math.min(total,5)},(_,i)=>i+Math.max(1,current-2)).filter(p=>p<=total).map(p=>`<button class="page-btn ${p===current?'active':''}" onclick="(${cb})(${p})">${p}</button>`).join('')}
      <button class="page-btn" onclick="(${cb})(${current+1})" ${current>=total?'disabled':''}>Next →</button>
    </div>`;
}

// ── LOGOUT ───────────────────────────────────────────────────────────
function doLogout() {
  sessionStorage.removeItem('jc_admin_token');
  TOKEN = '';
  document.getElementById('app').classList.remove('show');
  document.getElementById('login-screen').classList.remove('hidden');
  document.getElementById('token-input').value = '';
  document.getElementById('login-err').textContent = '';
}

// ── TOAST ────────────────────────────────────────────────────────────
function toast(msg, type='info') {
  const wrap = document.getElementById('toast-wrap');
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.textContent = msg;
  t.onclick = () => t.remove();
  wrap.appendChild(t);
  setTimeout(() => t.remove(), 4000);
}


// ── THEME ─────────────────────────────────────────────────────────────
const THEMES = ['default','light','dark'];
const THEME_ICONS = {
  default: `<svg class="show" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>`,
  light:   `<svg class="show" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`,
  dark:    `<svg class="show" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>`
};
const THEME_LABELS = { default:'Default', light:'Light', dark:'Dark' };
let currentTheme = 'default';

function setTheme(theme) {
  const html = document.documentElement;
  if (theme === 'default') html.removeAttribute('data-theme');
  else html.setAttribute('data-theme', theme);
  currentTheme = theme;
  localStorage.setItem('jc_admin_theme', theme);
  updateThemeBtn(theme);
}

function updateThemeBtn(theme) {
  const btn = document.getElementById('theme-cycle-btn');
  if (!btn) return;
  btn.innerHTML = THEME_ICONS[theme] || THEME_ICONS.default;
  btn.title = `Theme: ${THEME_LABELS[theme]} — click to switch`;
}

function cycleTheme() {
  const btn = document.getElementById('theme-cycle-btn');
  const idx = THEMES.indexOf(currentTheme);
  const next = THEMES[(idx + 1) % THEMES.length];
  // Animate
  if (btn) {
    btn.classList.add('spin');
    setTimeout(() => btn.classList.remove('spin'), 420);
  }
  setTheme(next);
  toast(`Theme: ${THEME_LABELS[next]}`, 'info');
}

function loadTheme() {
  const saved = localStorage.getItem('jc_admin_theme') || 'default';
  currentTheme = saved;
  if (saved === 'default') document.documentElement.removeAttribute('data-theme');
  else document.documentElement.setAttribute('data-theme', saved);
  // Set icon after DOM ready
  setTimeout(() => updateThemeBtn(saved), 0);
}

loadTheme();

// ── UTILS ────────────────────────────────────────────────────────────
function esc(s) { return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function fmtDate(d) {
  if (!d) return '—';
  try { return new Date(d).toLocaleDateString('en-PH',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'}); }
  catch { return d; }
}
</script>
</body>
</html>
