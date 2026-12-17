<?php
require_once __DIR__ . '/includes/layout.php';
renderPageStart('QRIS Quick Access');
?>
<main class="relative flex min-h-screen flex-col bg-white px-6 text-gray-900">

  <!-- Bantuan -->
  <div class="flex justify-end pt-12">
    <button type="button" class="flex items-center gap-2 text-lg text-sky-600">
      <span class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-sky-600 font-bold">
        ?
      </span>
      Bantuan
    </button>
  </div>

  <!-- Logo SeaBank -->
  <div class="mt-14 flex justify-center">
    <div class="flex items-center gap-3">
      <div class="flex h-20 w-20 items-center justify-center rounded-full border-[5px] border-orange-600 text-5xl font-bold text-orange-600">
        S
      </div>

      <h1 class="text-5xl font-bold tracking-tight text-orange-600">
        SeaBank
      </h1>
    </div>
  </div>

  <!-- Sambutan -->
  <div class="mt-24 text-center">
    <h2 class="text-2xl font-semibold">
      Selamat Datang Kembali
    </h2>
  </div>

  <!-- Input PIN -->
  <div class="mt-36 flex flex-col items-center">
    <p class="mb-5 text-xl text-gray-500">
      Masukkan PIN kamu
    </p>

    <input
      id="pin-input"
      type="password"
      inputmode="numeric"
      maxlength="6"
      value=""
      placeholder="● ● ● ● ● ●"
      class="w-full max-w-xs border-b-2 border-gray-200 bg-transparent py-3 text-center text-2xl tracking-[0.5em] outline-none focus:border-sky-500">

    <button
      id="login-btn"
      type="button"
      class="mt-8 w-full max-w-xs rounded-xl bg-orange-600 py-3 font-semibold text-white">
      Masuk
    </button>

    <!-- Akses QRIS tanpa login -->
    <button
      type="button"
      onclick="window.location.href='qris.php'"
      class="mt-8 flex w-full max-w-xs items-center justify-center gap-3 rounded-xl border-2 border-sky-600 py-4 font-semibold text-sky-600 hover:bg-sky-50">
      <span class="text-2xl">▦</span>
      Buka QRIS
    </button>

    <p class="mt-3 text-center text-xs text-gray-400">
      Akses scanner QRIS tanpa perlu login.
    </p>
  </div>

  <!-- Menu bawah -->
  <div class="mt-auto flex items-center justify-center gap-12 pb-12 pt-16">
    <button type="button" class="text-lg text-sky-600">
      Ganti Akun
    </button>

    <div class="h-8 w-px bg-gray-200"></div>

    <button type="button" class="text-lg text-sky-600">
      Lupa PIN?
    </button>
  </div>

</main>
<?php
$script = <<<'HTML'
  <script>
    (function () {
      var pinInput = document.getElementById("pin-input");
      var loginBtn = document.getElementById("login-btn");

      pinInput.addEventListener("input", function () {
        pinInput.value = pinInput.value.replace(/\D/g, "");
      });

      loginBtn.addEventListener("click", function () {
        if (pinInput.value.length !== 6) {
          alert("Masukkan PIN 6 digit.");
          return;
        }

        alert("Login ini masih berupa simulasi.");
      });
    })();
  </script>
HTML;
renderPageEnd($script);
