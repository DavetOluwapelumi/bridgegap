<?php
require_once __DIR__ . '/../data/outsourcing.php';
?>

<section class="bg-[#F4F4F4] py-16 sm:py-20 lg:py-24">
    <div class="grid gap-10 px-5 sm:px-8 lg:grid-cols-[1.47fr_0.93fr] lg:items-center lg:gap-7  lg:px-11">
        <div>
            <h2 class="mb-5 font-general text-3xl font-medium text-[#0120D2] sm:text-4xl">
                Outsourcing Services
            </h2>
            <p class="mb-5 max-w-[660px] font-general text-sm leading-[1.35] text-gray-500 sm:text-base lg:text-lg ">
                Focus on your core business. We handle the day-to-day responsibilities
                of workforce management. End-to-end outsourcing solutions covering
                recruitment, deployment, payroll, compliance, employee management,
                and exit. We combine experienced HR professionals, structured processes,
                and technology-driven systems to keep outsourced employees productive,
                engaged, and properly managed.
            </p>
            <p class="max-w-[660px] font-general text-sm leading-[1.35] text-gray-500 lg:text-lg sm:text-base">
                We combine experienced HR professionals, structured processes, and
                technology-driven systems to keep outsourced employees productive,
                engaged, and properly managed.
            </p>
        </div>

        <div class="rounded-[16px] bg-white p-8 shadow-sm ">
            <p class="mb-6 font-general text-xl font-semibold text-[#0A165B]">
                Why Organizations Outsource<br>Through BridgeGap
            </p>
            <ul class="space-y-4">
                <?php foreach ($outsourcingReasons as $reason): ?>
                    <li class="flex items-start gap-3 text-sm max-w-[400px] text-gray-600">
                        <img src="/assets/icons/bridge icon.svg" alt="" class="mt-0.5 h-4 w-4 shrink-0">
                        <span><?php echo htmlspecialchars($reason); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>