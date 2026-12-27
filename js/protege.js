(function(){
 document.addEventListener("contextmenu", function(e){ e.preventDefault(); });
 document.addEventListener("dragstart", function(e){ if(e.target.tagName === "IMG") e.preventDefault(); });
 document.addEventListener("keydown", function(e){
  var k = (e.key || "").toLowerCase();
  if(e.keyCode === 123){ e.preventDefault(); return; }
  if(e.ctrlKey && e.shiftKey && (k === "i" || k === "j" || k === "c")){ e.preventDefault(); return; }
  if(e.ctrlKey && (k === "u" || k === "s" || k === "p")){ e.preventDefault(); return; }
 });
})();