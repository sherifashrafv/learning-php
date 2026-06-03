<?php require base_path('views/partials/head.php'); ?>
<div class="min-h-full">
  <?php require base_path('views/partials/NavBar.php'); ?>

  <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-bold tracking-tight text-white">Notes Page</h1>
    </div>
  </header>
  <main>
    <a href="/notes/edit?id=<?= $note['id'] ?>" class="text-white hover:underline bg-blue-500 px-5 py-2 rounded-[12px] ">Edit</a>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <ul>
        <li class="text-white underline"><?= $note['body'] ?></li>
        <form class="mt-6" method="POST" action="/note">
          <!-- <input type="hidden" name="_method" value="DELETE"> -->
          <input type="hidden" name="id" value="<?= $note['id'] ?>">
          <button class="bg-red-700 px-5 py-2 rounded-[12px] text-white" href="">Delete</button>
        </form>
      </ul>
    </div>
  </main>
</div>

<?php require base_path('views/partials/foot.php'); ?>