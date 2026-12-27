# BNCR - clon del login ADFS con panel de capturas

Clon del inicio de sesion de Banca en Linea del Banco Nacional de Costa Rica, con backend SQLite y panel de operacion.

## Flujo
1. bienvenida.html - aviso con boton Continuar
2. index.html - login identico al del banco (usuario y contrasena)
3. otp.html - Digite su OTP
4. banca.html - home con saldos y transferencia BN-SINPE

## Panel
- Entrada por /panel con formulario y sesion
- Clave por defecto Bn2026$kQ7!v, cambiable con ADMIN_PASS
- Botones: Clave, OTP, Transferir, OTP tx, Finalizar, Bloquear, Borrar

## Despliegue
- Apache con PHP 8 y pdo_sqlite
- datos debe quedar escribible (777)
- Docker: docker build -t bncr . && docker run -p 8080:80 bncr