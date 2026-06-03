    <?php require 'partials/head.php'; ?>
    <div class="min-h-full">

      <?php require 'partials/NavBar.php'; ?>

      <header class="relative bg-gray-800 border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold tracking-tight text-white">
            <!-- <?= htmlspecialchars($heading) ?> -->
             Hi, <?= $_SESSION['user']['email'] ?? 'Guest' ?>
          </h1>
        </div>
      </header>
      <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold tracking-tight text-white">Hello From Home Page</h1>
          <P class="text-white">
          </P>
        </div>
      </main>
    </div>


    <?php require 'partials/foot.php'; ?>