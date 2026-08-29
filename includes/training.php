<?php require_once __DIR__ . '/../data/courses.php'; ?>

<main>
    <section class="relative flex min-h-[560px] items-end overflow-hidden bg-[#081126] pb-14 pt-32 sm:min-h-[620px] sm:pb-20 lg:min-h-[660px] lg:pb-24">
        <div class="absolute inset-0">
            <img src="/assets/images/training hero.jpg" alt="BridgeGap training session" class="h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-[#050b1b]/45"></div>
            <!-- <div class="absolute inset-0 bg-gradient-to-r from-[#050b1b]/35 via-[#050b1b]/30 to-transparent"></div> -->
        </div>
        <div class="relative z-10 mx-auto w-full px-5 sm:px-8 lg:px-11">
            <div class="max-w-[610px] font-general">
               <div class="relative bg-[#525E82]/[18%] mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-gray-200">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-gray-400/50"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-gray-400/50"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-gray-400/50"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-gray-400/50"></span>
                    <span class="h-2 w-2 rounded-full bg-[#f5ed42]"></span>
                    TRAINING
                </div>
                <h1 class="font-nib text-[42px] leading-[1.05] text-white sm:text-[58px] lg:text-[68px]">Equip your people for the work that's next.</h1>
                <p class="mt-6 max-w-[480px] text-xs leading-[1.6] text-gray-200 sm:text-[13px]">The workforce is the biggest asset of every organization. Our training calendar cuts across sectors, and every programme can be tailored to your team’s specifications.</p>
            </div>
        </div>
    </section>

    <section class="bg-[#f5f5f6] px-5 py-16 sm:px-8 sm:py-20 lg:px-11 lg:py-24">
        <div class="w-full">
            <div class="relative mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-[#536CFE] uppercase">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#536CFE]"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#536CFE]"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#536CFE]"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#536CFE]"></span>
                    OUR COURSES
            </div>
            
            <h2 class="mt-5 max-w-[650px] font-general text-[34px] font-semibold leading-[1.08] text-[#123db3] sm:text-[48px]">A calendar built around real workplace outcomes.</h2>
            <div class="mt-10 grid gap-5 sm:grid-cols-2">
                <?php foreach ($courses as $course): ?>
                    <article class="group overflow-hidden rounded-xl bg-white shadow-[0_10px_30px_rgba(10,22,91,0.06)] transition hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(10,22,91,0.12)]">
                        <div class="h-40 overflow-hidden bg-[#10295d] sm:h-48"><img src="<?php echo htmlspecialchars($course['image']); ?>" alt="" class="h-full w-full object-cover object-center brightness-[.78] transition duration-500 group-hover:scale-105 group-hover:brightness-90"></div>
                        <div class="flex min-h-[220px] flex-col p-5 sm:p-6">
                            <p class="font-general text-[10px] uppercase text-[#c09a3f]"><?php echo htmlspecialchars($course['category']); ?></p>
                            <h3 class="mt-2 font-nib text-[22px] leading-[1.05] text-[#171821] sm:text-[25px]"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="mt-4 text-xs leading-[1.45] text-[#747681]"><?php echo htmlspecialchars($course['description']); ?></p>
                            <div class="mt-auto flex items-center justify-between pt-6 text-[10px] text-[#747681]"><span><?php echo htmlspecialchars($course['duration']); ?> <span class="px-1">&bull;</span> <?php echo htmlspecialchars($course['level']); ?></span><a href="contact.php" class="inline-flex items-center gap-2 text-[#4e4f58] hover:text-[#123db3]">Enroll <span class="text-base leading-none">&#8599;</span></a></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>