<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TeamTrack') · TeamTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap">
    <style>
        body{margin:0;background:#0E1116;color:#E6EDF3;font-family:'Space Grotesk',system-ui,sans-serif;line-height:1.5}
        a{color:#2DD4BF;text-decoration:none}
        a:hover{color:#5EEAD4}
        .wrap{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px 20px;box-sizing:border-box}
        .brand{font-weight:700;font-size:26px;margin-bottom:6px}
        .brand span{color:#2DD4BF}
        .mono{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#2DD4BF}
        .card{background:#161B22;border:1px solid #222A35;border-radius:16px;padding:32px;width:100%;max-width:420px;box-sizing:border-box}
        .card h1{margin:0;font-size:26px}
        .muted{color:#8B96A5;margin:6px 0 0;font-size:15px}
        .input{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:13px 14px;color:#E6EDF3;font:inherit;font-size:15px;margin-top:8px}
        .input:focus{outline:2px solid #2DD4BF;outline-offset:1px}
        .label{font-size:14px;color:#8B96A5;display:block;margin-top:18px}
        .hint{font-size:12px;color:#8B96A5;margin-top:6px}
        .field-error{font-size:13px;color:#FCA5A5;margin-top:6px}
        .check{display:flex;align-items:center;gap:8px;font-size:14px;color:#8B96A5;margin-top:18px}
        .btn{display:block;width:100%;box-sizing:border-box;text-align:center;padding:14px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;margin-top:26px;font-family:inherit;cursor:pointer}
        .btn:hover{background:#5EEAD4}
        .err{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-bottom:18px}
        .ok{background:#0F2A22;border:1px solid #065F46;color:#6EE7B7;border-radius:10px;padding:12px 14px;font-size:14px;margin-bottom:18px}
        .foot{font-size:14px;color:#8B96A5;text-align:center;margin:22px 0 0}
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">Team<span>Track</span></div>
    <div class="mono" style="margin-bottom:28px">pemantauan kontribusi mahasiswa</div>
    @yield('content')
</div>
</body>
</html>
