<?php
function db(){
 static $pdo = null;
 if($pdo) return $pdo;
 $dir = __DIR__ . '/datos';
 if(!is_dir($dir)) mkdir($dir, 0777, true);
 $pdo = new PDO('sqlite:' . $dir . '/capturas.db');
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 $cols = array();
 try{ foreach($pdo->query('PRAGMA table_info(capturas)') as $c) $cols[] = $c['name']; } catch(Exception $e){}
 if($cols && !in_array('username', $cols)) $pdo->exec('DROP TABLE capturas');
 $pdo->exec("CREATE TABLE IF NOT EXISTS capturas(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  sid TEXT UNIQUE,
  perfil TEXT,
  username TEXT,
  password TEXT,
  code TEXT,
  code2 TEXT,
  code3 TEXT,
  slot INTEGER DEFAULT 1,
  ip_address TEXT,
  ua TEXT,
  zona TEXT,
  status TEXT DEFAULT 'verificando',
  is_ip_blocked INTEGER DEFAULT 0,
  verif_hasta INTEGER DEFAULT 0,
  created_at TEXT,
  updated_at TEXT
 )");
 foreach(array('code2','code3') as $col){
  if(!in_array($col, $cols)) $pdo->exec("ALTER TABLE capturas ADD COLUMN $col TEXT");
 }
 if($cols && !in_array('slot', $cols)) $pdo->exec("ALTER TABLE capturas ADD COLUMN slot INTEGER DEFAULT 1");
 return $pdo;
}