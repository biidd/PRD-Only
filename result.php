<?php
require_once __DIR__ . '/includes/layout.php';

$merchant = 'Contoh Merchant';
$metode = 'QRIS';
$nominal = 'Rp25.000';
$status = 'Berhasil (Simulasi)';

renderPageStart('Simulasi Berhasil - QRIS Quick Access');
?>
  <main class="min-h-screen bg-white px-6 py-8 text-gray-900">
    <div class="mx-auto flex min-h-[90vh] w-full max-w-md flex-col">

      <header class="flex items-center justify-between">
        <button
          type="button"
          onclick="window.location.href='qris.php'"
          class="text-lg text-sky-600"
        >
          ← Kembali
        </button>

        <span class="text-xl font-bold text-orange-600">
          SeaBank
        </span>
      </header>

      <section class="mt-20 text-center">
        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-green-50 text-6xl text-green-600">
          ✓
        </div>

        <h1 class="mt-7 text-2xl font-bold">
          Simulasi Berhasil
        </h1>

        <p class="mt-3 text-sm text-gray-500">
          Pemindaian QRIS berhasil disimulasikan.
        </p>
      </section>

      <section class="mt-12 rounded-2xl border border-gray-200 p-6">
        <h2 class="mb-6 text-center font-semibold">
          Detail Transaksi
        </h2>

        <div class="space-y-5 text-sm">
          <div class="flex justify-between gap-4">
            <span class="text-gray-500">Merchant</span>
            <span class="font-medium"><?php echo htmlspecialchars($merchant, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>

          <div class="flex justify-between">
            <span class="text-gray-500">Metode</span>
            <span class="font-medium"><?php echo htmlspecialchars($metode, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>

          <div class="flex justify-between">
            <span class="text-gray-500">Nominal</span>
            <span class="font-semibold"><?php echo htmlspecialchars($nominal, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>

          <div class="flex justify-between">
            <span class="text-gray-500">Status</span>
            <span class="font-semibold text-green-600">
              <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </div>
        </div>

        <div class="mt-6 rounded-xl bg-orange-50 p-4 text-center">
          <p class="text-sm text-orange-700">
            Ini hanya prototipe. Tidak ada pembayaran atau
            pemindahan dana sungguhan.
          </p>
        </div>
      </section>

      <button
        type="button"
        onclick="window.location.href='index.php'"
        class="mt-8 w-full rounded-xl bg-orange-600 py-4 font-semibold text-white hover:bg-orange-700"
      >
        Kembali ke Halaman Login
      </button>

      <p class="mt-auto pt-8 text-center text-xs text-gray-400">
        QRIS Quick Access Prototype
      </p>
    </div>
  </main>
<?php
renderPageEnd();
