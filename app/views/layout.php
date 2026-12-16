<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Tracteur - mvc</title>
<style>
 body{font-family:system-ui,sans-serif;margin:0;background:#f5f6f8;color:#222}
 nav{background:#1f3a5f;padding:10px 20px}
 nav a{color:#fff;text-decoration:none;margin-right:14px;font-size:14px}
 nav a:hover{text-decoration:underline}
 main{max-width:1000px;margin:20px auto;padding:0 16px}
 table{border-collapse:collapse;width:100%;background:#fff;margin:10px 0 24px}
 th,td{border:1px solid #ddd;padding:6px 10px;text-align:left;font-size:14px}
 th{background:#e8edf4} td.n{text-align:right}
 form{background:#fff;padding:14px;border:1px solid #ddd;margin-bottom:20px}
 label{display:block;margin:8px 0 2px;font-size:13px}
 input,select{padding:6px;min-width:220px} button{margin-top:12px;padding:7px 16px}
 .err{background:#fde2e2;padding:8px;border:1px solid #e99}
 .ok{background:#dff5e0;padding:8px;border:1px solid #8c8}
</style>
</head>
<body>
<nav>
 <a href="/">Liste journalière</a>
 <a href="/benefice">benefice</a>
 <a href="/disponibles">Disponibilité</a>
  <a href="/intervention/nouveau">demande d'intervention</a>
  <a href="/salaires">Salaires</a>
  <a href="/benefice-jour">Bénéfice par jour</a>

</nav>
<?= $body ?></body>
</html>
