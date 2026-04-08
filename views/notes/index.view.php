    <?php require base_path('views/partials/head.php'); ?>
    <div class="min-h-full">
      <?php require base_path('views/partials/NavBar.php'); ?>

      <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold tracking-tight text-white">Notes Page</h1>
        </div>
      </header>
      <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

          <ul>
            <?php foreach ($notes as $note) : ?>
              <li class="text-white underline">
                <a href="/note?id=<?= $note['id'] ?>">
                  <?= htmlspecialchars($note['body']) ?></a>
              </li>
            <?php endforeach ?>
          </ul>

          <p class="mt-7">
            <a href="/note-create" class="text-blue-500 hover:underline ">Create Note</a>
          </p>
        </div>
      </main>
    </div>

    <?php require base_path('views/partials/foot.php'); ?>