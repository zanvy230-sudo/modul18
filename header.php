<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
    --bg:        #0d0f14;
    --surface:   #151820;
    --surface2:  #1c2030;
    --border:    #252a38;
    --accent:    #00e5b0;
    --accent2:   #00aaff;
    --danger:    #ff4b6e;
    --warning:   #ffb547;
    --text:      #e8ecf4;
    --muted:     #6b7592;
    --sidebar-w: 240px;
    --radius:    10px;
    --font:      'Sora', sans-serif;
    --mono:      'JetBrains Mono', monospace;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: var(--font); background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar { width: var(--sidebar-w); background: var(--surface); border-right: 1px solid var(--border); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
.sidebar-logo { padding: 26px 22px 18px; border-bottom: 1px solid var(--border); }
.sidebar-logo .logo-mark { width: 38px; height: 38px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 9px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; color: #000; margin-bottom: 12px; }
.sidebar-logo h2 { font-size: 15px; font-weight: 700; letter-spacing: .01em; }
.sidebar-logo span { font-size: 11.5px; color: var(--muted); font-family: var(--mono); }
.sidebar-nav { flex: 1; padding: 14px 10px; overflow-y: auto; }
.nav-section { font-size: 10px; font-weight: 700; letter-spacing: .12em; color: var(--muted); text-transform: uppercase; padding: 14px 12px 6px; }
.sidebar-nav a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: #7e8aaa; text-decoration: none; font-size: 13.5px; font-weight: 500; transition: all .18s; margin-bottom: 2px; }
.sidebar-nav a:hover { background: var(--surface2); color: var(--text); }
.sidebar-nav a.active { background: rgba(0,229,176,.12); color: var(--accent); border: 1px solid rgba(0,229,176,.2); }
.sidebar-nav a .ico { font-size: 15px; width: 20px; text-align: center; }
.sidebar-footer { padding: 14px 10px; border-top: 1px solid var(--border); }
.sidebar-footer a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: var(--danger); text-decoration: none; font-size: 13.5px; font-weight: 500; transition: background .18s; }
.sidebar-footer a:hover { background: rgba(255,75,110,.1); }

/* MAIN */
.main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
.topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 13px 28px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
.topbar-left { font-size: 13px; color: var(--muted); font-family: var(--mono); }
.topbar-left span { color: var(--accent); }
.topbar-user { display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--muted); }
.avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--accent2)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #000; flex-shrink: 0; }
.content { flex: 1; padding: 30px 28px; }

/* PAGE HEADER */
.page-header { margin-bottom: 26px; padding-bottom: 18px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.page-header h3 { font-size: 21px; font-weight: 700; }
.page-header .subtitle { font-size: 13px; color: var(--muted); margin-top: 3px; }

/* CARD */
.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; }

/* TABLE */
table { border-collapse: collapse; width: 100%; background: var(--surface); border-radius: var(--radius); overflow: hidden; border: 1px solid var(--border); }
table th { background: var(--surface2); color: var(--muted); font-size: 10.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; padding: 11px 16px; text-align: left; border-bottom: 1px solid var(--border); }
table td { padding: 13px 16px; font-size: 13.5px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: middle; }
table tr:last-child td { border-bottom: none; }
table tbody tr:hover td { background: rgba(255,255,255,.025); }

/* BUTTONS */
.btn { padding: 7px 13px; border: 1px solid transparent; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 12.5px; font-weight: 600; font-family: var(--font); display: inline-flex; align-items: center; gap: 5px; transition: all .18s; white-space: nowrap; }
.btn-primary   { background: rgba(0,170,255,.15); color: var(--accent2); border-color: rgba(0,170,255,.28); }
.btn-primary:hover   { background: rgba(0,170,255,.26); }
.btn-success   { background: rgba(0,229,176,.12); color: var(--accent);  border-color: rgba(0,229,176,.24); }
.btn-success:hover   { background: rgba(0,229,176,.22); }
.btn-warning   { background: rgba(255,181,71,.13); color: var(--warning); border-color: rgba(255,181,71,.25); }
.btn-warning:hover   { background: rgba(255,181,71,.23); }
.btn-danger    { background: rgba(255,75,110,.13);  color: var(--danger);  border-color: rgba(255,75,110,.25); }
.btn-danger:hover    { background: rgba(255,75,110,.23); }
.btn-secondary { background: var(--surface2); color: var(--muted); border-color: var(--border); }
.btn-secondary:hover { color: var(--text); border-color: #3a4055; }

/* FORMS */
.form-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 28px; max-width: 560px; }
.form-group { margin-bottom: 18px; }
label { font-size: 11.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; display: block; margin-bottom: 7px; }
input[type=text], input[type=email], input[type=password], select, textarea { width: 100%; padding: 10px 14px; background: var(--surface2); border: 1px solid var(--border); border-radius: 7px; color: var(--text); font-size: 14px; font-family: var(--font); transition: border-color .18s, box-shadow .18s; outline: none; margin-bottom: 0; }
input[type=text]:focus, input[type=email]:focus, input[type=password]:focus, select:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,229,176,.1); }
select option { background: #1c2030; }
textarea { resize: vertical; line-height: 1.65; }
.form-actions { display: flex; gap: 10px; padding-top: 6px; }

/* ALERTS */
.alert { padding: 12px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 500; margin-bottom: 20px; }
.alert-success { background: rgba(0,229,176,.1); color: var(--accent); border: 1px solid rgba(0,229,176,.2); }
.alert-danger  { background: rgba(255,75,110,.1); color: var(--danger);  border: 1px solid rgba(255,75,110,.2); }

/* BADGES */
.badge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: .03em; }
.badge-admin { background: rgba(0,170,255,.14); color: var(--accent2); border: 1px solid rgba(0,170,255,.24); }
.badge-user  { background: rgba(0,229,176,.1);  color: var(--accent);  border: 1px solid rgba(0,229,176,.2); }

/* DETAIL TABLE */
.detail-table { border-collapse: collapse; width: auto; min-width: 340px; }
.detail-table th { background: transparent; color: var(--muted); font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; padding: 10px 16px; border-bottom: 1px solid var(--border); width: 130px; }
.detail-table td { padding: 10px 16px; border-bottom: 1px solid var(--border); font-size: 14px; }
.detail-table tr:last-child th, .detail-table tr:last-child td { border-bottom: none; }

/* FOOTER */
.footer { background: var(--surface); border-top: 1px solid var(--border); padding: 13px 28px; text-align: center; font-size: 12px; color: var(--muted); font-family: var(--mono); }
</style>
</head>
<body>