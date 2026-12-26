<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Turath Med')</title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0}body{font-family:Cairo,sans-serif;color:#1d2f4a;background:#fff;line-height:1.8}
img{max-width:100%}a{color:inherit;text-decoration:none}
.wrap{width:min(1140px,92%);margin:auto}
nav{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 0;flex-wrap:wrap}
h1{font-size:clamp(2rem,5.5vw,4rem);line-height:1.35}h2{font-size:clamp(1.4rem,3vw,2.2rem);margin-bottom:20px}
.btn{display:inline-block;border:0;cursor:pointer;background:var(--accent,#74b9a0);color:#10202f;padding:11px 26px;border-radius:8px;font:800 1rem Cairo}
.grid{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(min(230px,100%),1fr))}
section{padding:56px 0}.photo{background:linear-gradient(135deg,var(--dark,#1d2f4a),var(--accent,#74b9a0)) center/cover}
input,select{width:100%;padding:11px;border:1px solid #c9d3df;border-radius:8px;font:1rem Cairo;margin-bottom:12px}
:focus-visible{outline:3px solid #74b9a0;outline-offset:2px}
</style>
@stack('css')
</head>
<body>@yield('body')</body>
</html>
