<?php
    $programs = [
        [
            'badge'       => 'Since 2019',
            'image'       => '/assets/images/learnmoreimg1.jpg',
            'title'       => 'Game of Business',
            'category'    => 'Entrepreneurship & Business Development',
            'description' => 'Empowering entrepreneurs with knowledge, mentorship, exposure, and opportunities needed to build sustainable businesses.',
            'link'        => '/gameofbuisness.php',
        ],
        [
            'badge'       => 'Workforce',
            'image'       => '/assets/images/get-employed 1.jpg',
            'title'       => 'Get Employed',
            'category'    => 'Employability & Workforce Development',
            'description' => 'Helping job seekers improve their skills, prepare for employment opportunities, and connect with organizations seeking qualified talent.',
            'link'        => '/getemployed.php',
        ],
    ];
?>

<section class="px-11 py-16 bg-[#F4F4F4]">
    <div class="grid w-full grid-cols-1 justify-between gap-10 md:grid-cols-2 ">
 
        <?php foreach ($programs as $program): ?>
        <article class="group overflow-hidden rounded-2xl bg-white bg-[#FFFFFF]">
 
            <!-- Image -->
            <div class="relative h-44 overflow-hidden">
                <img
                    src="<?= htmlspecialchars($program['image']) ?>"
                    alt="<?= htmlspecialchars($program['title']) ?>"
                    class="w-full h-full rounded-t-3xl object-cover"
                >
                <span class="absolute top-4 left-4 bg-white/95 text-neutral-800 text-xs font-semibold tracking-wide uppercase px-3 py-1.5 rounded-full">
                    <?= htmlspecialchars($program['badge']) ?>
                </span>
            </div>
 
            <!-- Content -->
            <div class="px-4 pb-4 pt-5">
                <h3 class="font-nib font-serif-heading text-2xl text-neutral-900 mb-1">
                    <?= htmlspecialchars($program['title']) ?>
                </h3>
 
                <p class="text-[#D4A72C] text-xs font-semibold tracking-wider uppercase mb-3">
                    <?= htmlspecialchars($program['category']) ?>
                </p>
 
                <p class="text-neutral-500 pt-2 text-sm leading-relaxed mb-5">
                    <?= htmlspecialchars($program['description']) ?>
                </p>
 
                <a href="<?= htmlspecialchars($program['link']) ?>"
                   class="text-[#6B7280] pt-4 inline-flex items-center gap-1.5 text-sm font-medium hover:text-amber-600 ">
                    Learn More
                    <img src="/assets/icons/ArrowLineUpRight.svg" class="h-5 w-5" alt="">
                </a>
            </div>
        </article>
        <?php endforeach; ?>
 
    </div>
</section>