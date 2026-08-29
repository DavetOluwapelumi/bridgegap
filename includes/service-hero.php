<?php
    require_once __DIR__ . '/../data/services-hero.php';
?>

<section class="relative flex min-h-[90vh] flex-col justify-center overflow-hidden bg-[#081126]">
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/service-hero.jpg" class="h-full w-full object-cover object-center" alt="BridgeGap support consultant">
        <div class="absolute inset-0 bg-[#050b1b]/55"></div>
    </div>

    <div class="relative z-10 mx-auto w-full max-w-full px-5 pt-24 font-general sm:px-8 lg:px-11 lg:pt-16">
        <div class="mb-8 flex flex-wrap gap-3">
            <?php foreach ($servicePractices as $practice): ?>
                <span class="rounded-full border border-white/30 bg-black/30 px-4 py-2 text-[11px] uppercase tracking-wide text-gray-200">
                    <?php echo htmlspecialchars($practice); ?>
                </span>
            <?php endforeach; ?>
        </div>

        <h1 class="max-w-[600px] font-nib text-[36px] leading-[1.15] text-white sm:text-[42px] md:text-[52px]">
            <span class="text-[#f5ed42]">Three Practices.</span><br>
            One Partnership Dedicated<br>
            To Your Workforce.
        </h1>

        <p class="mt-6 max-w-[410px] text-xs leading-[1.45] tracking-[0.01em] text-gray-200 sm:text-[13px]">
            A leading Human Resource Consulting, Outsourcing,
            Recruitment, Payroll Management, and Business Advisory
            firm serving local and international clients across industries.
        </p>
    </div>
</section>