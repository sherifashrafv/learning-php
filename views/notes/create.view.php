    <?php require base_path('views/partials/head.php'); ?>
    <div class="min-h-full">
      <?php require base_path('views/partials/NavBar.php'); ?>

      <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold tracking-tight text-white">Create Note</h1>
        </div>
      </header>
      <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

          <form method="POST" action="/notes">
            <div class="space-y-12">
              <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Body</h2>
                <p class="mt-1 text-sm/6 text-gray-400">This information will be displayed publicly so be careful what you share.</p>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                  <div class="col-span-full">
                    <label for="body" class="block text-sm/6 font-medium text-white">Body</label>
                    <div class="mt-2">
                      <textarea id="body" name="body" rows="3" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">
                        <?= $_POST['body'] ?? ''   ?>
                      </textarea>
                    </div>
                    <?php if (isset($errors['body'])) : ?>
                      <p class="text-red-500 text-lg mt-2"><?= $errors['body'] ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

            </div>

            <div class="mt-6 flex items-center justify-end gap-x-6">
              <button type="button" class="text-sm/6 font-semibold text-white">Cancel</button>
              <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
            </div>
          </form>

        </div>
      </main>
    </div>

    <?php require base_path('views/partials/foot.php'); ?>