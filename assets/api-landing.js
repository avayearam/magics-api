(()=>{"use strict";
const root=document.documentElement;
const themeButton=document.getElementById("themeToggle");
if(themeButton){
  function setTheme(theme){root.dataset.theme=theme;themeButton.textContent=theme==="dark"?"☼":"☾";themeButton.setAttribute("aria-label",theme==="dark"?"تغییر تم به روشن":"تغییر تم به تیره");}
  let saved=null;try{saved=localStorage.getItem("magics_api_theme")}catch(_){}
  setTheme(saved==="dark"?"dark":"light");
  themeButton.addEventListener("click",()=>{const next=root.dataset.theme==="dark"?"light":"dark";setTheme(next);try{localStorage.setItem("magics_api_theme",next)}catch(_){}});
}
const $=id=>document.getElementById(id);
const onButton=$("ledOnButton"),offButton=$("ledOffButton");
if(!onButton||!offButton)return;
const API="/robot-command.php";
let busy=false, reading=false, ready=false;
try{sessionStorage.removeItem("magics_robot_admin_key")}catch(_){}
function note(message,kind){$("feedback").textContent=message;$("feedback").dataset.kind=kind||"";}
function controls(){onButton.disabled=offButton.disabled=busy||!ready;}
function apiIndicator(online){$("apiStatus").dataset.state=online?"online":"offline";$("apiStatusText").textContent=online?"ارتباط با Magics API برقرار است":"ارتباط با API برقرار نشد";}
function render(d){if(typeof d.led!=="boolean")throw new Error("invalid_led");const on=d.led;$("ledStatus").dataset.led=on?"on":"off";$("ledStateText").textContent=on?"روشن":"خاموش";$("stateChip").textContent=on?"ON":"OFF";$("updatedAt").textContent=d.updated_at?"آخرین تغییر: "+new Date(d.updated_at).toLocaleString("fa-IR"):"هنوز فرمانی ثبت نشده";onButton.classList.toggle("is-active",on);offButton.classList.toggle("is-active",!on);}
async function request(options){const r=await fetch(API,{cache:"no-store",...options});const d=await r.json();if(!r.ok||d.ok!==true)throw new Error(d.error||"HTTP "+r.status);return d;}
async function readState(){if(busy||reading)return;reading=true;try{const d=await request({method:"GET"});if(!busy){render(d);apiIndicator(true);if(!ready)note("آماده ارسال فرمان","success");ready=true;}}catch(e){if(!busy){ready=false;apiIndicator(false);note("خطا در دریافت وضعیت: "+e.message,"error");}}finally{reading=false;controls();}}
async function setLed(value){if(busy||!ready)return;busy=true;controls();note("در حال ارسال فرمان…");try{const d=await request({method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({led:value})});render(d);apiIndicator(true);note("فرمان ثبت شد؛ در درخواست بعدی ESP32 دریافت می‌شود.","success");}catch(e){note("فرمان ثبت نشد: "+e.message,"error");}finally{busy=false;controls();}}
onButton.addEventListener("click",()=>setLed(true));offButton.addEventListener("click",()=>setLed(false));
readState();setInterval(readState,3000);
})();
