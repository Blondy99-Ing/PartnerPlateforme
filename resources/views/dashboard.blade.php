<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fleetra — Live Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Rajdhani:wght@400;500;600;700&family=Lato:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
/* ════ DESIGN TOKENS ════ */
:root {
  font-size:16px;
  --font-logo:'Orbitron',sans-serif; --font-display:'Rajdhani',system-ui,sans-serif;
  --font-body:'Lato',ui-sans-serif,system-ui,sans-serif; --font-mono:ui-monospace,'SFMono-Regular',Consolas,monospace;
  --color-primary:#F58220; --color-primary-hover:#E07318; --color-primary-dark:#C45E00;
  --color-primary-light:rgba(245,130,32,.12); --color-primary-border:rgba(245,130,32,.30);
  --color-success:#16a34a; --color-success-bg:rgba(22,163,74,.12);
  --color-error:#dc2626; --color-error-bg:rgba(220,38,38,.12);
  --color-warning:#d97706; --color-warning-bg:rgba(217,119,6,.12);
  --color-info:#2563eb; --color-info-bg:rgba(37,99,235,.12);
  --r-xs:2px; --r-sm:4px; --r-md:6px; --r-lg:8px; --r-xl:12px; --r-pill:9999px;
  --shadow-sm:0 2px 6px rgba(0,0,0,.18); --shadow-md:0 4px 16px rgba(0,0,0,.25);
  --shadow-lg:0 8px 32px rgba(0,0,0,.40); --shadow-xl:0 20px 60px rgba(0,0,0,.55);
  --focus-ring:0 0 0 3px rgba(245,130,32,.40);
}
[data-theme="dark"] {
  --color-bg:#0d1117; --color-bg-subtle:#161b22; --color-card:#1c2333;
  --color-text:#e6edf3; --color-text-muted:#8b949e; --color-secondary:#b0bec5;
  --color-border-subtle:#30363d; --color-border:#484f58;
  --color-input-bg:#21262d; --color-input-border:#30363d;
  --map-label-color:rgba(255,255,255,.28); --map-bg:#18251A;
  --green:#16a34a; --green-bg:rgba(22,163,74,.12);
  --yellow:#d97706; --yellow-bg:rgba(217,119,6,.12);
  --red:#dc2626; --red-bg:rgba(220,38,38,.12);
  --blue:#2563eb; --blue-bg:rgba(37,99,235,.12);
  --gray:#6b7280; --orange:#F58220; --og-glow:rgba(245,130,32,.20);
  --muted:#8b949e; --dim:#4A5568;
}
[data-theme="light"] {
  --color-bg:#f0f2f5; --color-bg-subtle:#ffffff; --color-card:#ffffff;
  --color-text:#0f172a; --color-text-muted:#64748b; --color-secondary:#475569;
  --color-border-subtle:#e2e8f0; --color-border:#cbd5e1;
  --color-input-bg:#ffffff; --color-input-border:#cbd5e1;
  --map-label-color:rgba(0,0,0,.45); --map-bg:#d6e8d0;
  --green:#16a34a; --green-bg:rgba(22,163,74,.10);
  --yellow:#b45309; --yellow-bg:rgba(180,83,9,.10);
  --red:#dc2626; --red-bg:rgba(220,38,38,.10);
  --blue:#1d4ed8; --blue-bg:rgba(29,78,216,.10);
  --gray:#6b7280; --orange:#F58220; --og-glow:rgba(245,130,32,.15);
  --muted:#64748b; --dim:#94a3b8;
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;height:100%;overflow:hidden}
body{font-family:var(--font-body);font-size:13px;background:var(--color-bg);color:var(--color-text);-webkit-font-smoothing:antialiased;transition:background .25s,color .25s}
:focus{outline:none}
:focus-visible{outline:2px solid var(--color-primary);outline-offset:2px}
input:focus,select:focus{outline:none;border-color:var(--color-primary)!important;box-shadow:var(--focus-ring)}

@keyframes pulse{0%,100%{opacity:1}50%{opacity:.25}}
@keyframes dropIn{from{opacity:0;transform:translateY(-5px)}to{opacity:1;transform:translateY(0)}}
@keyframes dashMove{to{stroke-dashoffset:-24}}
@keyframes replayPulse{0%,100%{transform:scale(1)}50%{transform:scale(1.3)}}
@keyframes slideIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes contextBanner{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
@keyframes statFlash{0%{opacity:.4;transform:scale(.9)}100%{opacity:1;transform:scale(1)}}
@keyframes popIn{from{opacity:0;transform:scale(.85)}to{opacity:1;transform:scale(1)}}

.app{display:flex;flex-direction:column;height:100vh;width:100vw}

/* TOPNAV */
.topnav{height:52px;flex-shrink:0;background:var(--color-bg-subtle);border-bottom:1px solid var(--color-border-subtle);display:flex;align-items:center;padding:0 14px;gap:4px;position:relative;z-index:200}
.brand{display:flex;align-items:center;gap:9px;padding-right:14px;border-right:1px solid var(--color-border-subtle);margin-right:8px}
.brand-icon{width:32px;height:32px;background:var(--color-primary);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 0 14px var(--og-glow);flex-shrink:0}
.brand-name{font-family:var(--font-logo);font-weight:800;font-size:14px;letter-spacing:.06em;color:var(--color-primary)}
/* SUPPRIMÉ : .brand-tag — plus de "LIVE" à gauche */
.nav-menu{display:flex;gap:2px}
.nav-item{position:relative}
.nav-btn{display:flex;align-items:center;gap:5px;padding:6px 10px;border-radius:var(--r-md);cursor:pointer;color:var(--color-text-muted);font-family:var(--font-display);font-size:12px;font-weight:600;letter-spacing:.02em;border:none;background:none;transition:all .15s}
.nav-btn:hover,.nav-btn.open{background:rgba(128,128,128,.1);color:var(--color-text)}
.nav-arr{font-size:8px;opacity:.4;transition:transform .2s}
.nav-btn.open .nav-arr{transform:rotate(180deg)}
.dropdown{position:absolute;top:calc(100% + 6px);left:0;min-width:215px;background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:5px;box-shadow:var(--shadow-xl);display:none;z-index:400;animation:dropIn .13s ease}
.dropdown.open{display:block}
.dd-sec{font-family:var(--font-display);font-size:9px;font-weight:700;color:var(--dim);text-transform:uppercase;letter-spacing:.10em;padding:7px 9px 3px}
.dd-it{display:flex;align-items:center;gap:9px;padding:8px 9px;border-radius:var(--r-md);cursor:pointer;color:var(--color-text-muted);font-family:var(--font-display);font-size:12px;font-weight:500;transition:all .12s}
.dd-it:hover{background:var(--color-primary-light);color:var(--color-text)}
.dd-ic{width:26px;height:26px;border-radius:var(--r-sm);background:rgba(128,128,128,.1);display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.dd-lb{flex:1}.dd-bd{background:var(--red);color:#fff;font-size:9px;font-weight:700;padding:1px 6px;border-radius:var(--r-pill)}
.dd-bd.ok{background:var(--green-bg);color:var(--green)}.dd-sp{height:1px;background:var(--color-border-subtle);margin:3px 0}
.nav-right{margin-left:auto;display:flex;align-items:center;gap:8px}
.live-pill{display:flex;align-items:center;gap:5px;background:var(--green-bg);border:1px solid rgba(22,163,74,.2);border-radius:var(--r-pill);padding:4px 10px;font-family:var(--font-display);font-size:11px;font-weight:600;color:var(--green)}
.ldot{width:6px;height:6px;background:var(--green);border-radius:50%;animation:pulse 1.4s infinite}
.clock{font-family:var(--font-mono);font-size:11px;color:var(--color-text-muted);background:rgba(128,128,128,.08);padding:4px 9px;border-radius:var(--r-md);border:1px solid var(--color-border-subtle)}
.notif-wrap{position:relative}
.notif-btn{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:var(--r-md);background:rgba(128,128,128,.08);border:1px solid var(--color-border-subtle);cursor:pointer;font-size:15px;transition:all .15s}
.notif-btn:hover{background:var(--color-primary-light);border-color:var(--color-primary-border)}
.notif-badge{position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:var(--red);border-radius:50%;border:2px solid var(--color-bg-subtle);font-size:8px;font-weight:800;color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--font-display)}

/* ══ USER CHIP + PROFIL DROPDOWN ══ */
.user-chip-wrap{position:relative}
.user-chip{display:flex;align-items:center;gap:7px;cursor:pointer;padding:3px 10px 3px 4px;background:rgba(128,128,128,.08);border:1px solid var(--color-border-subtle);border-radius:var(--r-pill);transition:all .15s}
.user-chip:hover,.user-chip.open{background:var(--color-primary-light);border-color:var(--color-primary-border)}
.user-av{width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--color-primary),#c45e00);display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--font-display);font-size:9px;font-weight:800}
.user-dropdown{position:absolute;top:calc(100% + 8px);right:0;min-width:240px;background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:5px;box-shadow:var(--shadow-xl);display:none;z-index:500;animation:dropIn .13s ease}
.user-dropdown.open{display:block}
.user-dd-header{padding:10px 10px 8px;border-bottom:1px solid var(--color-border-subtle);margin-bottom:4px}
.user-dd-name{font-family:var(--font-display);font-weight:700;font-size:13px;color:var(--color-text)}
.user-dd-role{font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin-top:1px}
.user-dd-plan{display:inline-flex;align-items:center;gap:3px;margin-top:4px;background:var(--color-primary-light);border:1px solid var(--color-primary-border);border-radius:var(--r-pill);padding:2px 8px;font-family:var(--font-display);font-size:9px;font-weight:700;color:var(--color-primary)}

/* ══ THEME TOGGLE ══ */
.theme-toggle{display:flex;align-items:center;gap:6px;cursor:pointer;padding:4px 8px;border-radius:var(--r-md);background:rgba(128,128,128,.08);border:1px solid var(--color-border-subtle);transition:all .15s}
.theme-toggle:hover{background:var(--color-primary-light);border-color:var(--color-primary-border)}
.toggle-track{position:relative;width:32px;height:17px;background:var(--color-border);border-radius:var(--r-pill);transition:background .3s}
.toggle-track.on{background:var(--color-primary)}
.toggle-thumb{position:absolute;top:2px;left:2px;width:13px;height:13px;background:#fff;border-radius:50%;box-shadow:0 1px 3px rgba(0,0,0,.3);transition:transform .3s}
.toggle-track.on .toggle-thumb{transform:translateX(15px)}
.toggle-label{font-family:var(--font-display);font-size:10px;font-weight:600;color:var(--color-text-muted);letter-spacing:.04em;white-space:nowrap}

.body{display:flex;flex:1;overflow:hidden}

/* CONTEXT BANNER */
.context-banner{display:none;align-items:center;gap:8px;padding:5px 10px;background:var(--color-primary-light);border-bottom:1px solid var(--color-primary-border);animation:contextBanner .2s ease;flex-shrink:0}
.context-banner.visible{display:flex}
.cb-av{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--font-display);font-size:9px;font-weight:800;flex-shrink:0}
.cb-name{font-family:var(--font-display);font-size:11px;font-weight:700;color:var(--color-primary);flex:1}
.cb-veh{font-family:var(--font-display);font-size:10px;color:var(--color-text-muted)}
.cb-clear{font-family:var(--font-display);font-size:10px;font-weight:700;color:var(--color-text-muted);cursor:pointer;background:rgba(128,128,128,.1);border:none;padding:2px 7px;border-radius:var(--r-pill);transition:all .15s}
.cb-clear:hover{background:var(--red-bg);color:var(--red)}

/* ════ LEFT PANEL ════ */
.left-panel{width:33.333%;min-width:280px;max-width:480px;flex-shrink:0;background:var(--color-bg-subtle);border-right:1px solid var(--color-border-subtle);display:flex;flex-direction:column;overflow:hidden;transition:background .25s,border-color .25s}

.panel-tabs{display:flex;padding:6px 6px 0;gap:2px;border-bottom:1px solid var(--color-border-subtle);flex-shrink:0}
.ptab{flex:1;padding:7px 4px;text-align:center;font-family:var(--font-display);font-size:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--dim);cursor:pointer;border-radius:var(--r-sm) var(--r-sm) 0 0;border-bottom:2px solid transparent;transition:all .15s;display:flex;align-items:center;justify-content:center;gap:4px}
.ptab:hover{color:var(--color-text-muted)}.ptab.active{color:var(--color-primary);border-bottom-color:var(--color-primary);background:var(--color-primary-light)}
.ptab-cnt{background:var(--red);color:#fff;font-family:var(--font-display);font-size:8px;font-weight:800;padding:0 4px;border-radius:var(--r-pill);min-width:14px;text-align:center}

/* ══ SEARCH ZONE avec bouton clear ══ */
.search-zone{padding:8px 8px 0;flex-shrink:0}
.search-wrap{position:relative;margin-bottom:6px}
.search-ic{position:absolute;left:9px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--dim);pointer-events:none}
.search-inp{width:100%;background:var(--color-input-bg);border:1px solid var(--color-input-border);border-radius:var(--r-md);padding:7px 30px 7px 28px;color:var(--color-text);font-family:var(--font-body);font-size:12px;outline:none;transition:border .15s}
.search-inp::placeholder{color:var(--dim)}
.search-clear{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:18px;height:18px;border-radius:50%;background:var(--color-border);border:none;color:var(--color-text-muted);cursor:pointer;display:none;align-items:center;justify-content:center;font-size:10px;font-family:var(--font-body);font-weight:700;transition:all .15s;line-height:1}
.search-clear:hover{background:var(--red-bg);color:var(--red)}
.search-clear.visible{display:flex}

/* ══ SHOW ALL BAR ══ */
.show-all-bar{
  display:none;
  align-items:center;justify-content:space-between;
  padding:6px 10px;
  background:linear-gradient(90deg,var(--color-primary-light),transparent);
  border-bottom:1px solid var(--color-primary-border);
  flex-shrink:0;
  animation:contextBanner .2s ease;
}
.show-all-bar.visible{display:flex}
.sab-label{font-family:var(--font-display);font-size:10px;font-weight:700;color:var(--color-primary);letter-spacing:.03em}
.sab-btn{font-family:var(--font-display);font-size:10px;font-weight:700;color:#fff;background:var(--color-primary);border:none;padding:3px 10px;border-radius:var(--r-pill);cursor:pointer;transition:all .15s;letter-spacing:.03em}
.sab-btn:hover{background:var(--color-primary-hover)}

/* Quick filters */
.qfilters{display:flex;gap:4px;flex-wrap:wrap;padding:0 8px 6px;flex-shrink:0}
.qf{font-family:var(--font-display);font-size:10px;font-weight:600;letter-spacing:.02em;padding:3px 8px;border-radius:var(--r-pill);cursor:pointer;border:1px solid var(--color-border-subtle);color:var(--color-text-muted);background:transparent;transition:all .12s;white-space:nowrap}
.qf:hover{border-color:var(--color-primary);color:var(--color-primary)}.qf.active{background:var(--color-primary-light);border-color:var(--color-primary);color:var(--color-primary)}
.qf.qg{border-color:rgba(22,163,74,.3);color:var(--green)}.qf.qg.active{background:var(--green-bg);border-color:var(--green)}
.qf.qy{border-color:rgba(217,119,6,.3);color:var(--yellow)}.qf.qy.active{background:var(--yellow-bg);border-color:var(--yellow)}
.qf.qr{border-color:rgba(220,38,38,.3);color:var(--red)}.qf.qr.active{background:var(--red-bg);border-color:var(--red)}
.qf.qgr{border-color:rgba(107,114,128,.3);color:var(--gray)}.qf.qgr.active{background:rgba(107,114,128,.12);border-color:var(--gray)}

/* Stats strip */
.stats-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:4px;padding:0 8px 8px;flex-shrink:0}
.sc{padding:7px 4px;border-radius:var(--r-lg);text-align:center;cursor:pointer;transition:all .15s;border:1px solid transparent;position:relative}
.sc:hover{transform:translateY(-1px)}
.sc.sg{background:var(--green-bg);border-color:rgba(22,163,74,.2)}
.sc.sy{background:var(--yellow-bg);border-color:rgba(217,119,6,.2)}
.sc.sr{background:var(--red-bg);border-color:rgba(220,38,38,.2)}
.sc.sgr{background:rgba(107,114,128,.1);border-color:rgba(107,114,128,.2)}
.sn{font-family:var(--font-display);font-weight:700;font-size:18px;line-height:1;transition:all .3s}
.sn.g{color:var(--green)}.sn.y{color:var(--yellow)}.sn.r{color:var(--red)}.sn.gr{color:var(--gray)}
.sl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:2px;letter-spacing:.03em}
.sn.updated{animation:statFlash .35s ease}

/* Driver stats bar */
.driver-stats-bar{display:none;margin:0 8px 8px;background:var(--color-card);border:1px solid var(--color-primary-border);border-radius:var(--r-lg);padding:10px;animation:fadeIn .25s ease;flex-shrink:0}
.driver-stats-bar.visible{display:block}
.dsb-title{font-family:var(--font-display);font-size:9px;font-weight:700;letter-spacing:.10em;text-transform:uppercase;color:var(--color-primary);margin-bottom:8px;display:flex;align-items:center;gap:5px}
.dsb-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:5px}
.dsb-item{text-align:center;background:rgba(128,128,128,.05);border-radius:var(--r-md);padding:6px 4px;cursor:pointer;transition:all .15s;border:1px solid transparent}
.dsb-item:hover{border-color:var(--color-primary-border);background:var(--color-primary-light)}
.dsb-val{font-family:var(--font-display);font-weight:700;font-size:15px;line-height:1;transition:all .3s}
.dsb-lbl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:2px;letter-spacing:.03em;text-transform:uppercase}
.dsb-row2{display:grid;grid-template-columns:repeat(2,1fr);gap:5px;margin-top:5px}
.dsb-score{text-align:center;border-radius:var(--r-md);padding:5px 4px}
.dsb-score-val{font-family:var(--font-display);font-weight:700;font-size:13px;line-height:1}
.dsb-score-lbl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:1px;letter-spacing:.03em}

/* Panel content */
.panel-content{flex:1;overflow-y:auto;padding-bottom:10px;min-height:0}
.panel-content::-webkit-scrollbar{width:2px}
.panel-content::-webkit-scrollbar-thumb{background:var(--color-border);border-radius:10px}
.tab-pane{display:none;flex-direction:column;flex:1;overflow:hidden;min-height:0}
.tab-pane.active{display:flex}

/* Vehicle items */
.vi{padding:10px;cursor:pointer;transition:all .12s;border-left:3px solid transparent;flex-shrink:0}
.vi:hover{background:rgba(128,128,128,.05)}.vi.sel{background:var(--color-primary-light);border-left-color:var(--color-primary)}
.vi.dimmed{opacity:.35;filter:grayscale(.5)}
.vh{display:flex;align-items:center;justify-content:space-between;margin-bottom:2px}
.vn{font-family:var(--font-display);font-weight:700;font-size:12px;letter-spacing:.02em}
.vs{font-size:10px;color:var(--color-text-muted);margin-bottom:2px;font-family:var(--font-body)}
.vdl{display:flex;align-items:center;gap:5px;margin-bottom:5px;flex-wrap:wrap}
.ph{font-family:var(--font-mono);font-size:9px;color:var(--color-primary);background:var(--color-primary-light);padding:2px 6px;border-radius:var(--r-sm);cursor:pointer;transition:all .15s;white-space:nowrap}
.ph:hover{background:var(--color-primary);color:#fff}
.vtags{display:flex;gap:4px;flex-wrap:wrap}
.tg{display:inline-flex;align-items:center;gap:2px;font-family:var(--font-display);font-size:9px;font-weight:600;padding:2px 6px;border-radius:var(--r-pill)}
.tg.g{background:var(--green-bg);color:var(--green)}.tg.y{background:var(--yellow-bg);color:var(--yellow)}
.tg.r{background:var(--red-bg);color:var(--red)}.tg.gr{background:rgba(107,114,128,.12);color:var(--gray)}
.tg.o{background:var(--color-primary-light);color:var(--color-primary)}.tg.b{background:var(--blue-bg);color:var(--blue)}
.sd{width:7px;height:7px;border-radius:50%}
.sd.g{background:var(--green);animation:pulse 1.6s infinite}.sd.y{background:var(--yellow)}
.sd.gr{background:var(--gray)}.sd.r{background:var(--red);animation:pulse .9s infinite}
.val{font-family:var(--font-display);font-size:9px;font-weight:600;color:var(--red);cursor:pointer;margin-top:3px;display:inline-block}
.val:hover{color:var(--color-primary);text-decoration:underline}

/* Trip items */
.trip-toolbar{padding:5px 8px;display:flex;align-items:center;gap:4px;border-bottom:1px solid var(--color-border-subtle);flex-shrink:0}
.tc-lbl{font-family:var(--font-display);font-size:11px;color:var(--color-text-muted);font-weight:600;flex:1}
.tc-ctx{font-family:var(--font-display);font-size:10px;font-weight:700;color:var(--color-primary);padding:1px 7px;border-radius:var(--r-pill);background:var(--color-primary-light);border:1px solid var(--color-primary-border)}
.srt{font-family:var(--font-display);font-size:10px;font-weight:600;color:var(--color-text-muted);background:rgba(128,128,128,.08);border:1px solid var(--color-border-subtle);border-radius:var(--r-sm);padding:3px 7px;cursor:pointer;transition:all .12s}
.srt:hover{color:var(--color-text)}.srt.active{color:var(--color-primary);border-color:var(--color-primary-border)}
.ti{padding:9px 10px;cursor:pointer;transition:all .12s;border-left:3px solid transparent;flex-shrink:0}
.ti:hover{background:rgba(128,128,128,.05)}.ti.sel{background:var(--color-primary-light);border-left-color:var(--color-primary)}

/* Date filter */
.datetime-filter{padding:8px 8px 2px;flex-shrink:0}
.date-range-bar{display:flex;align-items:center;gap:4px;margin-bottom:4px}
.dr-input{flex:1;background:var(--color-input-bg);border:1px solid var(--color-input-border);border-radius:var(--r-md);padding:5px 7px;color:var(--color-text);font-family:var(--font-mono);font-size:10px;outline:none;cursor:pointer;min-width:0}
.dr-sep{font-size:10px;color:var(--dim);flex-shrink:0}
.time-range-bar{display:flex;align-items:center;gap:4px;margin-bottom:4px}
.tr-label{font-family:var(--font-display);font-size:9px;font-weight:700;color:var(--dim);letter-spacing:.06em;text-transform:uppercase;white-space:nowrap}
.dr-shortcuts{display:flex;gap:3px;padding:0 0 4px;flex-wrap:wrap}
.dr-sh{font-family:var(--font-display);font-size:9px;font-weight:600;padding:3px 7px;border-radius:var(--r-pill);background:transparent;border:1px solid var(--color-border-subtle);color:var(--color-text-muted);cursor:pointer;transition:all .12s}
.dr-sh:hover,.dr-sh.active{background:var(--color-primary-light);border-color:var(--color-primary);color:var(--color-primary)}
.filter-actions{display:flex;gap:4px;padding:0 0 4px}
.fa-btn{flex:1;font-family:var(--font-display);font-size:10px;font-weight:700;padding:5px;border-radius:var(--r-md);cursor:pointer;transition:all .15s;text-align:center;letter-spacing:.03em}
.fa-btn.primary{background:var(--color-primary);color:#fff;border:none}.fa-btn.primary:hover{background:var(--color-primary-hover)}
.fa-btn.secondary{background:transparent;color:var(--color-text-muted);border:1px solid var(--color-border-subtle)}.fa-btn.secondary:hover{background:rgba(128,128,128,.1);color:var(--color-text)}
.fa-btn.replay{background:var(--blue-bg);color:var(--blue);border:1px solid rgba(37,99,235,.3)}.fa-btn.replay:hover{background:var(--color-info);color:#fff;border-color:var(--color-info)}

/* Alert items */
.asumm{display:grid;grid-template-columns:1fr 1fr;gap:5px;padding:8px 8px 4px;flex-shrink:0}
.asc{background:rgba(128,128,128,.05);border:1px solid var(--color-border-subtle);border-radius:var(--r-lg);padding:6px 8px;text-align:center;cursor:pointer;transition:all .12s}
.asc:hover{background:rgba(128,128,128,.1)}
.ascn{font-family:var(--font-display);font-weight:700;font-size:18px;transition:all .3s}
.ascl{font-family:var(--font-display);font-size:9px;color:var(--color-text-muted);margin-top:1px}
.aflts{display:flex;gap:3px;padding:0 8px 6px;flex-wrap:wrap;flex-shrink:0}
.alert-ctx-banner{display:none;margin:0 8px 6px;padding:6px 9px;background:var(--color-primary-light);border:1px solid var(--color-primary-border);border-radius:var(--r-md);font-family:var(--font-display);font-size:10px;font-weight:600;color:var(--color-primary);align-items:center;gap:6px;flex-shrink:0}
.alert-ctx-banner.visible{display:flex}
.acb-clear{margin-left:auto;cursor:pointer;font-size:9px;opacity:.7;font-weight:700}
.acb-clear:hover{opacity:1}
.ai{padding:9px 10px;cursor:pointer;transition:all .12s;border-left:3px solid transparent;display:flex;gap:8px;align-items:flex-start;flex-shrink:0}
.ai:hover{background:rgba(128,128,128,.05)}
.ai.cr{border-left-color:var(--red)}.ai.wa{border-left-color:var(--yellow)}.ai.of{border-left-color:var(--gray)}
.aicn{width:28px;height:28px;border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
.aicn.cr{background:var(--red-bg)}.aicn.wa{background:var(--yellow-bg)}.aicn.of{background:rgba(107,114,128,.12)}
.atl{font-family:var(--font-display);font-size:11px;font-weight:600}
.adc{font-size:10px;color:var(--color-text-muted);margin-top:1px;font-family:var(--font-body)}
.atm{font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:2px}
.ago{font-family:var(--font-display);font-size:9px;font-weight:600;color:var(--color-primary);cursor:pointer;margin-top:3px}
.ago:hover{text-decoration:underline}.asep{height:1px;background:var(--color-border-subtle)}

/* ════ MAP AREA ════ */
.map-area{flex:1;position:relative;overflow:hidden;background:var(--map-bg)}
.map-layer{position:absolute;inset:0;width:100%;height:100%;transition:opacity .4s}
.map-layer.hidden{opacity:0;pointer-events:none}
.map-svg{position:absolute;inset:0;width:100%;height:100%}
.mlbl{position:absolute;font-family:var(--font-display);font-size:10px;font-weight:700;color:var(--map-label-color);text-transform:uppercase;letter-spacing:.08em;pointer-events:none;transition:color .25s}
.sat-overlay{position:absolute;inset:0;background:linear-gradient(135deg,#1a2e0f 0%,#2d4a18 15%,#1e3812 30%,#324d1a 45%,#253e10 60%,#3a5520 75%,#1c2e0d 90%,#2a4815 100%);background-size:200px 200px}
.sat-overlay::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 20% 30%,rgba(80,120,40,.3) 0%,transparent 50%),radial-gradient(ellipse at 70% 60%,rgba(60,100,30,.3) 0%,transparent 45%),radial-gradient(ellipse at 45% 80%,rgba(100,140,60,.2) 0%,transparent 40%)}
.hybrid-overlay{position:absolute;inset:0}
.hybrid-overlay .sat-base{position:absolute;inset:0;background:linear-gradient(135deg,#1a2e0f 0%,#2d4a18 15%,#1e3812 30%,#324d1a 45%,#253e10 60%,#3a5520 75%,#1c2e0d 90%,#2a4815 100%);opacity:.85}
.terrain-overlay{position:absolute;inset:0;background:linear-gradient(160deg,#3d5a2a 0%,#4a6e35 20%,#2e4520 35%,#5a7840 50%,#3a5528 65%,#628040 80%,#455e30 95%,#3d5a2a 100%)}
.terrain-overlay::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(45deg,transparent,transparent 30px,rgba(255,255,255,.02) 30px,rgba(255,255,255,.02) 60px)}

/* ══ MAP TYPE ══ */
.map-type-wrap{position:absolute;top:12px;left:12px;z-index:35;display:flex;flex-direction:column;gap:5px;align-items:flex-start}
.map-type-btn{width:36px;height:36px;background:rgba(22,27,38,.92);backdrop-filter:blur(12px);border:1px solid var(--color-border);border-radius:var(--r-lg);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:17px;transition:all .15s;box-shadow:var(--shadow-sm)}
[data-theme="light"] .map-type-btn{background:rgba(255,255,255,.92)}
.map-type-btn:hover{border-color:var(--color-primary-border);background:var(--color-primary-light)}
.map-type-dropdown{position:absolute;top:calc(100% + 6px);left:0;background:rgba(22,27,38,.96);backdrop-filter:blur(16px);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:5px;box-shadow:var(--shadow-xl);display:none;z-index:100;min-width:140px;animation:dropIn .15s ease}
[data-theme="light"] .map-type-dropdown{background:rgba(255,255,255,.97)}
.map-type-dropdown.open{display:block}
.mtd-item{display:flex;align-items:center;gap:9px;padding:7px 10px;border-radius:var(--r-md);cursor:pointer;font-family:var(--font-display);font-size:11px;font-weight:600;color:var(--color-text-muted);transition:all .12s;letter-spacing:.02em}
.mtd-item:hover{background:var(--color-primary-light);color:var(--color-text)}
.mtd-item.active{color:var(--color-primary);background:var(--color-primary-light)}
.mtd-ic{width:24px;height:24px;border-radius:var(--r-sm);background:rgba(128,128,128,.12);display:flex;align-items:center;justify-content:center;font-size:12px}
.mtd-check{margin-left:auto;font-size:10px;color:var(--color-primary);display:none}
.mtd-item.active .mtd-check{display:block}

/* ══ REOPEN TRIP BTN ══ */
.reopen-trip-btn{width:36px;height:36px;background:var(--color-primary);backdrop-filter:blur(12px);border:1px solid var(--color-primary-border);border-radius:var(--r-lg);display:none;align-items:center;justify-content:center;cursor:pointer;font-size:16px;transition:all .2s;box-shadow:0 0 12px var(--og-glow);animation:popIn .25s cubic-bezier(.26,1.6,.5,1);position:relative;}
.reopen-trip-btn.visible{display:flex}
.reopen-trip-btn:hover{transform:scale(1.1);box-shadow:0 0 20px var(--og-glow)}
.reopen-trip-btn-tooltip{position:absolute;left:44px;top:50%;transform:translateY(-50%);background:rgba(22,27,38,.96);color:var(--color-text);font-family:var(--font-display);font-size:10px;font-weight:700;letter-spacing:.04em;padding:4px 9px;border-radius:var(--r-md);border:1px solid var(--color-border);white-space:nowrap;pointer-events:none;opacity:0;transition:opacity .15s;box-shadow:var(--shadow-md);}
.reopen-trip-btn:hover .reopen-trip-btn-tooltip{opacity:1}

/* Pins */
.vpin{position:absolute;cursor:pointer;transition:transform .2s,opacity .3s,filter .3s;transform-origin:50% 100%;z-index:10;display:flex;flex-direction:column;align-items:center}
.vpin:hover{transform:scale(1.15);z-index:22}.vpin.sel{transform:scale(1.2);z-index:24}
.vpin.dimmed{opacity:.1;filter:grayscale(1);pointer-events:none}
.vpb{width:34px;height:34px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid rgba(255,255,255,.88);box-shadow:0 4px 14px rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center}
.vpe{transform:rotate(45deg);font-size:14px}
.vpl{font-family:var(--font-display);font-size:9px;font-weight:700;letter-spacing:.02em;padding:2px 6px;border-radius:var(--r-sm);margin-top:3px;white-space:nowrap;box-shadow:var(--shadow-sm)}
.vpp{position:absolute;top:-3px;right:-3px;width:11px;height:11px;border-radius:50%;border:2px solid var(--color-bg)}

/* Trip path */
.tpsv{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:6;display:none}
.replay-pin{position:absolute;z-index:30;transform:translate(-50%,-50%);display:none;pointer-events:none}
.replay-dot{width:24px;height:24px;background:var(--color-primary);border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 4px rgba(245,130,32,.3);animation:replayPulse 1s infinite}

/* KPI bar */
.mkpibar{position:absolute;top:12px;left:50%;transform:translateX(-50%);display:flex;gap:5px;z-index:40;flex-wrap:wrap;justify-content:center}
.mkpi{background:rgba(22,27,38,.92);backdrop-filter:blur(12px);border:1px solid var(--color-border);border-radius:var(--r-lg);padding:6px 12px;display:flex;align-items:center;gap:6px;font-family:var(--font-display);font-size:11px;font-weight:600;white-space:nowrap;cursor:pointer;transition:all .15s}
[data-theme="light"] .mkpi{background:rgba(255,255,255,.92)}
.mkpi:hover{background:var(--color-primary-light);border-color:var(--color-primary-border)}
.mkpiv{font-family:var(--font-display);font-weight:700;font-size:15px;transition:all .3s}
.mkpi.driver-ctx{border-color:var(--color-primary-border);background:var(--color-primary-light)}

/* Summary widget */
.summary-widget{position:absolute;bottom:56px;left:12px;background:rgba(22,27,38,.92);backdrop-filter:blur(12px);border:1px solid var(--color-border);border-radius:var(--r-lg);padding:8px 10px;z-index:30;min-width:195px;transition:border-color .3s}
[data-theme="light"] .summary-widget{background:rgba(255,255,255,.92)}
.summary-widget.driver-ctx{border-color:var(--color-primary-border)}
.sum-title{font-family:var(--font-display);font-size:9px;font-weight:700;letter-spacing:.10em;text-transform:uppercase;color:var(--color-text-muted);margin-bottom:6px;display:flex;align-items:center;gap:5px}
.sum-grid{display:grid;grid-template-columns:1fr 1fr;gap:5px}
.sum-item{text-align:center}
.sum-val{font-family:var(--font-display);font-weight:700;font-size:14px;color:var(--color-text);line-height:1;transition:all .3s}
.sum-lbl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:1px;letter-spacing:.04em;text-transform:uppercase}

/* Driver popup */
#dpop{position:absolute;top:14px;right:14px;width:254px;background:var(--color-card);backdrop-filter:blur(18px);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:14px;box-shadow:var(--shadow-xl);z-index:50;animation:slideIn .2s ease}
.pclose{position:absolute;top:9px;right:9px;width:20px;height:20px;border-radius:50%;background:rgba(128,128,128,.1);border:none;color:var(--color-text-muted);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:10px;font-family:var(--font-body);transition:all .15s}
.pclose:hover{background:var(--red-bg);color:var(--red)}
.phdr{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.pav{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-family:var(--font-display);font-weight:800;font-size:14px;flex-shrink:0;box-shadow:0 4px 12px rgba(0,0,0,.3)}
.pnm{font-family:var(--font-display);font-weight:700;font-size:13px;line-height:1.2;letter-spacing:.02em}
.pst{font-family:var(--font-display);font-size:10px;font-weight:600;display:flex;align-items:center;gap:4px;margin-top:2px}
.pdt{margin-left:auto;font-family:var(--font-mono);font-size:10px;color:var(--color-text-muted);background:rgba(128,128,128,.1);padding:3px 7px;border-radius:var(--r-sm)}
.pph{display:flex;align-items:center;gap:6px;background:var(--color-primary-light);border:1px solid var(--color-primary-border);border-radius:var(--r-md);padding:6px 9px;margin-bottom:10px;cursor:pointer;transition:all .15s}
.pph:hover{background:rgba(245,130,32,.2)}.pphn{font-family:var(--font-mono);font-size:11px;font-weight:600;color:var(--color-primary);flex:1}
.pgrid{display:grid;grid-template-columns:1fr 1fr;gap:5px;margin-bottom:8px}
.pstat{background:rgba(128,128,128,.06);border-radius:var(--r-md);padding:7px 8px;cursor:pointer;transition:all .15s;border:1px solid transparent}
.pstat:hover{border-color:var(--color-primary-border);background:var(--color-primary-light)}
.psl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);text-transform:uppercase;letter-spacing:.06em;font-weight:600;margin-bottom:2px}
.psv{font-family:var(--font-display);font-weight:700;font-size:17px}
.psu{font-size:10px;font-weight:400;color:var(--color-text-muted)}
.padr{display:flex;align-items:flex-start;gap:5px;font-size:10px;color:var(--color-text-muted);background:rgba(128,128,128,.06);border-radius:var(--r-md);padding:6px 8px;margin-bottom:8px;font-family:var(--font-body)}
.pscts{display:flex;gap:4px}
.psb{flex:1;font-family:var(--font-display);font-size:9px;font-weight:700;letter-spacing:.02em;padding:5px 4px;border-radius:var(--r-md);border:1px solid var(--color-border-subtle);background:rgba(128,128,128,.06);color:var(--color-text-muted);cursor:pointer;text-align:center;transition:all .15s}
.psb:hover{background:var(--color-primary-light);border-color:var(--color-primary-border);color:var(--color-primary)}

/* Trip stats bar */
#tststats{position:absolute;bottom:14px;left:14px;right:14px;background:var(--color-card);backdrop-filter:blur(16px);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:12px 14px;display:none;box-shadow:var(--shadow-lg);z-index:50}
.tshdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.tstl{font-family:var(--font-display);font-weight:700;font-size:13px;letter-spacing:.02em}
.tsph{font-family:var(--font-mono);font-size:10px;color:var(--color-primary);background:var(--color-primary-light);padding:2px 8px;border-radius:var(--r-sm);cursor:pointer;margin-left:8px}
.tscl{background:rgba(128,128,128,.1);border:none;color:var(--color-text-muted);border-radius:var(--r-md);padding:4px 10px;cursor:pointer;font-family:var(--font-display);font-size:10px;font-weight:600}
.tscl:hover{background:rgba(128,128,128,.2)}
.tsgrid{display:grid;grid-template-columns:repeat(5,1fr);gap:6px}
.tscard{background:rgba(128,128,128,.06);border:1px solid var(--color-border-subtle);border-radius:var(--r-md);padding:8px;text-align:center;cursor:pointer;transition:all .15s}
.tscard:hover{border-color:var(--color-primary-border);background:var(--color-primary-light);transform:translateY(-1px)}
.tsval{font-family:var(--font-display);font-weight:700;font-size:17px}
.tslbl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:2px;letter-spacing:.03em}
.tssub{font-size:8px;color:var(--dim);margin-top:1px;font-family:var(--font-body)}

/* Replay panel */
#replayPanel{position:absolute;bottom:14px;left:14px;right:14px;background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:12px 14px;display:none;box-shadow:var(--shadow-lg);z-index:55;animation:slideIn .2s ease}
.rp-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.rp-title{font-family:var(--font-display);font-weight:700;font-size:13px;letter-spacing:.02em;color:var(--color-primary)}
.rp-close{background:rgba(128,128,128,.1);border:none;color:var(--color-text-muted);border-radius:var(--r-md);padding:3px 9px;cursor:pointer;font-family:var(--font-display);font-size:10px;font-weight:600}
.rp-close:hover{background:var(--red-bg);color:var(--red)}
.rp-info{font-family:var(--font-body);font-size:11px;color:var(--color-text-muted);margin-bottom:10px}
.rp-controls{display:flex;align-items:center;gap:8px;margin-bottom:8px}
.rp-btn{width:32px;height:32px;border-radius:50%;border:1px solid var(--color-border);background:rgba(128,128,128,.08);color:var(--color-text);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:14px;transition:all .15s;flex-shrink:0}
.rp-btn:hover{background:var(--color-primary-light);border-color:var(--color-primary-border);color:var(--color-primary)}
.rp-btn.active{background:var(--color-primary);border-color:var(--color-primary);color:#fff}
.rp-timeline{flex:1;position:relative}
.rp-slider{width:100%;appearance:none;-webkit-appearance:none;height:4px;border-radius:var(--r-pill);background:var(--color-border-subtle);outline:none;cursor:pointer}
.rp-slider::-webkit-slider-thumb{appearance:none;-webkit-appearance:none;width:16px;height:16px;border-radius:50%;background:var(--color-primary);cursor:pointer;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.3)}
.rp-time{font-family:var(--font-mono);font-size:10px;color:var(--color-primary);white-space:nowrap}
.rp-speed{display:flex;align-items:center;gap:4px}
.rp-spd-btn{font-family:var(--font-display);font-size:10px;font-weight:700;padding:3px 7px;border-radius:var(--r-sm);border:1px solid var(--color-border-subtle);background:transparent;color:var(--color-text-muted);cursor:pointer;transition:all .15s}
.rp-spd-btn.active{background:var(--color-primary);color:#fff;border-color:var(--color-primary)}
.rp-spd-btn:hover:not(.active){background:rgba(128,128,128,.1);color:var(--color-text)}
.rp-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:5px}
.rp-stat{background:rgba(128,128,128,.06);border-radius:var(--r-md);padding:6px 8px;text-align:center;border:1px solid var(--color-border-subtle)}
.rp-sv{font-family:var(--font-display);font-weight:700;font-size:15px}
.rp-sl{font-family:var(--font-display);font-size:8px;color:var(--color-text-muted);margin-top:1px;text-transform:uppercase;letter-spacing:.04em}

/* Alert detail */
#adtl{position:absolute;top:14px;right:14px;width:294px;background:var(--color-card);backdrop-filter:blur(18px);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:14px;display:none;z-index:52;box-shadow:var(--shadow-xl);animation:slideIn .2s ease}
.adtl-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.adtl-icon{width:36px;height:36px;border-radius:var(--r-lg);display:flex;align-items:center;justify-content:center;font-size:18px}
.adtl-title-txt{font-family:var(--font-display);font-weight:700;font-size:14px;letter-spacing:.02em}
.adtl-veh{font-size:10px;color:var(--color-text-muted);font-family:var(--font-body)}
.adtl-close{background:rgba(128,128,128,.1);border:none;color:var(--color-text-muted);border-radius:var(--r-md);padding:3px 9px;cursor:pointer;font-family:var(--font-display);font-size:10px;font-weight:600}
.adtl-close:hover{background:var(--red-bg);color:var(--red)}
.adtl-desc{background:rgba(128,128,128,.06);border-radius:var(--r-md);padding:10px;margin-bottom:10px;font-size:11px;line-height:1.6;color:var(--color-text);font-family:var(--font-body)}
.adtl-phone{display:flex;align-items:center;gap:8px;background:var(--color-primary-light);border:1px solid var(--color-primary-border);border-radius:var(--r-md);padding:7px 10px;margin-bottom:10px;cursor:pointer;transition:all .15s}
.adtl-phone:hover{background:rgba(245,130,32,.2)}
.adtl-pnum{font-family:var(--font-mono);font-size:11px;color:var(--color-primary);flex:1;font-weight:600}
.adtl-btns{display:flex;gap:6px}
.btn-ack{flex:1;background:rgba(128,128,128,.08);border:1px solid var(--color-border-subtle);color:var(--color-text-muted);border-radius:var(--r-md);padding:7px;font-family:var(--font-display);font-size:10px;font-weight:700;letter-spacing:.04em;cursor:pointer;transition:all .15s}
.btn-ack:hover{background:rgba(128,128,128,.15);color:var(--color-text)}
.btn-loc{flex:1;background:var(--color-primary);border:none;color:#fff;border-radius:var(--r-md);padding:7px;font-family:var(--font-display);font-size:10px;font-weight:700;letter-spacing:.04em;cursor:pointer;transition:all .15s}
.btn-loc:hover{background:var(--color-primary-hover)}

/* ══ PROFIL DROPDOWN ══ */
.user-dropdown .dd-it.danger:hover{background:var(--red-bg);color:var(--red)}
.user-dropdown .dd-it.danger{color:var(--red)}

/* ══ FOOTER COPYRIGHT ══ */
.footer-legal{
  position:absolute;
  bottom:0;left:0;right:0;
  height:22px;
  background:rgba(13,17,23,.92);
  backdrop-filter:blur(8px);
  border-top:1px solid var(--color-border-subtle);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 14px;
  z-index:100;
  flex-shrink:0;
}
[data-theme="light"] .footer-legal{background:rgba(240,242,245,.95);}
.footer-legal-left{font-family:var(--font-display);font-size:9px;color:var(--dim);letter-spacing:.04em;display:flex;align-items:center;gap:8px}
.footer-legal-right{display:flex;align-items:center;gap:10px}
.footer-link{font-family:var(--font-display);font-size:9px;color:var(--dim);cursor:pointer;letter-spacing:.02em;transition:color .15s;text-decoration:none;white-space:nowrap}
.footer-link:hover{color:var(--color-primary)}
.footer-sep{font-size:9px;color:var(--dim);opacity:.4}

#toast{position:absolute;bottom:32px;left:50%;transform:translateX(-50%);background:var(--green);color:#fff;border-radius:var(--r-xl);padding:9px 16px;font-family:var(--font-display);font-size:12px;font-weight:600;letter-spacing:.02em;display:none;z-index:60;box-shadow:var(--shadow-lg);white-space:nowrap;transition:background .25s}

.mleg{position:absolute;bottom:32px;left:50%;transform:translateX(-50%);background:rgba(22,27,38,.9);backdrop-filter:blur(10px);border:1px solid var(--color-border);border-radius:var(--r-pill);padding:5px 14px;display:flex;gap:12px;font-family:var(--font-display);font-size:10px;font-weight:600;z-index:30;letter-spacing:.02em}
[data-theme="light"] .mleg{background:rgba(255,255,255,.92)}
.legit{display:flex;align-items:center;gap:4px}.legdot{width:8px;height:8px;border-radius:50%}
.mctls{position:absolute;right:12px;bottom:34px;display:flex;flex-direction:column;gap:3px;z-index:30}
.mctrl{width:30px;height:30px;background:rgba(22,27,38,.9);backdrop-filter:blur(10px);border:1px solid var(--color-border);border-radius:var(--r-md);color:var(--color-text-muted);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;font-family:var(--font-display);font-weight:700;transition:all .15s}
[data-theme="light"] .mctrl{background:rgba(255,255,255,.92)}
.mctrl:hover{background:rgba(128,128,128,.2);color:var(--color-text)}

/* ══ MODAL LÉGAL ══ */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:1000;display:none;align-items:center;justify-content:center;backdrop-filter:blur(4px);animation:fadeIn .2s ease}
.modal-overlay.open{display:flex}
.modal-box{background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--r-xl);padding:24px;max-width:560px;width:90%;max-height:80vh;overflow-y:auto;box-shadow:var(--shadow-xl);animation:popIn .25s ease}
.modal-box::-webkit-scrollbar{width:3px}
.modal-box::-webkit-scrollbar-thumb{background:var(--color-border);border-radius:10px}
.modal-title{font-family:var(--font-logo);font-size:14px;font-weight:800;color:var(--color-primary);letter-spacing:.06em;margin-bottom:4px}
.modal-subtitle{font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin-bottom:18px;letter-spacing:.04em;text-transform:uppercase}
.modal-section{margin-bottom:16px}
.modal-section-title{font-family:var(--font-display);font-weight:700;font-size:12px;color:var(--color-text);margin-bottom:6px;letter-spacing:.03em}
.modal-text{font-family:var(--font-body);font-size:11px;color:var(--color-text-muted);line-height:1.7}
.modal-close{margin-top:18px;width:100%;background:var(--color-primary);color:#fff;border:none;border-radius:var(--r-md);padding:9px;font-family:var(--font-display);font-size:11px;font-weight:700;cursor:pointer;letter-spacing:.04em;transition:all .15s}
.modal-close:hover{background:var(--color-primary-hover)}

/* ══ PARAMS MODAL ══ */
.params-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px}
.param-item{background:rgba(128,128,128,.06);border:1px solid var(--color-border-subtle);border-radius:var(--r-lg);padding:12px}
.param-label{font-family:var(--font-display);font-size:9px;font-weight:700;color:var(--color-text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px}
.param-value{font-family:var(--font-display);font-size:13px;font-weight:700;color:var(--color-text)}
.param-toggle-row{display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--color-border-subtle)}
.param-toggle-row:last-child{border-bottom:none}
.param-toggle-lbl{font-family:var(--font-display);font-size:11px;font-weight:600;color:var(--color-text)}
.param-toggle-desc{font-family:var(--font-body);font-size:10px;color:var(--color-text-muted);margin-top:1px}

/* ══ PAIEMENT MODAL ══ */
.plan-badge{display:inline-flex;align-items:center;gap:6px;background:var(--color-primary-light);border:1px solid var(--color-primary-border);border-radius:var(--r-pill);padding:4px 12px;margin-bottom:14px}
.plan-badge-txt{font-family:var(--font-display);font-size:11px;font-weight:700;color:var(--color-primary)}
.invoice-row{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--color-border-subtle);font-family:var(--font-display)}
.invoice-row:last-child{border-bottom:none}
.invoice-date{font-size:10px;color:var(--color-text-muted)}
.invoice-desc{font-size:11px;color:var(--color-text);font-weight:600}
.invoice-amount{font-size:11px;font-weight:700;color:var(--green)}
.invoice-dl{font-size:9px;color:var(--color-primary);cursor:pointer}
.invoice-dl:hover{text-decoration:underline}

@media(max-width:1024px){.left-panel{width:38%;min-width:260px}.tsgrid{grid-template-columns:repeat(3,1fr)}.rp-stats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:768px){.body{flex-direction:column}.left-panel{width:100%;max-width:none;min-width:0;height:45%;border-right:none;border-bottom:1px solid var(--color-border-subtle);flex-shrink:0}.map-area{flex:1;min-height:250px}.nav-menu{display:none}.summary-widget{display:none}.tsgrid{grid-template-columns:repeat(2,1fr)}#dpop{width:calc(100% - 28px)}#adtl{width:calc(100% - 28px)}}
@media(max-width:480px){.topnav{padding:0 8px;gap:2px}.live-pill span:last-child{display:none}.clock{display:none}.user-chip span{display:none}.left-panel{height:50%}.nav-right{gap:4px}.mkpibar{top:8px;gap:3px}.mkpi{padding:4px 7px;font-size:10px}.mkpiv{font-size:13px}}
</style>
</head>
<body>
<div class="app">

<nav class="topnav">
  <div class="brand">
    <div class="brand-icon">🚛</div>
    <div class="brand-name">FLEETRA</div>
    <!-- LIVE tag supprimé ici — un seul "Live" reste dans la nav-right -->
  </div>
  <div class="nav-menu">
    <div class="nav-item">
      <button class="nav-btn" onclick="toggleDD('dd-fl',this)">🚗 Flotte <span class="nav-arr">▾</span></button>
      <div class="dropdown" id="dd-fl">
        <div class="dd-sec">Supervision live</div>
        <div class="dd-it" onclick="switchTab('flotte');closeDD()"><div class="dd-ic">📍</div><div class="dd-lb">Localisation live</div><div class="dd-bd ok">Live</div></div>
        <div class="dd-it" onclick="switchTab('trajets');closeDD()"><div class="dd-ic">🛣️</div><div class="dd-lb">Trajets &amp; historique</div></div>
        <div class="dd-sp"></div>
        <div class="dd-sec">Gestion</div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">🚗</div><div class="dd-lb">Registre véhicules</div></div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">👨‍✈️</div><div class="dd-lb">Chauffeurs &amp; contacts</div></div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">🗺️</div><div class="dd-lb">Zones &amp; Geofencing</div></div>
      </div>
    </div>
    <div class="nav-item">
      <button class="nav-btn" onclick="toggleDD('dd-al',this)">🚨 Alertes <span id="nav-alert-badge" style="background:var(--red);color:#fff;font-family:var(--font-display);font-size:8px;font-weight:800;padding:1px 5px;border-radius:var(--r-pill);">3</span> <span class="nav-arr">▾</span></button>
      <div class="dropdown" id="dd-al">
        <div class="dd-sec">Temps réel</div>
        <div class="dd-it" onclick="switchTab('alertes');closeDD()"><div class="dd-ic">🔴</div><div class="dd-lb">Panel alertes live</div><div class="dd-bd">3</div></div>
        <div class="dd-it" onclick="switchTab('alertes');qFilterAlerts(null,'speed');closeDD()"><div class="dd-ic">⚡</div><div class="dd-lb">Excès vitesse</div><div class="dd-bd">2</div></div>
        <div class="dd-it" onclick="switchTab('alertes');qFilterAlerts(null,'geo');closeDD()"><div class="dd-ic">🔲</div><div class="dd-lb">Geofence</div><div class="dd-bd">1</div></div>
        <div class="dd-sp"></div>
        <div class="dd-sec">Config</div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">⚙️</div><div class="dd-lb">Règles d'alerte</div></div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">📲</div><div class="dd-lb">SMS / Email notifs</div></div>
      </div>
    </div>
    <div class="nav-item">
      <button class="nav-btn" onclick="toggleDD('dd-an',this)">📊 Analytics <span class="nav-arr">▾</span></button>
      <div class="dropdown" id="dd-an">
        <div class="dd-sec">Performance</div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">💰</div><div class="dd-lb">Coûts &amp; Rentabilité</div></div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">⛽</div><div class="dd-lb">Carburant &amp; Fraude</div></div>
        <div class="dd-it" onclick="closeDD()"><div class="dd-ic">🏆</div><div class="dd-lb">Score Chauffeurs</div></div>
      </div>
    </div>
  </div>
  <div class="nav-right">
    <div class="live-pill"><div class="ldot"></div><span>Live</span></div>
    <div class="clock" id="clock">—</div>
    <div class="theme-toggle" onclick="toggleTheme()" title="Mode clair/sombre">
      <span style="font-size:13px" id="theme-icon">🌙</span>
      <div class="toggle-track" id="toggleTrack"><div class="toggle-thumb"></div></div>
      <span class="toggle-label" id="theme-label">SOMBRE</span>
    </div>
    <div class="notif-wrap">
      <div class="notif-btn" onclick="switchTab('alertes')">🔔</div>
      <div class="notif-badge" id="notif-badge">3</div>
    </div>

    <!-- ══ USER CHIP + DROPDOWN PROFIL ══ -->
    <div class="user-chip-wrap">
      <div class="user-chip" id="userChip" onclick="toggleUserDD()">
        <div class="user-av">JP</div>
        <span style="font-family:var(--font-display);font-size:11px;font-weight:600;">Joel PATRICK</span>
        <span style="font-size:8px;color:var(--muted);" id="userChipArr">▾</span>
      </div>
      <div class="user-dropdown" id="userDropdown">
        <div class="user-dd-header">
          <div class="user-dd-name">Joel PATRICK</div>
          <div class="user-dd-role">Administrateur · Fleetra</div>
          <div class="user-dd-plan">⭐ Plan Pro · 5 véhicules</div>
        </div>

        <div class="dd-sec">Mon compte</div>
        <div class="dd-it" onclick="openModal('profileModal')">
          <div class="dd-ic">👤</div><div class="dd-lb">Mon profil</div>
        </div>
        <div class="dd-it" onclick="openModal('paramsModal')">
          <div class="dd-ic">⚙️</div><div class="dd-lb">Paramètres</div>
        </div>
        <div class="dd-it" onclick="openModal('paiementModal')">
          <div class="dd-ic">💳</div><div class="dd-lb">Paiement &amp; Facturation</div>
        </div>
        <div class="dd-sp"></div>
        <div class="dd-sec">Aide</div>
        <div class="dd-it" onclick="toast('📖 Documentation Fleetra')">
          <div class="dd-ic">📖</div><div class="dd-lb">Documentation</div>
        </div>
        <div class="dd-it" onclick="toast('💬 Support Fleetra — chat en ligne')">
          <div class="dd-ic">💬</div><div class="dd-lb">Support technique</div>
        </div>
        <div class="dd-sp"></div>
        <div class="dd-it danger" onclick="toast('👋 Déconnexion en cours...')">
          <div class="dd-ic" style="background:var(--red-bg)">🚪</div><div class="dd-lb">Déconnexion</div>
        </div>
      </div>
    </div>
  </div>
</nav>

<div class="body">
  <!-- ══ LEFT PANEL ══ -->
  <div class="left-panel">

    <!-- Context Banner -->
    <div class="context-banner" id="contextBanner">
      <div class="cb-av" id="cbAv">MP</div>
      <div style="flex:1">
        <div class="cb-name" id="cbName">Michel PARKER</div>
        <div class="cb-veh" id="cbVeh">PROXYM · CE 4521 AK</div>
      </div>
      <button class="cb-clear" onclick="clearContext()">✕ Tout afficher</button>
    </div>

    <div class="panel-tabs">
      <div class="ptab active" id="tab-flotte" onclick="switchTab('flotte')">📍 Flotte</div>
      <div class="ptab" id="tab-trajets" onclick="switchTab('trajets')">🛣️ Trajets</div>
      <div class="ptab" id="tab-alertes" onclick="switchTab('alertes')">🚨 <span class="ptab-cnt" id="alert-tab-cnt">3</span></div>
    </div>

    <div class="search-zone">
      <div class="search-wrap">
        <span class="search-ic">🔍</span>
        <input class="search-inp" id="searchInp" placeholder="Immat., chauffeur, tél..." oninput="doSearch()" aria-label="Rechercher">
        <button class="search-clear" id="searchClear" onclick="clearSearch()" title="Effacer la recherche">✕</button>
      </div>
    </div>

    <!-- ══ PANE: FLOTTE ══ -->
    <div class="tab-pane active" id="pane-flotte">
      <div class="show-all-bar" id="sab-flotte">
        <span class="sab-label" id="sab-flotte-label">Filtre actif</span>
        <button class="sab-btn" onclick="showAllVeh()">← Tous les véhicules</button>
      </div>

      <div class="qfilters" id="vqf">
        <span class="qf active" data-f="all" onclick="qfVeh(this,'all')">Tous (5)</span>
        <span class="qf qg" data-f="moving" onclick="qfVeh(this,'moving')">● Actifs</span>
        <span class="qf qy" data-f="idle" onclick="qfVeh(this,'idle')">● Ralenti</span>
        <span class="qf qgr" data-f="offline" onclick="qfVeh(this,'offline')">● Offline</span>
        <span class="qf qr" data-f="alert" onclick="qfVeh(this,'alert')">🚨 Alerte</span>
      </div>

      <div class="stats-strip" id="statsStrip">
        <div class="sc sg" id="statActif" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=moving]'),'moving')">
          <div class="sn g" id="statActifN">3</div><div class="sl">Actifs</div>
        </div>
        <div class="sc sy" id="statArret" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=idle]'),'idle')">
          <div class="sn y" id="statArretN">1</div><div class="sl">Ralenti</div>
        </div>
        <div class="sc sr" id="statAlert" onclick="switchTab('alertes')">
          <div class="sn r" id="statAlertN">3</div><div class="sl">Alertes</div>
        </div>
        <div class="sc sgr" id="statOffline" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=offline]'),'offline')">
          <div class="sn gr" id="statOfflineN">1</div><div class="sl">Offline</div>
        </div>
      </div>

      <div class="driver-stats-bar" id="driverStatsBar">
        <div class="dsb-title"><span>👤</span> <span id="dsbDriverName">—</span></div>
        <div class="dsb-grid">
          <div class="dsb-item" onclick="switchTab('trajets')"><div class="dsb-val" id="dsbKm" style="color:var(--color-primary)">—</div><div class="dsb-lbl">KM auj.</div></div>
          <div class="dsb-item"><div class="dsb-val" id="dsbSpeed" style="color:var(--green)">—</div><div class="dsb-lbl">Vitesse</div></div>
          <div class="dsb-item" onclick="switchTab('trajets')"><div class="dsb-val" id="dsbTrips" style="color:var(--blue)">—</div><div class="dsb-lbl">Trajets</div></div>
        </div>
        <div class="dsb-row2">
          <div class="dsb-score" id="dsbAlertBox" onclick="switchTab('alertes')" style="background:var(--red-bg);border:1px solid rgba(220,38,38,.2);cursor:pointer;border-radius:var(--r-md)">
            <div class="dsb-score-val" id="dsbAlerts" style="color:var(--red)">—</div>
            <div class="dsb-score-lbl">Alertes</div>
          </div>
          <div class="dsb-score" id="dsbScoreBox" style="background:var(--green-bg);border:1px solid rgba(22,163,74,.2);border-radius:var(--r-md)">
            <div class="dsb-score-val" id="dsbScore" style="color:var(--green)">—</div>
            <div class="dsb-score-lbl">Score conduite</div>
          </div>
        </div>
      </div>

      <div class="panel-content" id="veh-list">
        <div class="vi sel" data-id="proxym" data-f="moving" data-s="proxym michel parker honda 699001234 ce4521ak ce 4521 ak" onclick="selectVeh('proxym')">
          <div class="vh"><span class="vn">PROXYM</span><div class="sd g"></div></div>
          <div class="vs">Honda Scooter · <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary)">CE 4521 AK</span></div>
          <div class="vdl"><span style="font-size:10px;color:var(--color-text-muted)">👤 Michel PARKER</span><span class="ph" onclick="callD(event,'Michel PARKER','+237 699 001 234')">📞 +237 699 001 234</span></div>
          <div class="vtags"><span class="tg g">⚡ 34 km/h</span><span class="tg gr">124 km</span><span class="tg o" onclick="goTrips(event,'proxym')">🛣️ 4 trajets →</span></div>
        </div>
        <div class="vi" data-id="merc2" data-f="moving" data-s="proxymmerc2 alain bello 677005678 ce8821bk ce 8821 bk" onclick="selectVeh('merc2')">
          <div class="vh"><span class="vn">PROXYMMERC2</span><div class="sd g"></div></div>
          <div class="vs">PROXYM Merc2 · <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary)">CE 8821 BK</span></div>
          <div class="vdl"><span style="font-size:10px;color:var(--color-text-muted)">👤 Alain BELLO</span><span class="ph" onclick="callD(event,'Alain BELLO','+237 677 005 678')">📞 +237 677 005 678</span></div>
          <div class="vtags"><span class="tg g">⚡ 52 km/h</span><span class="tg gr">287 km</span><span class="tg o" onclick="goTrips(event,'merc2')">🛣️ 7 trajets →</span></div>
        </div>
        <div class="vi" data-id="v4" data-f="idle" data-s="vehicle4 jean-paul mvogo toyota hilux 655012345 lt1234ya lt 1234 ya" onclick="selectVeh('v4')">
          <div class="vh"><span class="vn">VEHICLE 4</span><div class="sd y"></div></div>
          <div class="vs">Toyota Hilux · <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary)">LT 1234 YA</span></div>
          <div class="vdl"><span style="font-size:10px;color:var(--color-text-muted)">👤 Jean-Paul MVOGO</span><span class="ph" onclick="callD(event,'J-P MVOGO','+237 655 012 345')">📞 +237 655 012 345</span></div>
          <div class="vtags"><span class="tg y">😴 Ralenti 18 min</span><span class="tg gr">56 km</span><span class="tg o" onclick="goTrips(event,'v4')">🛣️ 2 trajets →</span></div>
          <div class="val" onclick="showAlert('idle')">⚠ Ralenti excessif — Voir alerte →</div>
        </div>
        <div class="vi" data-id="merc1" data-f="offline" data-s="proxym merc1 non associe hyundai tinbot ce0043mk ce 0043 mk" onclick="selectVeh('merc1')" style="opacity:.5">
          <div class="vh"><span class="vn" style="color:var(--color-text-muted)">PROXYM MERC1</span><div class="sd gr"></div></div>
          <div class="vs">HYUNDAI Tinbot · <span style="font-family:var(--font-mono);font-size:9px;color:var(--dim)">CE 0043 MK</span></div>
          <div class="vdl"><span style="font-size:10px;color:var(--dim)">👤 Non associé</span></div>
          <div class="vtags"><span class="tg gr">📡 Hors ligne · 12:14</span></div>
          <div class="val" onclick="showAlert('offline')">📡 GPS perdu — Voir alerte →</div>
        </div>
        <div class="vi" data-id="v5" data-f="alert" data-s="vehicle5 emma ngassa mercedes sprinter 691009988 lt9900sw lt 9900 sw" onclick="selectVeh('v5')">
          <div class="vh"><span class="vn">VEHICLE 5</span><div class="sd r"></div></div>
          <div class="vs">Mercedes Sprinter · <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary)">LT 9900 SW</span></div>
          <div class="vdl"><span style="font-size:10px;color:var(--color-text-muted)">👤 Emma NGASSA</span><span class="ph" onclick="callD(event,'Emma NGASSA','+237 691 009 988')">📞 +237 691 009 988</span></div>
          <div class="vtags"><span class="tg r">🚨 87 km/h</span><span class="tg gr">198 km</span><span class="tg o" onclick="goTrips(event,'v5')">🛣️ 5 trajets →</span></div>
          <div class="val" onclick="showAlert('speed')">🚗💨 Excès vitesse N3 — Voir alerte →</div>
        </div>
      </div>
    </div>

    <!-- ══ PANE: TRAJETS ══ -->
    <div class="tab-pane" id="pane-trajets">
      <div class="show-all-bar" id="sab-trajets">
        <span class="sab-label" id="sab-trajets-label">Filtre actif</span>
        <button class="sab-btn" onclick="showAllTrips()">← Tous les trajets</button>
      </div>

      <div class="datetime-filter">
        <div class="date-range-bar">
          <input type="date" class="dr-input" id="dfrom" value="2026-02-28" onchange="applyDR()">
          <span class="dr-sep">→</span>
          <input type="date" class="dr-input" id="dto" value="2026-02-28" onchange="applyDR()">
        </div>
        <div class="time-range-bar">
          <span class="tr-label">De</span>
          <input type="time" class="dr-input" id="tfrom" value="00:00" onchange="applyDR()">
          <span class="dr-sep">à</span>
          <input type="time" class="dr-input" id="tto" value="23:59" onchange="applyDR()">
        </div>
        <div class="dr-shortcuts">
          <span class="dr-sh active" onclick="drPreset('today',this)">Auj.</span>
          <span class="dr-sh" onclick="drPreset('yesterday',this)">Hier</span>
          <span class="dr-sh" onclick="drPreset('week',this)">7j</span>
          <span class="dr-sh" onclick="drPreset('month',this)">Mois</span>
          <span class="dr-sh" onclick="drPreset('morning',this)">Matin</span>
          <span class="dr-sh" onclick="drPreset('evening',this)">Soir</span>
        </div>
        <div class="filter-actions">
          <button class="fa-btn primary" onclick="applyDR()">✓ Appliquer</button>
          <button class="fa-btn secondary" onclick="resetDR()">✕ Réinit.</button>
          <button class="fa-btn replay" onclick="startReplay()">▶ Replay</button>
        </div>
      </div>

      <div class="qfilters" id="tqf">
        <span class="qf active" data-f="all" onclick="qfTrip(this,'all')">Tous</span>
        <span class="qf qg" data-f="active" onclick="qfTrip(this,'active')">En cours</span>
        <span class="qf qgr" data-f="done" onclick="qfTrip(this,'done')">Terminés</span>
        <span class="qf qr" data-f="alert" onclick="qfTrip(this,'alert')">🚨 Alerte</span>
      </div>

      <div class="trip-toolbar">
        <span class="tc-lbl" id="tclbl">Tous les trajets</span>
        <span class="tc-ctx" id="tcCtx" style="display:none"></span>
        <span class="srt active" onclick="sortT('time',this)">⏱</span>
        <span class="srt" onclick="sortT('km',this)">📏</span>
        <span class="srt" onclick="sortT('speed',this)">⚡</span>
      </div>

      <div class="panel-content" id="trip-list">
        <!-- data-s inclut la plaque d'immatriculation -->
        <div class="ti sel" data-tid="t1" data-f="active" data-veh="PROXYMMERC2" data-vid="merc2" data-s="proxymmerc2 alain bello ce8821bk ce 8821 bk" onclick="selectTrip('t1')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:11px;display:flex;align-items:center;gap:5px"><div style="width:6px;height:6px;background:var(--green);border-radius:50%;animation:pulse 1.5s infinite"></div>PROXYMMERC2 <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);font-weight:400">CE 8821 BK</span></div>
          <div style="font-size:10px;color:var(--color-text-muted);margin-bottom:1px;font-family:var(--font-body)">Alain BELLO <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);cursor:pointer" onclick="callD(event,'Alain BELLO','+237 677 005 678')">+237 677 005 678</span></div>
          <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px"><span class="tg o">📏 287 km</span><span class="tg b">⏱ 5h12</span><span class="tg g">⚡ moy 55</span></div>
          <div style="font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:3px">06:30 → En cours</div>
        </div><div style="height:1px;background:var(--color-border-subtle)"></div>
        <div class="ti" data-tid="t2" data-f="active" data-veh="PROXYM" data-vid="proxym" data-s="proxym michel parker ce4521ak ce 4521 ak" onclick="selectTrip('t2')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:11px;display:flex;align-items:center;gap:5px"><div style="width:6px;height:6px;background:var(--green);border-radius:50%;animation:pulse 1.8s infinite"></div>PROXYM <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);font-weight:400">CE 4521 AK</span></div>
          <div style="font-size:10px;color:var(--color-text-muted);font-family:var(--font-body)">Michel PARKER <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);cursor:pointer" onclick="callD(event,'Michel PARKER','+237 699 001 234')">+237 699 001 234</span></div>
          <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px"><span class="tg o">📏 124 km</span><span class="tg b">⏱ 3h22</span><span class="tg g">⚡ moy 37</span></div>
          <div style="font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:3px">07:14 → En cours</div>
        </div><div style="height:1px;background:var(--color-border-subtle)"></div>
        <div class="ti" data-tid="t4" data-f="alert" data-veh="VEHICLE 5" data-vid="v5" data-s="vehicle5 emma ngassa lt9900sw lt 9900 sw" onclick="selectTrip('t4')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:11px;display:flex;align-items:center;gap:5px"><div style="width:6px;height:6px;background:var(--red);border-radius:50%;animation:pulse .9s infinite"></div>VEHICLE 5 <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);font-weight:400">LT 9900 SW</span> <span style="font-family:var(--font-display);font-size:8px;background:var(--red-bg);color:var(--red);padding:1px 4px;border-radius:var(--r-sm)">🚨</span></div>
          <div style="font-size:10px;color:var(--color-text-muted);font-family:var(--font-body)">Emma NGASSA <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);cursor:pointer" onclick="callD(event,'Emma NGASSA','+237 691 009 988')">+237 691 009 988</span></div>
          <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px"><span class="tg o">📏 198 km</span><span class="tg b">⏱ 2h50</span><span class="tg r" onclick="showAlert('speed')">⚡ max 87 🚨</span></div>
          <div style="font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:3px">09:05 → En cours</div>
        </div><div style="height:1px;background:var(--color-border-subtle)"></div>
        <div class="ti" data-tid="t3" data-f="active" data-veh="VEHICLE 4" data-vid="v4" data-s="vehicle4 jean-paul mvogo lt1234ya lt 1234 ya" onclick="selectTrip('t3')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:11px;display:flex;align-items:center;gap:5px"><div style="width:6px;height:6px;background:var(--yellow);border-radius:50%"></div>VEHICLE 4 <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);font-weight:400">LT 1234 YA</span></div>
          <div style="font-size:10px;color:var(--color-text-muted);font-family:var(--font-body)">Jean-Paul MVOGO <span style="font-family:var(--font-mono);font-size:9px;color:var(--color-primary);cursor:pointer" onclick="callD(event,'J-P MVOGO','+237 655 012 345')">+237 655 012 345</span></div>
          <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px"><span class="tg o">📏 56 km</span><span class="tg b">⏱ 1h45</span><span class="tg g">⚡ moy 32</span></div>
          <div style="font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:3px">08:55 → Ralenti</div>
        </div><div style="height:1px;background:var(--color-border-subtle)"></div>
        <div class="ti" data-tid="t5" data-f="done" data-veh="PROXYM MERC1" data-vid="merc1" data-s="proxym merc1 non associe ce0043mk ce 0043 mk" onclick="selectTrip('t5')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:11px;display:flex;align-items:center;gap:5px;color:var(--color-text-muted)"><div style="width:6px;height:6px;background:var(--gray);border-radius:50%"></div>PROXYM MERC1 <span style="font-family:var(--font-mono);font-size:9px;color:var(--dim);font-weight:400">CE 0043 MK</span></div>
          <div style="font-size:10px;color:var(--dim);font-family:var(--font-body)">Non associé</div>
          <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px"><span class="tg gr">📏 34 km</span><span class="tg gr">⏱ 52 min</span><span class="tg gr">⚡ moy 39</span></div>
          <div style="font-family:var(--font-mono);font-size:9px;color:var(--dim);margin-top:3px">11:22 → 12:14 ✓ Terminé</div>
        </div>
      </div>
    </div>

    <!-- ══ PANE: ALERTES ══ -->
    <div class="tab-pane" id="pane-alertes">
      <div class="show-all-bar" id="sab-alertes">
        <span class="sab-label" id="sab-alertes-label">Filtre actif</span>
        <button class="sab-btn" onclick="showAllAlerts()">← Toutes les alertes</button>
      </div>

      <div class="asumm">
        <div class="asc" onclick="qFilterAlerts(null,'crit')" style="border-color:rgba(220,38,38,.2)"><div class="ascn" style="color:var(--red)" id="alertCritN">2</div><div class="ascl">Critiques →</div></div>
        <div class="asc" onclick="qFilterAlerts(null,'warn')" style="border-color:rgba(217,119,6,.2)"><div class="ascn" style="color:var(--yellow)" id="alertWarnN">3</div><div class="ascl">Avert. →</div></div>
        <div class="asc" onclick="qFilterAlerts(null,'offline_type')" style="border-color:rgba(107,114,128,.2)"><div class="ascn" style="color:var(--gray)" id="alertOffN">1</div><div class="ascl">Offline →</div></div>
        <div class="asc" onclick="showAllAlerts()" style="border-color:rgba(22,163,74,.2)"><div class="ascn" style="color:var(--green)">9</div><div class="ascl">Résolues</div></div>
      </div>

      <div class="alert-ctx-banner" id="alertCtxBanner">
        <span>🔍</span><span id="alertCtxText">Filtré : Michel PARKER</span>
        <span class="acb-clear" onclick="showAllAlerts()">✕ Tout afficher</span>
      </div>

      <div class="aflts" id="aqf">
        <span class="qf active" data-at="all" onclick="qFilterAlerts(this,'all')">Toutes</span>
        <span class="qf qr" data-at="speed" onclick="qFilterAlerts(this,'speed')">⚡ Vitesse</span>
        <span class="qf qr" data-at="geo" onclick="qFilterAlerts(this,'geo')">🔲 Geo</span>
        <span class="qf qy" data-at="idle" onclick="qFilterAlerts(this,'idle')">😴 Ralenti</span>
        <span class="qf qgr" data-at="gps" onclick="qFilterAlerts(this,'gps')">📡 GPS</span>
        <span class="qf qy" data-at="night" onclick="qFilterAlerts(this,'night')">🌙 Horaires</span>
        <span class="qf qy" data-at="fuel" onclick="qFilterAlerts(this,'fuel')">⛽ Fuel</span>
      </div>

      <div class="panel-content">
        <!-- data-s inclut la plaque d'immatriculation -->
        <div class="ai cr" data-at="speed" data-vid="v5" data-s="vehicle5 emma ngassa lt9900sw lt 9900 sw" onclick="showAlert('speed')">
          <div class="aicn cr">🚗💨</div>
          <div style="flex:1"><div class="atl">Excès vitesse · 87 km/h</div><div class="adc">Emma NGASSA · VEHICLE 5 · <span style="font-family:var(--font-mono);font-size:9px">LT 9900 SW</span> · N3</div><div class="atm">11:47 · Aujourd'hui</div><div class="ago" onclick="selectVeh('v5');switchTab('flotte')">→ Localiser sur carte</div></div>
          <span style="font-family:var(--font-display);font-size:9px;background:var(--red-bg);color:var(--red);padding:2px 6px;border-radius:var(--r-pill);font-weight:700;animation:pulse 2s infinite;white-space:nowrap">ACTIF</span>
        </div><div class="asep"></div>
        <div class="ai cr" data-at="geo" data-vid="merc1" data-s="proxym merc1 ce0043mk ce 0043 mk" onclick="showAlert('geo')">
          <div class="aicn cr">🔲</div>
          <div style="flex:1"><div class="atl">Geofence franchi</div><div class="adc">PROXYM MERC1 · <span style="font-family:var(--font-mono);font-size:9px">CE 0043 MK</span> · Zone Bepanda</div><div class="atm">08:02 · Aujourd'hui</div><div class="ago">→ Localiser sur carte</div></div>
          <span style="font-family:var(--font-display);font-size:9px;background:var(--red-bg);color:var(--red);padding:2px 6px;border-radius:var(--r-pill);font-weight:700;white-space:nowrap">ACTIF</span>
        </div><div class="asep"></div>
        <div class="ai wa" data-at="idle" data-vid="v4" data-s="vehicle4 jean-paul mvogo lt1234ya lt 1234 ya" onclick="showAlert('idle')">
          <div class="aicn wa">😴</div>
          <div style="flex:1"><div class="atl">Ralenti &gt; 10 min · 18 min</div><div class="adc">Jean-Paul MVOGO · VEHICLE 4 · <span style="font-family:var(--font-mono);font-size:9px">LT 1234 YA</span> · Deido</div><div class="atm">En cours maintenant</div><div class="ago" onclick="callD(event,'J-P MVOGO','+237 655 012 345')">📞 +237 655 012 345</div></div>
          <span style="font-family:var(--font-display);font-size:9px;background:var(--yellow-bg);color:var(--yellow);padding:2px 6px;border-radius:var(--r-pill);font-weight:700;animation:pulse 1.5s infinite;white-space:nowrap">EN COURS</span>
        </div><div class="asep"></div>
        <div class="ai of" data-at="gps" data-vid="merc1" data-s="proxym merc1 ce0043mk ce 0043 mk" onclick="showAlert('offline')">
          <div class="aicn of">📡</div>
          <div style="flex:1"><div class="atl">GPS déconnecté</div><div class="adc">PROXYM MERC1 · <span style="font-family:var(--font-mono);font-size:9px">CE 0043 MK</span> · Akwa Nord</div><div class="atm">Depuis 12:14 · il y a 4h39</div><div class="ago">→ Dernière position connue</div></div>
        </div><div class="asep"></div>
        <div class="ai wa" data-at="night" data-vid="merc2" data-s="proxymmerc2 alain bello ce8821bk ce 8821 bk" onclick="showAlert('night')">
          <div class="aicn wa">🌙</div>
          <div style="flex:1"><div class="atl">Allumage hors horaires</div><div class="adc">Alain BELLO · PROXYMMERC2 · <span style="font-family:var(--font-mono);font-size:9px">CE 8821 BK</span> · 05:47</div><div class="atm">Plage autorisée : 06h–22h</div><div class="ago" onclick="callD(event,'Alain BELLO','+237 677 005 678')">📞 +237 677 005 678</div></div>
        </div><div class="asep"></div>
        <div class="ai wa" data-at="fuel" data-vid="merc1" data-s="proxym merc1 ce0043mk ce 0043 mk" onclick="showAlert('fuel')">
          <div class="aicn wa">⛽</div>
          <div style="flex:1"><div class="atl">Anomalie carburant +47%</div><div class="adc">PROXYM MERC1 · <span style="font-family:var(--font-mono);font-size:9px">CE 0043 MK</span> · Total Bonamoussadi</div><div class="atm">Hier · 14:32</div><div class="ago">→ Rapport carburant</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ MAP AREA ══ -->
  <div class="map-area" id="mapArea" onclick="handleMapBg(event)">

    <div class="map-layer" id="layer-carte">
      <svg class="map-svg" viewBox="0 0 1200 680" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <rect width="1200" height="680" fill="var(--map-bg)"/>
        <rect x="70" y="25" width="230" height="145" rx="6" fill="#1E3220" opacity=".85"/>
        <rect x="590" y="55" width="190" height="125" rx="6" fill="#1A2E1C" opacity=".75"/>
        <rect x="810" y="190" width="270" height="165" rx="6" fill="#1E3220" opacity=".65"/>
        <rect x="55" y="470" width="310" height="155" rx="6" fill="#162416" opacity=".85"/>
        <rect x="680" y="440" width="420" height="210" rx="6" fill="#1E3220" opacity=".7"/>
        <rect x="315" y="110" width="65" height="45" rx="3" fill="#243A26" opacity=".55"/>
        <rect x="395" y="72" width="85" height="58" rx="3" fill="#1E3220" opacity=".5"/>
        <rect x="890" y="115" width="75" height="55" rx="3" fill="#243A26" opacity=".55"/>
        <rect x="190" y="340" width="95" height="65" rx="3" fill="#243A26" opacity=".5"/>
        <path d="M0,355 Q155,325 285,352 Q425,382 585,350 Q725,320 905,348 Q1055,370 1200,340" fill="none" stroke="#0D2E4A" stroke-width="42" opacity=".8"/>
        <path d="M0,355 Q155,325 285,352 Q425,382 585,350 Q725,320 905,348 Q1055,370 1200,340" fill="none" stroke="#153E62" stroke-width="22" opacity=".55"/>
        <path d="M0,250 L1200,225" stroke="#3A3A12" stroke-width="8"/>
        <path d="M0,250 L1200,225" stroke="#D4B800" stroke-width="3" opacity=".45" stroke-dasharray="22 14"/>
        <rect x="12" y="241" width="28" height="18" rx="3" fill="#B89A00"/>
        <text x="26" y="254" font-size="10" font-weight="bold" fill="#1A1600" text-anchor="middle" font-family="sans-serif">N3</text>
        <path d="M185,0 L198,680" stroke="#253525" stroke-width="5"/>
        <path d="M595,0 L582,680" stroke="#253525" stroke-width="4"/>
        <path d="M0,510 L1200,488" stroke="#253525" stroke-width="4"/>
      </svg>
    </div>
    <div class="map-layer hidden" id="layer-satellite"><div class="sat-overlay"></div></div>
    <div class="map-layer hidden" id="layer-hybride">
      <div class="hybrid-overlay"><div class="sat-base"></div></div>
      <svg class="map-svg" viewBox="0 0 1200 680" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" style="position:absolute;inset:0">
        <path d="M0,355 Q155,325 285,352 Q425,382 585,350 Q725,320 905,348 Q1055,370 1200,340" fill="none" stroke="rgba(255,220,0,.7)" stroke-width="6"/>
        <path d="M185,0 L198,680" stroke="rgba(255,255,255,.35)" stroke-width="3"/>
        <path d="M595,0 L582,680" stroke="rgba(255,255,255,.3)" stroke-width="2"/>
        <text x="26" y="254" font-size="10" font-weight="bold" fill="#FFE000" text-anchor="middle" font-family="sans-serif">N3</text>
      </svg>
    </div>
    <div class="map-layer hidden" id="layer-terrain">
      <div class="terrain-overlay"></div>
      <svg class="map-svg" viewBox="0 0 1200 680" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" style="position:absolute;inset:0">
        <ellipse cx="200" cy="200" rx="120" ry="80" fill="rgba(80,60,40,.25)"/>
        <ellipse cx="700" cy="300" rx="180" ry="100" fill="rgba(100,80,50,.2)"/>
        <path d="M0,250 L1200,225" stroke="#a08030" stroke-width="5" stroke-dasharray="15 8"/>
        <path d="M185,0 L198,680" stroke="#806020" stroke-width="3"/>
        <text x="26" y="254" font-size="10" font-weight="bold" fill="#60400A" text-anchor="middle" font-family="sans-serif">N3</text>
      </svg>
    </div>

    <div class="map-type-wrap" id="mapTypeWrap">
      <div style="position:relative">
        <div class="map-type-btn" id="mapTypeBtn" onclick="toggleMapTypeDD()" title="Type de carte">
          <span id="mapTypeIcon">🗺️</span>
        </div>
        <div class="map-type-dropdown" id="mapTypeDropdown">
          <div class="mtd-item active" id="mtd-carte" onclick="setMapType('carte')"><div class="mtd-ic">🗺️</div>Carte<span class="mtd-check">✓</span></div>
          <div class="mtd-item" id="mtd-satellite" onclick="setMapType('satellite')"><div class="mtd-ic">🛰️</div>Satellite<span class="mtd-check">✓</span></div>
          <div class="mtd-item" id="mtd-hybride" onclick="setMapType('hybride')"><div class="mtd-ic">🌍</div>Hybride<span class="mtd-check">✓</span></div>
          <div class="mtd-item" id="mtd-terrain" onclick="setMapType('terrain')"><div class="mtd-ic">⛰️</div>Terrain<span class="mtd-check">✓</span></div>
        </div>
      </div>
      <div class="reopen-trip-btn" id="reopenTripBtn" onclick="reopenTripStats()" title="Voir les stats du trajet">
        🛣️
        <div class="reopen-trip-btn-tooltip" id="reopenTripTooltip">Voir stats trajet</div>
      </div>
    </div>

    <div class="mlbl" style="top:45px;left:90px">Bonamoussadi</div>
    <div class="mlbl" style="top:188px;left:42px">Akwa Nord</div>
    <div class="mlbl" style="top:418px;left:230px">Deido</div>
    <div class="mlbl" style="top:480px;left:590px;font-size:12px;opacity:.5">Douala</div>
    <div class="mlbl" style="top:112px;left:590px">Logpom</div>
    <div class="mlbl" style="top:430px;left:72px">Bepanda</div>
    <div class="mlbl" style="top:122px;left:890px">PK17</div>
    <div class="mlbl" style="top:292px;left:372px">Makepe</div>

    <svg class="tpsv" id="tpsvg" style="z-index:8">
      <path id="tpbg" d="" fill="none" stroke-width="9" stroke="rgba(245,130,32,.18)"/>
      <path id="tpln" d="" fill="none" stroke="var(--color-primary)" stroke-width="3" stroke-dasharray="8 4" style="animation:dashMove 1.5s linear infinite"/>
      <circle id="tds" r="7" fill="var(--green)"/><circle id="tde" r="7" fill="var(--orange)"/>
      <circle id="tdsi" r="4" fill="white"/><circle id="tdei" r="4" fill="white"/>
      <circle id="wp1" r="4" fill="rgba(245,130,32,.6)" display="none"/>
    </svg>

    <div class="replay-pin" id="replayDot"><div class="replay-dot" style="font-size:12px;display:flex;align-items:center;justify-content:center">🚗</div></div>

    <div class="mkpibar" id="mkpibar">
      <div class="mkpi" id="kpi-actif" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=moving]'),'moving')"><span style="color:var(--green)">●</span><span class="mkpiv" style="color:var(--green)" id="kpiActifV">3</span><span style="color:var(--muted)" id="kpiActifL">actifs</span></div>
      <div class="mkpi" id="kpi-arret" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=idle]'),'idle')"><span style="color:var(--yellow)">●</span><span class="mkpiv" style="color:var(--yellow)" id="kpiArretV">1</span><span style="color:var(--muted)" id="kpiArretL">arrêté</span></div>
      <div class="mkpi" id="kpi-offline" onclick="switchTab('flotte');qfVeh(document.querySelector('#vqf [data-f=offline]'),'offline')"><span style="color:var(--gray)">●</span><span class="mkpiv" style="color:var(--gray)" id="kpiOfflineV">1</span><span style="color:var(--muted)">offline</span></div>
      <div class="mkpi" id="kpi-alerts" onclick="switchTab('alertes')" style="border-color:rgba(220,38,38,.3)"><span>🚨</span><span class="mkpiv" style="color:var(--red)" id="kpiAlertsV">3</span><span style="color:var(--muted)" id="kpiAlertsL">alertes</span></div>
      <div class="mkpi" id="kpi-trips" onclick="switchTab('trajets')"><span>✅</span><span class="mkpiv" style="color:var(--color-primary)" id="kpiTripsV">14</span><span style="color:var(--muted)" id="kpiTripsL">trajets</span></div>
    </div>

    <!-- Vehicle pins -->
    <div class="vpin sel" id="vpin-proxym" style="left:175px;top:72px" onclick="selectVeh('proxym')">
      <div class="vpb" style="background:var(--green)"><span class="vpe">🛵</span></div>
      <div class="vpl" style="background:rgba(22,163,74,.92);color:#fff">PROXYM</div>
      <div class="vpp" style="background:var(--green);animation:pulse 1.3s infinite"></div>
    </div>
    <div class="vpin" id="vpin-merc2" style="left:555px;top:132px" onclick="selectVeh('merc2')">
      <div class="vpb" style="background:var(--green)"><span class="vpe">🚗</span></div>
      <div class="vpl" style="background:rgba(22,163,74,.92);color:#fff">MERC2</div>
      <div class="vpp" style="background:var(--green);animation:pulse 1.7s infinite"></div>
    </div>
    <div class="vpin" id="vpin-v4" style="left:395px;top:270px" onclick="selectVeh('v4')">
      <div class="vpb" style="background:var(--yellow)"><span class="vpe">🚐</span></div>
      <div class="vpl" style="background:rgba(217,119,6,.92);color:#fff">VEH 4</div>
    </div>
    <div class="vpin" id="vpin-merc1" style="left:295px;top:202px;opacity:.5" onclick="selectVeh('merc1')">
      <div class="vpb" style="background:#3D4756;border-color:rgba(255,255,255,.3)"><span class="vpe">🚗</span></div>
      <div class="vpl" style="background:rgba(61,71,86,.85);color:rgba(255,255,255,.55)">MERC1</div>
    </div>
    <div class="vpin" id="vpin-v5" style="left:742px;top:88px" onclick="selectVeh('v5')">
      <div class="vpb" style="background:var(--red)"><span class="vpe">🚚</span></div>
      <div class="vpl" style="background:rgba(220,38,38,.92);color:#fff">VEH 5 🚨</div>
      <div class="vpp" style="background:var(--red);animation:pulse .8s infinite"></div>
    </div>

    <!-- Driver popup -->
    <div id="dpop">
      <button class="pclose" onclick="closeP()">✕</button>
      <div class="phdr">
        <div class="pav" id="pav">MP</div>
        <div><div class="pnm" id="pnm">Michel PARKER</div><div class="pst" id="pst" style="color:var(--green)"><div style="width:6px;height:6px;background:var(--green);border-radius:50%;animation:pulse 1.5s infinite"></div>En déplacement</div></div>
        <div class="pdt" id="pdt">15.3 km</div>
      </div>
      <div class="pph" onclick="callFromPop()">
        <span style="font-size:14px">📞</span>
        <span class="pphn" id="pphn">+237 699 001 234</span>
        <span style="font-family:var(--font-display);font-size:10px;font-weight:600;color:var(--color-text-muted)">Appeler →</span>
      </div>
      <div class="pgrid">
        <div class="pstat"><div class="psl">Vitesse</div><div class="psv" id="pspd">34 <span class="psu">km/h</span></div></div>
        <div class="pstat"><div class="psl">KM Aujourd'hui</div><div class="psv" id="pkm">124 <span class="psu">km</span></div></div>
        <div class="pstat"><div class="psl">Allumage</div><div class="psv" id="pign" style="font-size:15px">07:14</div></div>
        <div class="pstat"><div class="psl">Trajets</div><div class="psv" id="ptrps" style="font-size:15px">4 / auj.</div></div>
      </div>
      <div class="padr"><span>📍</span><span id="padr">Carrefour Bonamoussadi / maintenant</span></div>
      <div class="pscts">
        <div class="psb" onclick="goTrips(null,curV)">🛣️ Trajets</div>
        <div class="psb" onclick="goAlerts(curV)">🚨 Alertes</div>
        <div class="psb" onclick="pShortcut('history')">📊 Histo.</div>
        <div class="psb" onclick="callFromPop()">📞 Appeler</div>
      </div>
    </div>

    <!-- Trip stats bar -->
    <div id="tststats">
      <div class="tshdr">
        <div><span class="tstl" id="tstl">🛣️ PROXYMMERC2 — Alain BELLO</span><span class="tsph" id="tsph" onclick="callFromTrip()">+237 677 005 678</span></div>
        <button class="tscl" onclick="hideTripStats()">✕ Masquer</button>
      </div>
      <div class="tsgrid">
        <div class="tscard"><div class="tsval" id="tskm" style="color:var(--color-primary)">287</div><div class="tslbl">KM parcourus</div></div>
        <div class="tscard"><div class="tsval" id="tstime" style="color:var(--blue)">5h12</div><div class="tslbl">Durée</div></div>
        <div class="tscard"><div class="tsval" id="tsavg" style="color:var(--green)">55</div><div class="tslbl">Moy km/h</div></div>
        <div class="tscard"><div class="tsval" id="tsmax" style="color:var(--yellow)">87</div><div class="tslbl">Max km/h</div></div>
        <div class="tscard"><div class="tsval" id="tsstops" style="color:var(--color-text-muted)">3</div><div class="tslbl">Arrêts</div></div>
      </div>
    </div>

    <!-- Replay panel -->
    <div id="replayPanel">
      <div class="rp-header">
        <div class="rp-title">▶ MODE REPLAY — <span id="rp-veh-name">PROXYMMERC2</span></div>
        <button class="rp-close" onclick="stopReplay()">✕ Quitter</button>
      </div>
      <div class="rp-info" id="rp-info">Alain BELLO · 28/02/2026</div>
      <div class="rp-controls">
        <button class="rp-btn" onclick="replayJump(-1)">⏮</button>
        <button class="rp-btn" id="rp-playbtn" onclick="toggleReplay()">▶</button>
        <button class="rp-btn" onclick="replayJump(1)">⏭</button>
        <div class="rp-timeline"><input type="range" class="rp-slider" id="rp-slider" min="0" max="100" value="0" oninput="onSliderChange(this.value)"></div>
        <div class="rp-time" id="rp-time">06:30</div>
        <div class="rp-speed">
          <button class="rp-spd-btn" onclick="setReplaySpeed(0.5,this)">×½</button>
          <button class="rp-spd-btn active" onclick="setReplaySpeed(1,this)">×1</button>
          <button class="rp-spd-btn" onclick="setReplaySpeed(2,this)">×2</button>
          <button class="rp-spd-btn" onclick="setReplaySpeed(5,this)">×5</button>
        </div>
      </div>
      <div class="rp-stats">
        <div class="rp-stat"><div class="rp-sv" style="color:var(--color-primary)" id="rp-km">0</div><div class="rp-sl">km</div></div>
        <div class="rp-stat"><div class="rp-sv" style="color:var(--green)" id="rp-spd">0</div><div class="rp-sl">km/h</div></div>
        <div class="rp-stat"><div class="rp-sv" style="color:var(--blue)" id="rp-dur">00:00</div><div class="rp-sl">durée</div></div>
        <div class="rp-stat"><div class="rp-sv" style="color:var(--yellow)" id="rp-stop">0</div><div class="rp-sl">arrêts</div></div>
      </div>
    </div>

    <!-- Alert detail -->
    <div id="adtl">
      <div class="adtl-hdr">
        <div style="display:flex;align-items:center;gap:9px">
          <div class="adtl-icon" id="adic">🚗💨</div>
          <div><div class="adtl-title-txt" id="adtl-title"></div><div class="adtl-veh" id="adveh"></div></div>
        </div>
        <button class="adtl-close" onclick="closeAdtl()">✕</button>
      </div>
      <div class="adtl-desc" id="addesc"></div>
      <div class="adtl-phone" id="adphrow" onclick="callFromAdtl()">
        <span style="font-size:14px">📞</span>
        <span class="adtl-pnum" id="adph"></span>
        <span style="font-family:var(--font-display);font-size:10px;font-weight:600;color:var(--color-text-muted)">Appeler →</span>
      </div>
      <div class="adtl-btns">
        <button class="btn-ack" onclick="closeAdtl()">Acquitter</button>
        <button class="btn-loc" onclick="locateAlert()">📍 Localiser</button>
      </div>
    </div>

    <div class="summary-widget" id="summaryWidget">
      <div class="sum-title" id="sumTitle"><span style="color:var(--color-primary)">●</span> Flotte · Aujourd'hui</div>
      <div class="sum-grid">
        <div class="sum-item"><div class="sum-val" style="color:var(--color-primary)" id="sumKm">699</div><div class="sum-lbl">km total</div></div>
        <div class="sum-item"><div class="sum-val" id="sumEng">11h22</div><div class="sum-lbl">moteur</div></div>
        <div class="sum-item"><div class="sum-val" style="color:var(--yellow)" id="sumIdle">2h14</div><div class="sum-lbl">ralenti</div></div>
        <div class="sum-item"><div class="sum-val" style="color:var(--green)" id="sumUtil">80%</div><div class="sum-lbl">utilisés</div></div>
      </div>
    </div>

    <div id="toast"></div>

    <div class="mleg">
      <div class="legit"><div class="legdot" style="background:var(--green);animation:pulse 1.5s infinite"></div>En marche</div>
      <div class="legit"><div class="legdot" style="background:var(--yellow)"></div>Ralenti</div>
      <div class="legit"><div class="legdot" style="background:var(--red);animation:pulse .9s infinite"></div>Alerte</div>
      <div class="legit"><div class="legdot" style="background:var(--gray)"></div>Offline</div>
    </div>

    <div class="mctls">
      <div class="mctrl">+</div>
      <div class="mctrl">−</div>
      <div class="mctrl" onclick="fitMap()">⊞</div>
    </div>

    <!-- ══ FOOTER COPYRIGHT ══ -->
    <div class="footer-legal">
      <div class="footer-legal-left">
        <span>© 2026 Fleetra SAS — Tous droits réservés</span>
        <span class="footer-sep">·</span>
        <span style="color:var(--color-primary);font-weight:700">v3.4.1</span>
        <span class="footer-sep">·</span>
        <span>Fleet Intelligence · Douala, Cameroun</span>
      </div>
      <div class="footer-legal-right">
        <span class="footer-link" onclick="openModal('mentionsModal')">Mentions légales</span>
        <span class="footer-sep">·</span>
        <span class="footer-link" onclick="openModal('privacyModal')">Politique de confidentialité</span>
        <span class="footer-sep">·</span>
        <span class="footer-link" onclick="openModal('cguModal')">CGU</span>
        <span class="footer-sep">·</span>
        <span class="footer-link" onclick="toast('📞 Support : support@fleetra.cm')">Contact</span>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════ MODALES ══════════════ -->

<!-- PROFIL -->
<div class="modal-overlay" id="profileModal" onclick="closeModalOnBg(event,'profileModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Mon Profil</div>
    <div class="modal-section">
      <div class="modal-section-title">Informations personnelles</div>
      <div class="params-grid">
        <div class="param-item"><div class="param-label">Nom complet</div><div class="param-value">Joel PATRICK</div></div>
        <div class="param-item"><div class="param-label">Rôle</div><div class="param-value">Administrateur</div></div>
        <div class="param-item"><div class="param-label">Email</div><div class="param-value" style="font-size:11px">j.patrick@fleetra.cm</div></div>
        <div class="param-item"><div class="param-label">Téléphone</div><div class="param-value" style="font-size:11px">+237 690 000 001</div></div>
      </div>
    </div>
    <button class="modal-close" onclick="closeModal('profileModal')">Fermer</button>
  </div>
</div>

<!-- PARAMÈTRES -->
<div class="modal-overlay" id="paramsModal" onclick="closeModalOnBg(event,'paramsModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Paramètres du compte</div>
    <div class="modal-section">
      <div class="modal-section-title">Compte &amp; Organisation</div>
      <div class="params-grid">
        <div class="param-item"><div class="param-label">Organisation</div><div class="param-value">Fleetra SAS</div></div>
        <div class="param-item"><div class="param-label">Fuseau horaire</div><div class="param-value">Africa/Douala</div></div>
        <div class="param-item"><div class="param-label">Langue</div><div class="param-value">Français</div></div>
        <div class="param-item"><div class="param-label">Véhicules actifs</div><div class="param-value" style="color:var(--color-primary)">5 / 5</div></div>
      </div>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Notifications &amp; Alertes</div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Alertes SMS</div><div class="param-toggle-desc">Recevoir les alertes critiques par SMS</div></div>
        <div class="toggle-track on" style="flex-shrink:0;cursor:pointer" onclick="this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Alertes Email</div><div class="param-toggle-desc">Rapport quotidien par email</div></div>
        <div class="toggle-track on" style="flex-shrink:0;cursor:pointer" onclick="this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Alertes Geofence</div><div class="param-toggle-desc">Notifier les sorties de zone</div></div>
        <div class="toggle-track" style="flex-shrink:0;cursor:pointer" onclick="this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Excès de vitesse</div><div class="param-toggle-desc">Seuil d'alerte : 80 km/h</div></div>
        <div class="toggle-track on" style="flex-shrink:0;cursor:pointer" onclick="this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Interface</div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Mode sombre</div><div class="param-toggle-desc">Thème de couleur de l'interface</div></div>
        <div class="toggle-track on" id="paramsThemeToggle" style="flex-shrink:0;cursor:pointer" onclick="toggleTheme();this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
      <div class="param-toggle-row">
        <div><div class="param-toggle-lbl">Mises à jour auto</div><div class="param-toggle-desc">Rafraîchissement toutes les 10 secondes</div></div>
        <div class="toggle-track on" style="flex-shrink:0;cursor:pointer" onclick="this.classList.toggle('on')"><div class="toggle-thumb"></div></div>
      </div>
    </div>
    <button class="modal-close" onclick="closeModal('paramsModal');toast('✅ Paramètres sauvegardés')">Sauvegarder</button>
  </div>
</div>

<!-- PAIEMENT -->
<div class="modal-overlay" id="paiementModal" onclick="closeModalOnBg(event,'paiementModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Paiement &amp; Facturation</div>
    <div class="plan-badge">
      <span>⭐</span><span class="plan-badge-txt">Plan Pro — 5 véhicules</span>
      <span style="font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin-left:4px">· Renouvellement le 01/04/2026</span>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Moyen de paiement</div>
      <div style="background:rgba(128,128,128,.06);border:1px solid var(--color-border-subtle);border-radius:var(--r-lg);padding:12px;display:flex;align-items:center;gap:10px;margin-bottom:8px">
        <span style="font-size:20px">💳</span>
        <div>
          <div style="font-family:var(--font-display);font-size:12px;font-weight:700;color:var(--color-text)">Visa •••• 4821</div>
          <div style="font-family:var(--font-display);font-size:10px;color:var(--color-text-muted)">Expire 09/2027</div>
        </div>
        <span style="margin-left:auto;font-family:var(--font-display);font-size:9px;background:var(--green-bg);color:var(--green);border:1px solid rgba(22,163,74,.2);padding:2px 7px;border-radius:var(--r-pill);font-weight:700">PRINCIPAL</span>
      </div>
      <button style="width:100%;background:transparent;border:1px dashed var(--color-border);border-radius:var(--r-lg);padding:9px;font-family:var(--font-display);font-size:10px;font-weight:700;color:var(--color-text-muted);cursor:pointer;transition:all .15s" onmouseover="this.style.borderColor='var(--color-primary)';this.style.color='var(--color-primary)'" onmouseout="this.style.borderColor='';this.style.color=''" onclick="toast('➕ Ajout d\'un moyen de paiement')">+ Ajouter un moyen de paiement</button>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Historique de facturation</div>
      <div class="invoice-row">
        <span class="invoice-date">01/03/2026</span>
        <span class="invoice-desc">Plan Pro · Mars 2026</span>
        <span class="invoice-amount">49 900 XAF</span>
        <span class="invoice-dl" onclick="toast('📄 Téléchargement facture Mars 2026')">↓ PDF</span>
      </div>
      <div class="invoice-row">
        <span class="invoice-date">01/02/2026</span>
        <span class="invoice-desc">Plan Pro · Février 2026</span>
        <span class="invoice-amount">49 900 XAF</span>
        <span class="invoice-dl" onclick="toast('📄 Téléchargement facture Février 2026')">↓ PDF</span>
      </div>
      <div class="invoice-row">
        <span class="invoice-date">01/01/2026</span>
        <span class="invoice-desc">Plan Pro · Janvier 2026</span>
        <span class="invoice-amount">49 900 XAF</span>
        <span class="invoice-dl" onclick="toast('📄 Téléchargement facture Janvier 2026')">↓ PDF</span>
      </div>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Changer de plan</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
        <div style="border:1px solid var(--color-border-subtle);border-radius:var(--r-lg);padding:12px;opacity:.6;cursor:pointer" onclick="toast('📋 Plan Starter — 2 véhicules · 19 900 XAF/mois')">
          <div style="font-family:var(--font-display);font-weight:700;font-size:13px">Starter</div>
          <div style="font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin:3px 0">2 véhicules</div>
          <div style="font-family:var(--font-display);font-weight:700;font-size:12px;color:var(--color-text-muted)">19 900 XAF<span style="font-size:9px;font-weight:400">/mois</span></div>
        </div>
        <div style="border:2px solid var(--color-primary);border-radius:var(--r-lg);padding:12px;background:var(--color-primary-light)">
          <div style="font-family:var(--font-display);font-weight:700;font-size:13px;color:var(--color-primary)">Pro ✓ Actuel</div>
          <div style="font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin:3px 0">5 véhicules</div>
          <div style="font-family:var(--font-display);font-weight:700;font-size:12px;color:var(--color-primary)">49 900 XAF<span style="font-size:9px;font-weight:400">/mois</span></div>
        </div>
        <div style="border:1px solid var(--color-border-subtle);border-radius:var(--r-lg);padding:12px;cursor:pointer;grid-column:1/-1" onclick="toast('📞 Contactez-nous pour l\'offre Entreprise')">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
              <div style="font-family:var(--font-display);font-weight:700;font-size:13px">Entreprise</div>
              <div style="font-family:var(--font-display);font-size:10px;color:var(--color-text-muted);margin:2px 0">Véhicules illimités · API accès · SLA 99.9%</div>
            </div>
            <div style="font-family:var(--font-display);font-weight:700;font-size:11px;color:var(--color-primary)">Sur devis →</div>
          </div>
        </div>
      </div>
    </div>
    <button class="modal-close" onclick="closeModal('paiementModal')">Fermer</button>
  </div>
</div>

<!-- MENTIONS LÉGALES -->
<div class="modal-overlay" id="mentionsModal" onclick="closeModalOnBg(event,'mentionsModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Mentions Légales</div>
    <div class="modal-section">
      <div class="modal-section-title">Éditeur du service</div>
      <p class="modal-text">Fleetra SAS — Société par Actions Simplifiée au capital de 10 000 000 XAF<br>Siège social : Immeuble Bocom, Avenue de Gaulle, BP 4521, Douala, Cameroun<br>Registre du Commerce : RC/DLA/2022/B/4521<br>Numéro de contribuable : M123456789<br>Directeur de la publication : Joel PATRICK</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Hébergement</div>
      <p class="modal-text">Le service Fleetra est hébergé par AWS (Amazon Web Services) dans la région af-south-1 (Afrique du Sud), conformément aux réglementations sur la souveraineté des données numériques africaines.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Propriété intellectuelle</div>
      <p class="modal-text">L'ensemble des contenus présents sur la plateforme Fleetra (textes, graphismes, logotypes, icônes, sons, logiciels) est la propriété exclusive de Fleetra SAS ou de ses partenaires. Toute reproduction est strictement interdite sans autorisation préalable écrite.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Contact</div>
      <p class="modal-text">Email : legal@fleetra.cm — Tél. : +237 233 000 001</p>
    </div>
    <button class="modal-close" onclick="closeModal('mentionsModal')">Fermer</button>
  </div>
</div>

<!-- CONFIDENTIALITÉ -->
<div class="modal-overlay" id="privacyModal" onclick="closeModalOnBg(event,'privacyModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Politique de Confidentialité</div>
    <div class="modal-section">
      <div class="modal-section-title">Données collectées</div>
      <p class="modal-text">Dans le cadre de l'utilisation de la plateforme Fleetra, nous collectons : les données de géolocalisation des véhicules en temps réel, les données de conduite (vitesse, accélération, ralenti), les informations d'identité des chauffeurs, et les données de connexion à la plateforme.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Finalité du traitement</div>
      <p class="modal-text">Les données sont traitées à des fins de supervision de flotte, de sécurité routière, de facturation, et d'amélioration de nos services. Elles ne sont jamais revendues à des tiers sans consentement explicite.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Conservation des données</div>
      <p class="modal-text">Les données de localisation sont conservées pendant 12 mois. Les données de facturation sont conservées pendant 5 ans conformément aux obligations légales en vigueur au Cameroun.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Vos droits</div>
      <p class="modal-text">Conformément à la loi N° 2010/021 du 21 décembre 2010 régissant le commerce électronique au Cameroun, vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Contactez-nous à : privacy@fleetra.cm</p>
    </div>
    <button class="modal-close" onclick="closeModal('privacyModal')">Fermer</button>
  </div>
</div>

<!-- CGU -->
<div class="modal-overlay" id="cguModal" onclick="closeModalOnBg(event,'cguModal')">
  <div class="modal-box">
    <div class="modal-title">FLEETRA</div>
    <div class="modal-subtitle">Conditions Générales d'Utilisation</div>
    <div class="modal-section">
      <div class="modal-section-title">Article 1 — Objet</div>
      <p class="modal-text">Les présentes Conditions Générales d'Utilisation régissent l'accès et l'utilisation de la plateforme Fleetra, solution de géolocalisation et de gestion de flotte de véhicules, éditée par Fleetra SAS.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Article 2 — Accès au service</div>
      <p class="modal-text">L'accès à la plateforme nécessite la création d'un compte utilisateur. L'utilisateur est responsable de la confidentialité de ses identifiants. Tout accès frauduleux engage la responsabilité de l'utilisateur.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Article 3 — Utilisation des données</div>
      <p class="modal-text">L'utilisateur s'engage à n'utiliser les données de géolocalisation que dans le cadre légal autorisé par la législation camerounaise, notamment en informant préalablement les chauffeurs de la mise en place d'un système de tracking.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Article 4 — Responsabilité</div>
      <p class="modal-text">Fleetra SAS ne saurait être tenue responsable en cas d'interruption du service pour maintenance ou force majeure. La disponibilité garantie est de 99% hors périodes de maintenance planifiée.</p>
    </div>
    <div class="modal-section">
      <div class="modal-section-title">Article 5 — Droit applicable</div>
      <p class="modal-text">Les présentes CGU sont soumises au droit camerounais. Tout litige sera porté devant les tribunaux compétents de Douala, Cameroun.</p>
    </div>
    <button class="modal-close" onclick="closeModal('cguModal')">Fermer</button>
  </div>
</div>

<script>
// ══════════════════════════════════════════
// DATA
// ══════════════════════════════════════════
const VD = {
  proxym:{ name:'Michel PARKER', init:'MP', color:'#F58220', phone:'+237 699 001 234', speed:'34', km:'124', ign:'07:14', trips:'4', addr:'Carrefour Bonamoussadi / maintenant', dist:'15.3 km', stxt:'En déplacement', scol:'var(--green)', plate:'CE 4521 AK', vname:'PROXYM', score:92, idleMin:12 },
  merc2: { name:'Alain BELLO',   init:'AB', color:'#2563eb', phone:'+237 677 005 678', speed:'52', km:'287', ign:'06:30', trips:'7', addr:'Logpom → Yaoundé / maintenant',    dist:'32.1 km', stxt:'En déplacement', scol:'var(--green)', plate:'CE 8821 BK', vname:'PROXYMMERC2', score:78, idleMin:8 },
  v4:    { name:'J-Paul MVOGO',  init:'JM', color:'#d97706', phone:'+237 655 012 345', speed:'0',  km:'56',  ign:'08:55', trips:'2', addr:'Zone Deido — Ralenti 18 min',       dist:'8.7 km',  stxt:'⚠ Ralenti (18 min)', scol:'var(--yellow)', plate:'LT 1234 YA', vname:'VEHICLE 4', score:67, idleMin:18 },
  merc1: { name:'Non associé',   init:'—',  color:'#6b7280', phone:'—',               speed:'—',  km:'0',   ign:'—',    trips:'0', addr:'Akwa Nord — Signal perdu / 12:14',  dist:'—',       stxt:'Hors ligne', scol:'var(--gray)', plate:'CE 0043 MK', vname:'PROXYM MERC1', score:0, idleMin:0 },
  v5:    { name:'Emma NGASSA',   init:'EN', color:'#dc2626', phone:'+237 691 009 988', speed:'68', km:'198', ign:'09:05', trips:'5', addr:'Route N3 → Yaoundé / maintenant',   dist:'41.2 km', stxt:'⚠ Excès vitesse', scol:'var(--red)', plate:'LT 9900 SW', vname:'VEHICLE 5', score:41, idleMin:4 }
};
const VA = { proxym:0, merc2:1, v4:1, merc1:2, v5:1 };
const TD = {
  t1:{veh:'PROXYMMERC2',vid:'merc2',driver:'Alain BELLO',phone:'+237 677 005 678',km:'287',time:'5h12',avg:'55',max:'87',stops:'3',pk:'merc2'},
  t2:{veh:'PROXYM',vid:'proxym',driver:'Michel PARKER',phone:'+237 699 001 234',km:'124',time:'3h22',avg:'37',max:'56',stops:'4',pk:'proxym'},
  t3:{veh:'VEHICLE 4',vid:'v4',driver:'J-Paul MVOGO',phone:'+237 655 012 345',km:'56',time:'1h45',avg:'32',max:'62',stops:'2',pk:'v4'},
  t4:{veh:'VEHICLE 5',vid:'v5',driver:'Emma NGASSA',phone:'+237 691 009 988',km:'198',time:'2h50',avg:'70',max:'94',stops:'1',pk:'v5'},
  t5:{veh:'PROXYM MERC1',vid:'merc1',driver:'—',phone:'—',km:'34',time:'52 min',avg:'39',max:'58',stops:'2',pk:'merc1'}
};
const PATHS = {
  proxym:[[175,72],[210,100],[255,88],[305,115],[340,98],[380,88],[420,100]],
  merc2: [[555,132],[498,152],[444,172],[415,205],[395,238],[370,260]],
  v4:    [[395,270],[365,295],[345,318],[325,338],[300,350]],
  v5:    [[742,88],[802,105],[865,118],[935,128],[1000,118],[1060,108]],
  merc1: [[295,202],[275,224],[255,246],[240,265]]
};
const ALERTS = {
  speed:  {title:'Excès vitesse · 87 km/h',veh:'Emma NGASSA · VEHICLE 5 · LT 9900 SW · N3',desc:'Vitesse : 87 km/h sur zone 70 km/h. Route N3 direction Yaoundé, km 14. Déclenché à 11:47.',phone:'+237 691 009 988',icon:'🚗💨',bg:'rgba(220,38,38,.15)',vid:'v5'},
  geo:    {title:'Geofence franchi',veh:'PROXYM MERC1 · CE 0043 MK · Zone Bepanda',desc:'Sortie de la zone "Zone Opérationnelle Sud" à 08:02. Durée hors zone : 1h14.',phone:'—',icon:'🔲',bg:'rgba(220,38,38,.12)',vid:'merc1'},
  idle:   {title:'Ralenti > 10 min · 18 min',veh:'J-Paul MVOGO · VEHICLE 4 · LT 1234 YA · Deido',desc:'Moteur au ralenti depuis 18 min à Deido. Seuil : 10 min. Coût estimé : 320 XAF gaspillés.',phone:'+237 655 012 345',icon:'😴',bg:'rgba(217,119,6,.15)',vid:'v4'},
  offline:{title:'GPS déconnecté',veh:'PROXYM MERC1 · CE 0043 MK · Akwa Nord',desc:'Signal GPS perdu depuis 12:14 (il y a 4h39). Dernière position : Avenue de Gaulle, Akwa Nord.',phone:'—',icon:'📡',bg:'rgba(107,114,128,.15)',vid:'merc1'},
  night:  {title:'Allumage hors horaires',veh:'Alain BELLO · PROXYMMERC2 · CE 8821 BK',desc:'Allumage à 05:47 avant plage autorisée (06:00–22:00). Durée avant plage : 13 min.',phone:'+237 677 005 678',icon:'🌙',bg:'rgba(217,119,6,.15)',vid:'merc2'},
  fuel:   {title:'Anomalie carburant +47%',veh:'PROXYM MERC1 · CE 0043 MK · Total Bonamoussadi',desc:'Plein : 47L. Consommation théorique : 32L. Écart +47% (15L).',phone:'—',icon:'⛽',bg:'rgba(217,119,6,.12)',vid:'merc1'}
};
const MAP_ICONS = { carte:'🗺️', satellite:'🛰️', hybride:'🌍', terrain:'⛰️' };
const REPLAY_TIMES=['06:30','06:45','07:00','07:15','07:30','07:45','08:00','08:15','08:30','08:45','09:00','09:15','09:30','09:45','10:00','10:15','10:30','10:45','11:00','11:15','11:30','11:45','12:00'];
const REPLAY_SPEEDS=[0,20,32,45,55,58,52,47,60,68,55,42,38,44,52,60,57,50,43,38,32,28,22];
const REPLAY_STOPS=[0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,3,3,3,3,3,3];

// ══ STATE ══
let curV='proxym', curT=null, curCtx=null;
let adtlPh='', adtlVid='v5';
let currentMapType='carte';
let replayTimer=null, replayProgress=0, replaySpeed=1, replayPlaying=false, replayTid=null;
let vehFilter='all', tripFilter='all', alertTypeFilter='all';
let tripStatsHidden=false;

// ══ CLOCK ══
setInterval(()=>{document.getElementById('clock').textContent=new Date().toTimeString().slice(0,8)},1000);
document.getElementById('clock').textContent=new Date().toTimeString().slice(0,8);

// ══ THEME ══
function toggleTheme(){
  const html=document.documentElement;
  const isDark=html.getAttribute('data-theme')==='dark';
  html.setAttribute('data-theme',isDark?'light':'dark');
  const track=document.getElementById('toggleTrack');
  const icon=document.getElementById('theme-icon');
  const lbl=document.getElementById('theme-label');
  if(isDark){track.classList.remove('on');icon.textContent='☀️';lbl.textContent='CLAIR';}
  else{track.classList.add('on');icon.textContent='🌙';lbl.textContent='SOMBRE';}
}

// ══ MAP TYPE ══
function toggleMapTypeDD(){document.getElementById('mapTypeDropdown').classList.toggle('open');}
function setMapType(type){
  currentMapType=type;
  ['carte','satellite','hybride','terrain'].forEach(t=>{
    document.getElementById('layer-'+t).classList.toggle('hidden',t!==type);
    document.getElementById('mtd-'+t).classList.toggle('active',t===type);
  });
  document.getElementById('mapTypeIcon').textContent=MAP_ICONS[type];
  document.getElementById('mapTypeDropdown').classList.remove('open');
  toast(`🗺️ Vue ${type.charAt(0).toUpperCase()+type.slice(1)}`);
}

// ══ USER DROPDOWN ══
function toggleUserDD(){
  const dd=document.getElementById('userDropdown');
  const chip=document.getElementById('userChip');
  const isOpen=dd.classList.contains('open');
  closeDD(); closeAllDropdowns();
  if(!isOpen){dd.classList.add('open');chip.classList.add('open');}
}
function closeAllDropdowns(){
  document.getElementById('userDropdown').classList.remove('open');
  document.getElementById('userChip').classList.remove('open');
}

// ══ MODALES ══
function openModal(id){closeAllDropdowns();document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
function closeModalOnBg(e,id){if(e.target.id===id)closeModal(id);}

// ══ CLOSE ON OUTSIDE CLICK ══
document.addEventListener('click',e=>{
  if(!e.target.closest('.nav-item'))closeDD();
  if(!e.target.closest('.map-type-wrap'))document.getElementById('mapTypeDropdown').classList.remove('open');
  if(!e.target.closest('.user-chip-wrap'))closeAllDropdowns();
});

// ══ TABS ══
function switchTab(t){
  ['flotte','trajets','alertes'].forEach(x=>{
    document.getElementById('tab-'+x).classList.toggle('active',x===t);
    document.getElementById('pane-'+x).classList.toggle('active',x===t);
  });
  if(t==='trajets'){renderTrips();updateReopenBtn();}
  else if(t==='alertes') renderAlerts();
  else if(t==='flotte') renderVehs();
  if(t!=='trajets') closeTrip();
}

// ══ SEARCH WITH CLEAR BUTTON ══
function doSearch(){
  const q=document.getElementById('searchInp').value.toLowerCase().trim();
  const clearBtn=document.getElementById('searchClear');
  clearBtn.classList.toggle('visible', q.length>0);

  const tab=document.querySelector('.ptab.active').id.replace('tab-','');
  if(tab==='flotte'){
    document.querySelectorAll('.vi').forEach(el=>{
      const match=!q||el.dataset.s.toLowerCase().includes(q);
      el.style.display=match?'':'none';
    });
  } else if(tab==='trajets'){
    document.querySelectorAll('.ti').forEach(el=>{
      const s=(el.dataset.s||'').toLowerCase()+(el.dataset.veh||'').toLowerCase();
      el.style.display=(!q||s.includes(q))?'':'none';
    });
  } else if(tab==='alertes'){
    document.querySelectorAll('.ai').forEach(el=>{
      const s=(el.dataset.s||'').toLowerCase();
      const match=!q||s.includes(q);
      el.style.display=match?'':'none';
    });
  }
}

function clearSearch(){
  document.getElementById('searchInp').value='';
  document.getElementById('searchClear').classList.remove('visible');
  // Re-render current tab without search filter
  const tab=document.querySelector('.ptab.active').id.replace('tab-','');
  if(tab==='flotte') renderVehs();
  else if(tab==='trajets') renderTrips();
  else if(tab==='alertes') renderAlerts();
}

// ══ SHOW-ALL BARS ══
function updateShowAllBar(pane,label,visible){
  const bar=document.getElementById('sab-'+pane);
  const lbl=document.getElementById('sab-'+pane+'-label');
  if(!bar)return;
  bar.classList.toggle('visible',visible);
  if(lbl&&label)lbl.textContent=label;
}

function showAllVeh(){
  curCtx=null;vehFilter='all';
  document.getElementById('contextBanner').classList.remove('visible');
  document.getElementById('driverStatsBar').classList.remove('visible');
  document.getElementById('summaryWidget').classList.remove('driver-ctx');
  updateSmartStats(null);updateSummaryWidget(null);updateMapKPIs(null);
  document.querySelectorAll('#vqf .qf').forEach(x=>x.classList.remove('active'));
  document.querySelector('#vqf [data-f="all"]').classList.add('active');
  renderVehs();toast('🔄 Tous les véhicules affichés');
}
function showAllTrips(){
  curCtx=null;tripFilter='all';
  document.getElementById('contextBanner').classList.remove('visible');
  document.getElementById('driverStatsBar').classList.remove('visible');
  document.getElementById('summaryWidget').classList.remove('driver-ctx');
  document.getElementById('tcCtx').style.display='none';
  updateSmartStats(null);updateSummaryWidget(null);updateMapKPIs(null);
  document.querySelectorAll('#tqf .qf').forEach(x=>x.classList.remove('active'));
  document.querySelector('#tqf [data-f="all"]').classList.add('active');
  renderTrips();toast('🔄 Tous les trajets affichés');
}
function showAllAlerts(){
  curCtx=null;alertTypeFilter='all';
  document.getElementById('contextBanner').classList.remove('visible');
  document.getElementById('driverStatsBar').classList.remove('visible');
  document.getElementById('summaryWidget').classList.remove('driver-ctx');
  document.getElementById('alertCtxBanner').classList.remove('visible');
  updateSmartStats(null);updateSummaryWidget(null);updateMapKPIs(null);
  document.querySelectorAll('#aqf .qf').forEach(x=>x.classList.remove('active'));
  document.querySelector('#aqf [data-at="all"]').classList.add('active');
  animVal('alertCritN','2');animVal('alertWarnN','3');animVal('alertOffN','1');
  document.getElementById('alert-tab-cnt').textContent='3';
  document.getElementById('notif-badge').textContent='3';
  renderAlerts();toast('🔄 Toutes les alertes affichées');
}

// ══ RENDER FUNCTIONS ══
function renderVehs(){
  const items=document.querySelectorAll('.vi');
  items.forEach(item=>{
    const statusMatch=vehFilter==='all'||item.dataset.f===vehFilter;
    const ctxMatch=!curCtx||item.dataset.id===curCtx;
    item.style.display=(statusMatch&&ctxMatch)?'':'none';
  });
  const filterActive=curCtx!==null||vehFilter!=='all';
  let label='';
  if(curCtx&&vehFilter!=='all')label=`${VD[curCtx]?.name?.split(' ')[0]} · ${vehFilter}`;
  else if(curCtx)label=`Véhicule : ${VD[curCtx]?.name?.split(' ')[0]}`;
  else if(vehFilter!=='all')label=`Statut : ${vehFilter}`;
  updateShowAllBar('flotte',label,filterActive);
}

function renderTrips(){
  const items=document.querySelectorAll('.ti');
  let cnt=0;
  items.forEach(item=>{
    const statusMatch=tripFilter==='all'||item.dataset.f===tripFilter;
    const ctxMatch=!curCtx||item.dataset.vid===curCtx;
    const show=statusMatch&&ctxMatch;
    item.style.display=show?'':'none';
    if(show)cnt++;
  });
  const tclbl=document.getElementById('tclbl');
  const tcCtx=document.getElementById('tcCtx');
  tclbl.textContent=cnt+' trajet'+(cnt>1?'s':'');
  if(curCtx){tcCtx.textContent=VD[curCtx]?.name?.split(' ')[0]||'';tcCtx.style.display='inline-flex';}
  else tcCtx.style.display='none';
  const filterActive=curCtx!==null||tripFilter!=='all';
  let label='';
  if(curCtx&&tripFilter!=='all')label=`${VD[curCtx]?.name?.split(' ')[0]} · ${tripFilter}`;
  else if(curCtx)label=`Chauffeur : ${VD[curCtx]?.name?.split(' ')[0]}`;
  else if(tripFilter!=='all')label=`Statut : ${tripFilter}`;
  updateShowAllBar('trajets',label,filterActive);
}

function renderAlerts(){
  const items=document.querySelectorAll('.ai');
  let crit=0,warn=0,off=0,total=0;
  items.forEach(item=>{
    let typeMatch=false;
    switch(alertTypeFilter){
      case 'all':typeMatch=true;break;
      case 'crit':typeMatch=item.classList.contains('cr');break;
      case 'warn':typeMatch=item.classList.contains('wa');break;
      case 'offline_type':typeMatch=item.classList.contains('of');break;
      default:typeMatch=item.dataset.at===alertTypeFilter;
    }
    const ctxMatch=!curCtx||item.dataset.vid===curCtx;
    const show=typeMatch&&ctxMatch;
    item.style.display=show?'':'none';
    if(show){total++;if(item.classList.contains('cr'))crit++;else if(item.classList.contains('wa'))warn++;else if(item.classList.contains('of'))off++;}
  });
  animVal('alertCritN',String(crit));animVal('alertWarnN',String(warn));animVal('alertOffN',String(off));
  const badge=total>0?String(total):'0';
  document.getElementById('alert-tab-cnt').textContent=badge;
  document.getElementById('notif-badge').textContent=badge;
  const ctxBanner=document.getElementById('alertCtxBanner');
  const ctxText=document.getElementById('alertCtxText');
  if(curCtx){ctxBanner.classList.add('visible');ctxText.textContent=total>0?`${VD[curCtx]?.name} · ${total} alerte${total>1?'s':''}`:`${VD[curCtx]?.name} · aucune alerte`;}
  else ctxBanner.classList.remove('visible');
  const filterActive=curCtx!==null||alertTypeFilter!=='all';
  let label='';
  if(curCtx&&alertTypeFilter!=='all')label=`${VD[curCtx]?.name?.split(' ')[0]} · ${alertTypeFilter}`;
  else if(curCtx)label=`Filtré : ${VD[curCtx]?.name?.split(' ')[0]}`;
  else if(alertTypeFilter!=='all')label=`Type : ${alertTypeFilter}`;
  updateShowAllBar('alertes',label,filterActive);
}

// ══ CONTEXT ══
function setContext(vid){
  curCtx=vid;const v=VD[vid];if(!v)return;
  const banner=document.getElementById('contextBanner');
  banner.classList.add('visible');
  document.getElementById('cbAv').textContent=v.init;
  document.getElementById('cbAv').style.background=`linear-gradient(135deg,${v.color},${v.color}aa)`;
  document.getElementById('cbName').textContent=v.name;
  document.getElementById('cbVeh').textContent=v.vname+' · '+v.plate;
  updateDriverStats(vid);updateSmartStats(vid);updateSummaryWidget(vid);updateMapKPIs(vid);
  const activeTab=document.querySelector('.ptab.active').id.replace('tab-','');
  if(activeTab==='trajets')renderTrips();
  else if(activeTab==='alertes')renderAlerts();
  else renderVehs();
}

function clearContext(){
  curCtx=null;
  document.getElementById('contextBanner').classList.remove('visible');
  document.getElementById('driverStatsBar').classList.remove('visible');
  document.getElementById('summaryWidget').classList.remove('driver-ctx');
  document.getElementById('alertCtxBanner').classList.remove('visible');
  updateSmartStats(null);updateSummaryWidget(null);updateMapKPIs(null);
  const activeTab=document.querySelector('.ptab.active').id.replace('tab-','');
  if(activeTab==='trajets')renderTrips();
  else if(activeTab==='alertes')renderAlerts();
  else renderVehs();
  toast('🔄 Contexte effacé — affichage complet');
}

function updateDriverStats(vid){
  const v=VD[vid];if(!v)return;
  document.getElementById('driverStatsBar').classList.add('visible');
  document.getElementById('dsbDriverName').textContent=v.name;
  animVal('dsbKm',v.km);animVal('dsbSpeed',v.speed+(v.speed!=='—'?' km/h':''));animVal('dsbTrips',v.trips);
  const alerts=VA[vid]||0;
  animVal('dsbAlerts',String(alerts));
  document.getElementById('dsbAlertBox').style.background=alerts>0?'var(--red-bg)':'var(--green-bg)';
  document.getElementById('dsbAlertBox').style.borderColor=alerts>0?'rgba(220,38,38,.2)':'rgba(22,163,74,.2)';
  document.getElementById('dsbAlerts').style.color=alerts>0?'var(--red)':'var(--green)';
  const score=v.score;
  animVal('dsbScore',score+'/100');
  const scoreEl=document.getElementById('dsbScore');
  scoreEl.style.color=score>=80?'var(--green)':score>=55?'var(--yellow)':'var(--red)';
  document.getElementById('dsbScoreBox').style.background=score>=80?'var(--green-bg)':score>=55?'var(--yellow-bg)':'var(--red-bg)';
  document.getElementById('dsbScoreBox').style.borderColor=score>=80?'rgba(22,163,74,.2)':score>=55?'rgba(217,119,6,.2)':'rgba(220,38,38,.2)';
}

function updateSmartStats(vid){
  if(!vid){animVal('statActifN','3');animVal('statArretN','1');animVal('statAlertN','3');animVal('statOfflineN','1');return;}
  const v=VD[vid];
  const isMoving=v.speed!=='—'&&parseInt(v.speed)>0&&!v.stxt.includes('Ralenti');
  const isIdle=v.stxt.includes('Ralenti');const isOffline=v.stxt.includes('Hors ligne');
  animVal('statActifN',isMoving?'1':'0');animVal('statArretN',isIdle?'1':'0');
  animVal('statAlertN',String(VA[vid]||0));animVal('statOfflineN',isOffline?'1':'0');
}

function updateSummaryWidget(vid){
  const sw=document.getElementById('summaryWidget');const title=document.getElementById('sumTitle');
  if(!vid){sw.classList.remove('driver-ctx');title.innerHTML='<span style="color:var(--color-primary)">●</span> Flotte · Aujourd\'hui';animVal('sumKm','699');animVal('sumEng','11h22');animVal('sumIdle','2h14');animVal('sumUtil','80%');return;}
  const v=VD[vid];sw.classList.add('driver-ctx');
  title.innerHTML=`<span style="color:var(--color-primary)">👤</span> ${v.name.split(' ')[0]}`;
  animVal('sumKm',v.km!=='—'?v.km:'0');
  const trips=parseInt(v.trips)||0;animVal('sumEng',trips>0?Math.round(trips*0.8*10)/10+'h':'0h');
  const idleH=Math.floor(v.idleMin/60)+'h'+(v.idleMin%60).toString().padStart(2,'0');
  animVal('sumIdle',v.idleMin>0?idleH:'0h00');animVal('sumUtil',v.score>0?v.score+'%':'—');
}

function updateMapKPIs(vid){
  if(!vid){
    animVal('kpiActifV','3');animVal('kpiArretV','1');animVal('kpiOfflineV','1');animVal('kpiAlertsV','3');animVal('kpiTripsV','14');
    document.getElementById('kpiActifL').textContent='actifs';document.getElementById('kpiArretL').textContent='arrêté';
    document.getElementById('kpiAlertsL').textContent='alertes';document.getElementById('kpiTripsL').textContent='trajets';
    ['kpi-actif','kpi-arret','kpi-offline','kpi-alerts','kpi-trips'].forEach(id=>document.getElementById(id).classList.remove('driver-ctx'));return;
  }
  const v=VD[vid];
  const isMoving=v.speed!=='—'&&parseInt(v.speed)>0&&!v.stxt.includes('Ralenti');
  const isIdle=v.stxt.includes('Ralenti');const isOffline=v.stxt.includes('Hors ligne');
  animVal('kpiActifV',isMoving?v.speed+' km/h':'—');animVal('kpiArretV',isIdle?v.idleMin+' min':'—');
  animVal('kpiOfflineV',isOffline?'1':'—');animVal('kpiAlertsV',String(VA[vid]||0));animVal('kpiTripsV',v.trips);
  document.getElementById('kpiActifL').textContent=isMoving?'vitesse':'actif';
  document.getElementById('kpiArretL').textContent=isIdle?'ralenti':'arrêt';
  document.getElementById('kpiAlertsL').textContent='alertes';document.getElementById('kpiTripsL').textContent='trajets auj.';
  ['kpi-actif','kpi-arret','kpi-offline','kpi-alerts','kpi-trips'].forEach(id=>document.getElementById(id).classList.add('driver-ctx'));
}

function animVal(id,val){
  const el=document.getElementById(id);if(!el)return;
  el.classList.remove('updated');void el.offsetWidth;el.textContent=val;el.classList.add('updated');
}

// ══ DROPDOWNS ══
function toggleDD(id,btn){const o=document.getElementById(id).classList.contains('open');closeDD();closeAllDropdowns();if(!o){document.getElementById(id).classList.add('open');btn.classList.add('open');}}
function closeDD(){document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));document.querySelectorAll('.nav-btn').forEach(b=>b.classList.remove('open'));}

// ══ VEHICLE SELECT ══
function selectVeh(id){
  curV=id;const v=VD[id];if(!v)return;
  closeTrip();stopReplay();
  document.querySelectorAll('.vi').forEach(el=>el.classList.toggle('sel',el.dataset.id===id));
  document.querySelectorAll('.vpin').forEach(p=>p.classList.toggle('sel',p.id==='vpin-'+id));
  setContext(id);
  document.getElementById('pav').textContent=v.init;
  document.getElementById('pav').style.background=`linear-gradient(135deg,${v.color},${v.color}99)`;
  document.getElementById('pnm').textContent=v.name;
  const st=document.getElementById('pst');
  st.innerHTML=`<div style="width:6px;height:6px;background:${v.scol};border-radius:50%"></div> ${v.stxt}`;
  st.style.color=v.scol;
  document.getElementById('pdt').textContent=v.dist;
  document.getElementById('pphn').textContent=v.phone;
  document.getElementById('pspd').innerHTML=v.speed+(v.speed!=='—'?' <span class="psu">km/h</span>':'');
  document.getElementById('pkm').innerHTML=v.km+(v.km!=='—'?' <span class="psu">km</span>':'');
  document.getElementById('pign').textContent=v.ign;
  document.getElementById('ptrps').textContent=v.trips+' / auj.';
  document.getElementById('padr').textContent=v.addr;
  document.getElementById('dpop').style.display='block';
  document.getElementById('adtl').style.display='none';
}
function closeP(){document.getElementById('dpop').style.display='none';}
function pShortcut(t){if(t==='history')toast('📊 Historique — fonctionnalité disponible en production');}
function callFromPop(){const v=VD[curV];if(v&&v.phone!=='—')toast(`📞 Appel → ${v.name} · ${v.phone}`);}
function goTrips(e,id){if(e)e.stopPropagation();if(id)selectVeh(id);switchTab('trajets');}
function goAlerts(id){if(id)setContext(id);switchTab('alertes');}

// ══ TRIP SELECT ══
function selectTrip(id){
  curT=id;tripStatsHidden=false;stopReplay();
  const t=TD[id];if(!t)return;
  document.querySelectorAll('.vpin').forEach(p=>{
    const vid=p.id.replace('vpin-','');
    p.style.opacity=vid===t.pk?'1':'0.07';p.style.filter=vid===t.pk?'none':'grayscale(1)';p.classList.toggle('sel',vid===t.pk);
  });
  document.querySelectorAll('.ti').forEach(el=>el.classList.toggle('sel',el.dataset.tid===id));
  const svg=document.getElementById('tpsvg');svg.style.display='block';
  const pts=PATHS[t.pk];
  if(pts&&pts.length>1){
    const d=pts.map((p,i)=>(i===0?'M':'L')+p[0]+' '+p[1]).join(' ');
    document.getElementById('tpbg').setAttribute('d',d);document.getElementById('tpln').setAttribute('d',d);
    const s=pts[0],e=pts[pts.length-1];
    ['tds','tdsi'].forEach(a=>{document.getElementById(a).setAttribute('cx',s[0]);document.getElementById(a).setAttribute('cy',s[1]);});
    ['tde','tdei'].forEach(a=>{document.getElementById(a).setAttribute('cx',e[0]);document.getElementById(a).setAttribute('cy',e[1]);});
    if(pts.length>2){const m=pts[Math.floor(pts.length/2)];const w=document.getElementById('wp1');w.setAttribute('cx',m[0]);w.setAttribute('cy',m[1]);w.setAttribute('display','');}
  }
  document.getElementById('tstl').textContent=`🛣️ ${t.veh} — ${t.driver}`;
  document.getElementById('tsph').textContent=t.phone;
  document.getElementById('tskm').textContent=t.km;document.getElementById('tstime').textContent=t.time;
  document.getElementById('tsavg').textContent=t.avg;document.getElementById('tsmax').textContent=t.max;
  document.getElementById('tsstops').textContent=t.stops;
  document.getElementById('reopenTripTooltip').textContent=`Voir stats — ${t.veh}`;
  document.getElementById('tststats').style.display='block';
  document.getElementById('reopenTripBtn').classList.remove('visible');
  document.getElementById('dpop').style.display='none';document.getElementById('adtl').style.display='none';
}

function hideTripStats(){tripStatsHidden=true;document.getElementById('tststats').style.display='none';updateReopenBtn();}
function reopenTripStats(){if(!curT)return;tripStatsHidden=false;document.getElementById('tststats').style.display='block';document.getElementById('reopenTripBtn').classList.remove('visible');}
function updateReopenBtn(){
  const onTrajets=document.getElementById('tab-trajets').classList.contains('active');
  document.getElementById('reopenTripBtn').classList.toggle('visible',curT!==null&&tripStatsHidden&&onTrajets);
}
function closeTrip(){
  curT=null;tripStatsHidden=false;
  document.querySelectorAll('.vpin').forEach(p=>{p.style.opacity='';p.style.filter='';p.classList.remove('sel');});
  document.getElementById('tpsvg').style.display='none';
  document.getElementById('tststats').style.display='none';
  document.getElementById('reopenTripBtn').classList.remove('visible');
  document.querySelectorAll('.ti').forEach(el=>el.classList.remove('sel'));
}
function callFromTrip(){if(!curT)return;const t=TD[curT];if(t&&t.phone!=='—')toast(`📞 Appel → ${t.driver} · ${t.phone}`);}

// ══ REPLAY ══
function startReplay(){
  const tid=curT||'t1';const t=TD[tid];if(!t)return;
  replayTid=tid;replayProgress=0;replayPlaying=false;
  const pts=PATHS[t.pk];
  document.getElementById('tpsvg').style.display='block';
  if(pts&&pts.length>1){const d=pts.map((p,i)=>(i===0?'M':'L')+p[0]+' '+p[1]).join(' ');document.getElementById('tpbg').setAttribute('d',d);document.getElementById('tpln').setAttribute('d',d);}
  document.getElementById('tststats').style.display='none';
  document.getElementById('replayPanel').style.display='block';
  document.getElementById('dpop').style.display='none';document.getElementById('adtl').style.display='none';
  document.getElementById('reopenTripBtn').classList.remove('visible');
  document.getElementById('rp-veh-name').textContent=t.veh;
  document.getElementById('rp-info').textContent=`${t.driver} · 28/02/2026 · ${t.km} km · ${t.time}`;
  document.getElementById('rp-slider').value=0;document.getElementById('rp-playbtn').textContent='▶';
  updateReplayDot(0);updateReplayStats(0);toast(`▶ Replay — ${t.veh}`);
}
function stopReplay(){
  clearInterval(replayTimer);replayPlaying=false;replayTimer=null;
  document.getElementById('replayPanel').style.display='none';document.getElementById('replayDot').style.display='none';
  document.getElementById('rp-playbtn').textContent='▶';updateReopenBtn();
}
function toggleReplay(){
  if(replayPlaying){clearInterval(replayTimer);replayPlaying=false;document.getElementById('rp-playbtn').textContent='▶';}
  else{replayPlaying=true;document.getElementById('rp-playbtn').textContent='⏸';
    replayTimer=setInterval(()=>{
      replayProgress=Math.min(100,replayProgress+replaySpeed*.8);
      document.getElementById('rp-slider').value=replayProgress;
      updateReplayDot(replayProgress);updateReplayStats(replayProgress);
      if(replayProgress>=100){clearInterval(replayTimer);replayPlaying=false;document.getElementById('rp-playbtn').textContent='▶';toast('✅ Replay terminé');}
    },100);
  }
}
function onSliderChange(v){replayProgress=parseFloat(v);updateReplayDot(v);updateReplayStats(v);}
function replayJump(dir){replayProgress=Math.max(0,Math.min(100,replayProgress+dir*10));document.getElementById('rp-slider').value=replayProgress;updateReplayDot(replayProgress);updateReplayStats(replayProgress);}
function setReplaySpeed(s,btn){replaySpeed=s;document.querySelectorAll('.rp-spd-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');}
function updateReplayDot(pct){
  const t=TD[replayTid]||TD['t1'];const pts=PATHS[t.pk];if(!pts||pts.length<2)return;
  const idx=(pct/100)*(pts.length-1);const i=Math.floor(idx);const frac=idx-i;
  const a=pts[Math.min(i,pts.length-1)];const b=pts[Math.min(i+1,pts.length-1)];
  const x=a[0]+(b[0]-a[0])*frac;const y=a[1]+(b[1]-a[1])*frac;
  const dot=document.getElementById('replayDot');const mapEl=document.getElementById('mapArea');const bx=mapEl.getBoundingClientRect();
  dot.style.display='block';dot.style.left=(x/1200)*bx.width+'px';dot.style.top=(y/680)*bx.height+'px';
}
function updateReplayStats(pct){
  const idx=Math.min(Math.floor((pct/100)*REPLAY_TIMES.length),REPLAY_TIMES.length-1);
  const t=TD[replayTid]||TD['t1'];const totalKm=parseFloat(t.km)||100;
  document.getElementById('rp-time').textContent=REPLAY_TIMES[idx];document.getElementById('rp-km').textContent=Math.round(totalKm*pct/100);
  document.getElementById('rp-spd').textContent=REPLAY_SPEEDS[idx];
  const mins=Math.round(pct/100*312);document.getElementById('rp-dur').textContent=Math.floor(mins/60)+'h'+(mins%60).toString().padStart(2,'0');
  document.getElementById('rp-stop').textContent=REPLAY_STOPS[idx];
}

// ══ ALERTS ══
function showAlert(type){
  const a=ALERTS[type];if(!a)return;adtlPh=a.phone;adtlVid=a.vid;
  document.getElementById('adic').textContent=a.icon;document.getElementById('adic').style.background=a.bg;
  document.getElementById('adtl-title').textContent=a.title;document.getElementById('adveh').textContent=a.veh;
  document.getElementById('addesc').textContent=a.desc;document.getElementById('adph').textContent=a.phone;
  document.getElementById('adphrow').style.display=a.phone==='—'?'none':'flex';
  document.getElementById('adtl').style.display='block';document.getElementById('dpop').style.display='none';
}
function closeAdtl(){document.getElementById('adtl').style.display='none';}
function callFromAdtl(){if(adtlPh!=='—')toast(`📞 Appel → ${adtlPh}`);}
function locateAlert(){closeAdtl();selectVeh(adtlVid);switchTab('flotte');}

// ══ FILTERS ══
function qfVeh(el,f){
  if(!el)return;vehFilter=f;
  document.querySelectorAll('#vqf .qf').forEach(x=>x.classList.remove('active'));
  el.classList.add('active');renderVehs();
}
function qfTrip(el,f){
  tripFilter=f;
  document.querySelectorAll('#tqf .qf').forEach(x=>x.classList.remove('active'));
  el.classList.add('active');renderTrips();
}
function qFilterAlerts(el,f){
  alertTypeFilter=f;
  if(el){document.querySelectorAll('#aqf .qf').forEach(x=>x.classList.remove('active'));el.classList.add('active');}
  if(f==='all'&&el){showAllAlerts();return;}
  renderAlerts();
}

// ══ DATE FILTER ══
function drPreset(p,el){
  document.querySelectorAll('.dr-sh').forEach(x=>x.classList.remove('active'));el.classList.add('active');
  const today=new Date(),fmt=d=>d.toISOString().slice(0,10);
  const tfrom=document.getElementById('tfrom');const tto=document.getElementById('tto');
  if(p==='today'){document.getElementById('dfrom').value=fmt(today);document.getElementById('dto').value=fmt(today);tfrom.value='00:00';tto.value='23:59';}
  else if(p==='yesterday'){const y=new Date(today);y.setDate(y.getDate()-1);document.getElementById('dfrom').value=fmt(y);document.getElementById('dto').value=fmt(y);tfrom.value='00:00';tto.value='23:59';}
  else if(p==='week'){const w=new Date(today);w.setDate(w.getDate()-7);document.getElementById('dfrom').value=fmt(w);document.getElementById('dto').value=fmt(today);tfrom.value='00:00';tto.value='23:59';}
  else if(p==='month'){const m=new Date(today);m.setDate(m.getDate()-30);document.getElementById('dfrom').value=fmt(m);document.getElementById('dto').value=fmt(today);tfrom.value='00:00';tto.value='23:59';}
  else if(p==='morning'){const d=fmt(today);document.getElementById('dfrom').value=d;document.getElementById('dto').value=d;tfrom.value='06:00';tto.value='12:00';}
  else if(p==='evening'){const d=fmt(today);document.getElementById('dfrom').value=d;document.getElementById('dto').value=d;tfrom.value='17:00';tto.value='23:59';}
  applyDR();
}
function applyDR(){toast(`📅 ${document.getElementById('dfrom').value} ${document.getElementById('tfrom').value} → ${document.getElementById('dto').value} ${document.getElementById('tto').value}`);}
function resetDR(){
  const today=new Date(),fmt=d=>d.toISOString().slice(0,10);
  document.getElementById('dfrom').value=fmt(today);document.getElementById('dto').value=fmt(today);
  document.getElementById('tfrom').value='00:00';document.getElementById('tto').value='23:59';
  document.querySelectorAll('.dr-sh').forEach(x=>x.classList.remove('active'));
  document.querySelector('.dr-sh').classList.add('active');toast('🔄 Filtres date réinitialisés');
}
function sortT(t,el){document.querySelectorAll('.srt').forEach(x=>x.classList.remove('active'));el.classList.add('active');toast(`Tri par ${t==='time'?'heure':t==='km'?'distance':'vitesse'}`);}

// ══ MAP ══
function fitMap(){
  closeTrip();stopReplay();closeP();closeAdtl();
  document.querySelectorAll('.vpin').forEach(p=>{p.style.opacity='';p.style.filter='';p.classList.remove('sel','dimmed');});
}
function handleMapBg(e){
  if(e.target===document.getElementById('mapArea')||e.target.tagName==='rect'||e.target.tagName==='path')closeDD();
}

let toastTimer;
function toast(msg){const t=document.getElementById('toast');t.textContent=msg;t.style.display='block';clearTimeout(toastTimer);toastTimer=setTimeout(()=>t.style.display='none',3200);}
function callD(e,name,phone){if(e)e.stopPropagation();toast(`📞 Appel → ${name} · ${phone}`);}

// ══ INIT ══
selectVeh('proxym');
</script>
</body>
</html>