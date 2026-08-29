<?php
require_once __DIR__ . '/../data/training.php';
?>

<section class="bg-[#F4F4F4] py-16 sm:py-20 lg:py-24">
    <div class="px-5 sm:px-8 lg:px-11">
        <div class="relative bg-[#525E82]/[10%] mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-[#536CFE] uppercase">
            <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#0120D2]"></span>
            <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#0120D2]"></span>
            <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#0120D2]"></span>
            <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#0120D2]"></span>
            our core values
        </div>

        <h2 class="mb-6 font-general text-4xl font-medium text-[#0120D2] sm:text-5xl">
            Training & Development
        </h2>

        <p class="mb-3 max-w-[600px] text-xl font-normal leading-6  text-[#6B7280]">
            People are among the most valuable assets of any organization. <br>
            We deliver practical, impactful training that enhances capability,
            improves productivity, strengthens leadership, and supports growth.
        </p>
        <p class="mb-10 max-w-[600px]  text-xl font-regular leading-6  text-[#6B7280]">
            Choose from our scheduled programmes, or let us design a
            customized corporate training solution around your unique
            needs, goals, and challenges.
        </p>

        <p class="mb-6 text-xl font-nib italic font-semibold uppercase tracking-wide text-[#d4a72c]">
            Our Training Solutions
        </p>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <?php foreach ($trainingSolutions as $solution): ?>
                <div class="flex  items-center gap-3 rounded-[20px] border-4 border-[#3555FF] bg-[linear-gradient(180deg,_#1739FF_0%,_#0D25C5_48%,_#06146F_100%)] px-8 py-5">
                    <span class="font-general text-xl text-[#d4a72c]"><?php echo htmlspecialchars($solution['num']); ?></span>
                    <span class="font-nib italic text-white"><?php echo htmlspecialchars($solution['title']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>