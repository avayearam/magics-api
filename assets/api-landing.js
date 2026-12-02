(()=>{"use strict";
const root=document.documentElement;
const themeButton=document.getElementById("themeToggle");
if(themeButton){
  function setTheme(theme){root.dataset.theme=theme;themeButton.textContent=theme==="dark"?"☼":"☾";themeButton.setAttribute("aria-label",theme==="dark"?"تغییر تم به روشن":"تغییر تم به تیره");}
  let saved=null;try{saved=localStorage.getItem("magics_api_theme")}catch(_){}
  setTheme(saved==="dark"?"dark":"light");
  themeButton.addEventListener("click",()=>{const next=root.dataset.theme==="dark"?"light":"dark";setTheme(next);try{localStorage.setItem("magics_api_theme",next)}catch(_){}});
}
const authForm=document.getElementById("authForm");
if(!authForm)return;
const $=id=>document.getElementById(id);
const API="/robot-command.php";
const KEY="magics_robot_admin_key";
const apiStatus=$("apiStatus"),apiText=$("apiStatusText"),ledStatus=$("ledStatus");
const ledText=$("ledStateText"),chip=$("stateChip"),updated=$("updatedAt");
const feedback=$("feedback"),authCard=$("authCard"),authMessage=$("authMessage");
const keyInput=$("adminKey"),sessionCard=$("sessionCard");
const onButton=$("ledOnButton"),offButton=$("ledOffButton"),loginButton=authForm.querySelector("button[type=submit]");
let adminKey="",busy=false;
try{adminKey=sessionStorage.getItem(KEY)||""}catch(_){}
function note(message,kind){feedback.textContent=message;feedback.dataset.kind=kind||"";}
function apiIndicator(online,message){apiStatus.dataset.state=online?"online":"offline";apiText.textContent=message;}
function controls(enabled){onButton.disabled=!enabled||busy;offButton.disabled=!enabled||busy;}
function showAuth(ok){authCard.hidden=ok;sessionCard.hidden=!ok;controls(ok);}
function dateText(value){if(!value)return "هنوز فرمانی ثبت نشده";const d=new Date(value);if(Number.isNaN(d.getTime()))return "زمان ثبت نامشخص";return new Intl.DateTimeFormat("fa-IR",{dateStyle:"medium",timeStyle:"short"}).format(d);}
function render(data){const on=data.led===true;ledStatus.dataset.led=on?"on":"off";ledText.textContent=on?"روشن":"خاموش";chip.textContent=on?"ON":"OFF";updated.textContent=data.updated_at?"آخرین تغییر: "+dateText(data.updated_at):"هنوز فرمانی ثبت نشده";onButton.classList.toggle("is-active",on);offButton.classList.toggle("is-active",!on);}
async function readState(){try{const r=await fetch(API+"?_="+Date.now(),{method:"GET",cache:"no-store",headers:{Accept:"application/json"}});const d=await r.json();if(!r.ok||d.ok!==true)throw new Error(d.error||"HTTP "+r.status);apiIndicator(true,"ارتباط با Magics API برقرار است");render(d);return true;}catch(e){apiIndicator(false,"ارتباط با API برقرار نشد");note("خطا در دریافت وضعیت: "+e.message,"error");return false;}}
async function post(payload,key){const r=await fetch(API,{method:"POST",cache:"no-store",headers:{"Content-Type":"application/json",Accept:"application/json","X-Magics-Admin-Key":key},body:JSON.stringify(payload)});const d=await r.json().catch(()=>({}));if(!r.ok||d.ok!==true){const e=new Error(d.error||"HTTP "+r.status);e.status=r.status;throw e;}return d;}
async function verify(key){return post({action:"verify"},key);}
authForm.addEventListener("submit",async event=>{event.preventDefault();const key=keyInput.value.trim();if(!key)return;loginButton.disabled=true;authMessage.textContent="در حال بررسی کلید…";try{await verify(key);adminKey=key;try{sessionStorage.setItem(KEY,key)}catch(_){}keyInput.value="";authMessage.textContent="";showAuth(true);note("ورود موفق بود؛ حالا می‌توانی LED را کنترل کنی.","success");}catch(e){adminKey="";try{sessionStorage.removeItem(KEY)}catch(_){}authMessage.textContent=e.status===401?"کلید مدیریت صحیح نیست.":"خطا در ورود: "+e.message;}finally{loginButton.disabled=false;}});
async function setLed(value){if(!adminKey||busy)return;busy=true;controls(false);note(value?"در حال ارسال فرمان روشن شدن…":"در حال ارسال فرمان خاموش شدن…","");try{const d=await post({led:value},adminKey);render(d);note(value?"فرمان روشن شدن ثبت شد؛ ESP32 آن را در Poll بعدی دریافت می‌کند.":"فرمان خاموش شدن ثبت شد؛ ESP32 آن را در Poll بعدی دریافت می‌کند.","success");}catch(e){if(e.status===401){adminKey="";try{sessionStorage.removeItem(KEY)}catch(_){}showAuth(false);authMessage.textContent="نشست ورود منقضی شده است؛ دوباره وارد شو.";}note("فرمان ارسال نشد: "+e.message,"error");}finally{busy=false;controls(Boolean(adminKey));}}
onButton.addEventListener("click",()=>setLed(true));offButton.addEventListener("click",()=>setLed(false));
$("logoutButton").addEventListener("click",()=>{adminKey="";try{sessionStorage.removeItem(KEY)}catch(_){}showAuth(false);note("از پنل خارج شدی.","");});
async function init(){showAuth(false);await readState();if(adminKey){try{await verify(adminKey);showAuth(true);note("دسترسی مدیریت فعال است.","success");}catch(_){adminKey="";try{sessionStorage.removeItem(KEY)}catch(_){}showAuth(false);}}}
init();window.setInterval(readState,3000);
})();