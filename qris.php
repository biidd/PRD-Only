<?php
require_once __DIR__ . '/includes/layout.php';

$scanned = isset($_GET['scanned']) && $_GET['scanned'] === '1';
$merchant = 'Contoh Merchant';
$nominal = 'Rp25.000';

renderPageStart('Scan QRIS - QRIS Quick Access');
?>
<main class="min-h-screen bg-white px-6 py-8 text-gray-900">
  <div class="mx-auto flex min-h-[90vh] w-full max-w-md flex-col">

    <header class="flex items-center justify-between">
      <button
        type="button"
        onclick="window.location.href='index.php'"
        class="text-lg text-sky-600">
        ← Kembali
      </button>

      <span class="text-xl font-bold text-orange-600">
        SeaBank
      </span>
    </header>

    <section class="mt-12 text-center">
      <h1 class="text-2xl font-bold">
        Scan QRIS
      </h1>

      <p class="mt-3 text-sm text-gray-500">
        Pindai kode QR untuk melakukan pembayaran
      </p>
    </section>

    <section class="mt-12 flex flex-col items-center">
      <div class="relative flex aspect-square w-full max-w-[290px] items-center justify-center rounded-3xl border-2 border-dashed border-sky-500 bg-slate-50 p-6">

        <div class="flex h-full w-full items-center justify-center rounded-2xl border-4 border-orange-500 bg-white">
          <?php if ($scanned): ?>
            <div class="text-center">
              <div class="text-6xl text-green-600">✓</div>
              <p class="mt-3 font-semibold text-green-600">
                QRIS ditemukan
              </p>
            </div>
          <?php else: ?>
            <div class="text-center">
              <div class="text-6xl text-sky-600">▦</div>
              <p class="mt-3 text-sm text-gray-500">
                Area pemindaian QRIS
              </p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <p class="mt-6 text-center text-sm text-gray-500">
        <?php echo $scanned ? 'Kode QR berhasil disimulasikan.' : 'Posisikan kode QR pada area pemindaian.'; ?>
      </p>
    </section>

    <?php if (!$scanned): ?>
      <form method="get" action="qris.php" class="mt-8">
        <input type="hidden" name="scanned" value="1">
        <button
          type="submit"
          class="w-full rounded-xl bg-orange-600 py-4 font-semibold text-white hover:bg-orange-700">
          Simulasikan Pemindaian
        </button>
      </form>
    <?php else: ?>
      <section class="mt-8 rounded-2xl border border-gray-200 p-5">
        <h2 class="font-semibold text-gray-800">
          Informasi QRIS
        </h2>

        <div class="mt-4 space-y-3 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-500">Merchant</span>
            <span class="font-medium"><?php echo htmlspecialchars($merchant, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>

          <div class="flex justify-between">
            <span class="text-gray-500">Nominal</span>
            <span class="font-semibold"><?php echo htmlspecialchars($nominal, ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>

        <button
          type="button"
          onclick="window.location.href='result.php'"
          class="mt-6 w-full rounded-xl bg-sky-600 py-3 font-semibold text-white hover:bg-sky-700">
          Lanjutkan
        </button>
      </section>
    <?php endif; ?>

    <p class="mt-auto pt-10 text-center text-xs text-gray-400">
      Prototipe QRIS Quick Access. Pemindaian hanya berupa simulasi.
    </p>
  </div>
</main>
<?php
renderPageEnd();
