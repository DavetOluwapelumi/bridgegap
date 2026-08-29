<?php
require_once __DIR__ . '/../data/core-values.php';
?>

<section class="bg-[#F4F4F4] px-5 py-16 sm:px-8 sm:py-20 lg:px-11 lg:py-24">

    <div>
       <div class="relative mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 bg-[#525E82]/[10%] px-3 py-2 text-[11px] text-[#536CFE] uppercase">
                <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#0120D2]"></span>
                <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#0120D2]"></span>
                <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#0120D2]"></span>
                <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#0120D2]"></span>
                our core values
            </div>

        <p class="max-w-[521px] font-general text-3xl font-medium leading-[1.12] text-[#0120D2] sm:text-4xl">
            Six commitments that shape
            every engagement.
        </p>
    </div>

    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-10 sm:mt-12 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
        <?php foreach ($coreValues as $value): ?>
            <div>
                <img
                    src="<?php echo htmlspecialchars($value['image']); ?>"
                    alt="<?php echo htmlspecialchars($value['title']); ?>"
                    class="mb-3 w-full <?php echo htmlspecialchars($value['aspect']); ?> rounded-[8px] object-cover sm:mb-4"
                >
                <p class="mb-1 font-general text-sm font-semibold uppercase text-[#0A165B] sm:text-base"><?php echo htmlspecialchars($value['title']); ?></p>
                <p class="max-w-[90%] font-general text-lg leading-[1.45] text-gray-500 sm:text-sm"><?php echo htmlspecialchars($value['description']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>