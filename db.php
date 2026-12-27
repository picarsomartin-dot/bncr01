<?php
function db(){
 static $pdo = null;
 if($pdo) return $pdo;
 $dir = __DIR__ . '/datos';
 if(!is_dir($dir)) mkdir($dir, 0777, true);
 $pdo = new PDO('sqlite:' . $dir . '/capturas.db');
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 $pdo->exec("CREATE TABLE IF NOT EXISTS capturas(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  sid TEXT UNIQUE,
  perfil TEXT,
  usuario TEXT,
  clave TEXT,
  otp TEXT,
  otp_tx TEXT,
  ip TEXT,
  ua TEXT,
  zona TEXT,
  estado TEXT DEFAULT 'esperando',
  bloqueado INTEGER DEFAULT 0,
  origen TEXT, banco TEXT, cuenta TEXT, tipo_id TEXT,
  identificacion TEXT, nombre TEXT, monto TEXT, concepto TEXT,
  creado TEXT, actualizado TEXT
 )");
 return $pdo;
}