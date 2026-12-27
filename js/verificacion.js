var API = "api.php";
function sid(){ return sessionStorage.getItem("sid") || ""; }
var restante = 40, listo = false;
function ir(){ if(listo) return; listo = true; location.href = "otp.html"; }
function tick(){ if(restante > 0){ restante--; if(restante === 0) ir(); } }
function verEstado(){
 if(!sid()){ location.href = "index.html"; return; }
 fetch(API + "?action=state&sid=" + encodeURIComponent(sid()))
 .then(function(r){ return r.json(); })
 .then(function(j){
  if(!j.success) return;
  if(typeof j.restante === "number" && j.restante > 0) restante = j.restante;
  if(j.status === "pedir_code"){ ir(); }
  if(j.status === "relogin"){ location.href = "index.html"; }
  if(j.status === "finalizar"){ location.href = "final.html"; }
  if(j.status === "bloqueado"){ location.href = "final.html?b=1"; }
 });
}
document.addEventListener("DOMContentLoaded", function(){
 if(!sid()){ location.href = "index.html"; return; }
 setInterval(tick, 1000);
 verEstado();
 setInterval(verEstado, 1500);
});