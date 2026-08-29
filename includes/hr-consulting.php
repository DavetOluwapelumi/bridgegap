<?php
require_once __DIR__ . '/../data/hr-consulting.php';
?>

<section class="bg-[#0A165B] py-16 text-[#F3F3F7] sm:py-20 lg:py-24">
    <div class="flex flex-col gap-10 px-5 sm:px-8 lg:flex-row lg:items-start lg:justify-between lg:px-11">
        <div class="lg:w-[40%]">
            <h2 class="mb-6 leading-15 font-general text-5xl font-medium sm:text-5xl">
                Human Resource<br>Consulting
            </h2>
            <p class="mb-5 max-w-[450px] text-[#A4A4A4] font-light">
                Effective people management requires clear strategies,
                structured systems, and practical solutions that align
                people with business objectives.
            </p>
            <p class="max-w-[420px] text-[#A4A4A4] font-light">
                Whether establishing an HR framework, reviewing existing
                processes, improving performance, or strengthening
                compliance, we provide practical solutions that improve
                organizational effectiveness.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:w-[60%]">
            <?php foreach ($hrConsultingServices as $service): ?>
                <div class="rounded-[16px] bg-white px-6 py-8">
                    <span class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-[#0120D2]">
                        <img src="<?php echo htmlspecialchars($service['icon']); ?>" alt="" class="h-5 w-5 brightness-0 invert">
                    </span>
                    <p class="font-nib max-w-[230px] font-semibold text-[#0120D2]">
                        <?php echo htmlspecialchars($service['title']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>