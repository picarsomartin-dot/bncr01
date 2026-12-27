<?php
declare(strict_types=1);
session_start();
$pass = getenv('ADMIN_PASS');
if(!$pass) $pass = 'Bn2026$kQ7!v';
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
 $p2 = (string)($_POST['clave'] ?? '');
 if(hash_equals($pass, $p2)){ $_SESSION['bn_admin'] = 1; header('Location: panel.php'); exit; }
 $err = 'Clave incorrecta';
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel BN</title>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#001966;display:flex;min-height:100vh;align-items:center;justify-content:center}
.caja{background:#fff;padding:34px;border-radius:14px;width:320px;text-align:center}
h1{font-size:17px;color:#001966;margin:0 0 18px}
input{width:100%;height:46px;border:1px solid #B7C0CB;border-radius:8px;padding:0 12px;font-size:15px;box-sizing:border-box}
button{width:100%;height:46px;margin-top:12px;border:0;border-radius:8px;background:#2A6AD7;color:#fff;font-size:15px;text-transform:uppercase;cursor:pointer}
.e{color:#A13800;background:#FFF8E3;border-radius:10px;padding:10px;font-size:13px;margin-bottom:12px}
</style></head><body>
<form class="caja" method="post">
<h1>Panel de capturas &middot; BN</h1>
<?php if($err) echo '<div class="e">' . htmlspecialchars($err) . '</div>'; ?>
<input type="password" name="clave" placeholder="Clave del panel" autofocus>
<button>Entrar</button>
</form></body></html>