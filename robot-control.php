<!doctype html>
<html lang="fa" dir="rtl" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#09090b">
  <meta name="description" content="پنل کنترل ربات کوچک مجیک">
  <title>Magics Robot Control</title>
  <link rel="icon" href="/assets/logo-mark.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/api-landing.css?v=3">
  <script src="/assets/api-landing.js?v=3" defer></script>
</head>
<body class="robot-control-page">
  <div class="ambient ambient-a" aria-hidden="true"></div>
  <div class="ambient ambient-b" aria-hidden="true"></div>
  <header class="topbar">
    <div class="shell topbar-inner">
      <a class="brand" href="/">
        <img class="brand-mark" src="/assets/logo-mark.svg" width="46" height="46" alt="">
        <span class="brand-copy"><b dir="ltr">MAGICS</b><small>MINI ROBOT CONTROL</small></span>
      </a>
      <div class="top-actions"><a class="mini-cta" href="/">بازگشت به درگاه</a></div>
    </div>
  </header>

  <main class="shell robot-page-shell">
    <section class="robot-hero">
      <div class="eyebrow"><span class="violet-dot"></span><span dir="ltr">MAGICS LAB · REMOTE CONTROL</span></div>
      <h1>فرمان بده؛ <span>مجیک اجرا می‌کند!</span></h1>
      <p>کنترل LED ربات آموزشی از طریق اینترنت؛ بدون تغییر کد و بدون Deploy مجدد.</p>
      <div class="robot-api-status" id="apiStatus" data-state="loading">
        <i></i><span id="apiStatusText">در حال بررسی ارتباط با سرور مجیک…</span>
      </div>
    </section>

    <section class="robot-dashboard" aria-label="کنترل ربات">
      <article class="robot-panel robot-main-panel">
        <div class="robot-panel-head">
          <div><small>DEVICE CONTROL</small><h2>کنترل خروجی LED</h2></div>
          <span class="robot-device-tag"><i></i> MAGICS-LAB-01</span>
        </div>

        <div class="robot-stage" aria-hidden="true">
          <div class="robot-orbit orbit-one"></div><div class="robot-orbit orbit-two"></div>
          <span class="robot-spark spark-one">✦</span><span class="robot-spark spark-two">✧</span>
          <div class="robot-avatar">
            <div class="robot-ear ear-left"><i></i></div><div class="robot-ear ear-right"><i></i></div>
            <div class="robot-face">
              <span class="robot-eye eye-left"><i></i></span><span class="robot-eye eye-right"><i></i></span>
              <span class="robot-mouth"></span>
            </div>
          </div>
          <small class="robot-stage-caption">YOUR LITTLE MAGIC COMPANION</small>
        </div>

        <div class="robot-led-status" id="ledStatus" data-led="off">
          <span class="robot-led-orb"><i></i></span>
          <span class="robot-led-copy"><small>وضعیت فعلی LED</small><b id="ledStateText">خاموش</b><small id="updatedAt">هنوز فرمانی ثبت نشده</small></span>
          <strong class="robot-state-chip" id="stateChip">OFF</strong>
        </div>

        <div class="robot-command-buttons">
          <button class="robot-command on" id="ledOnButton" type="button" disabled><span>⏻</span> روشن کردن</button>
          <button class="robot-command off" id="ledOffButton" type="button" disabled><span>⏻</span> خاموش کردن</button>
        </div>
        <p class="robot-feedback" id="feedback" role="status" aria-live="polite">برای ارسال فرمان، ابتدا کلید مدیریت را وارد کن.</p>
      </article>

      <aside class="robot-side">
        <section class="robot-panel robot-auth-panel" id="authCard">
          <div class="robot-auth-icon">⌑</div>
          <small class="robot-kicker">SECURE ACCESS</small>
          <h2>ورود به پنل کنترل</h2>
          <p>برای جلوگیری از ارسال فرمان توسط افراد دیگر، کنترل ربات فقط با کلید مدیریت مجاز است.</p>
          <form id="authForm" autocomplete="off">
            <label for="adminKey">کلید مدیریت</label>
            <input id="adminKey" type="password" placeholder="کلید دسترسی را وارد کن" autocomplete="off" spellcheck="false" required>
            <button type="submit">تأیید و ورود <span>←</span></button>
          </form>
          <div class="robot-auth-message" id="authMessage" role="status" aria-live="polite"></div>
          <div class="robot-auth-note">◇ کلید فقط در نشست فعلی مرورگر نگهداری می‌شود.</div>
        </section>

        <section class="robot-panel robot-session-panel" id="sessionCard" hidden>
          <div><span class="robot-session-check">✓</span><span><b>دسترسی فعال است</b><small>پنل آماده ارسال فرمان است</small></span></div>
          <button id="logoutButton" type="button">خروج از پنل</button>
        </section>

        <section class="robot-panel robot-info-panel">
          <small class="robot-kicker">HOW IT WORKS</small>
          <h3>فرمان چطور به ربات می‌رسد؟</h3>
          <ol>
            <li><i>۱</i> انتخاب روشن یا خاموش در این صفحه</li>
            <li><i>۲</i> ذخیره فرمان در Magics API</li>
            <li><i>۳</i> دریافت فرمان توسط ESP32 در Poll بعدی</li>
          </ol>
          <div class="robot-info-foot">تغییر وضعیت از این صفحه نیازی به Deploy ندارد.</div>
        </section>
      </aside>
    </section>

    <footer class="robot-footer"><span dir="ltr">© 2026 MAGICS · BUILT WITH A LITTLE MAGIC</span><a href="/health.php">وضعیت سرویس API</a></footer>
  </main>
</body>
</html>
