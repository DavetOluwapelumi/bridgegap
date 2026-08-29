<?php require_once __DIR__ . '/../data/values.php'?>

<section class="bg-[#F4F4F4] py-16 sm:py-20 lg:py-24">
    <div class="grid items-center gap-10 px-5 sm:px-8 lg:grid-cols-2 lg:gap-20 lg:px-11">
        <!-- Left: image -->
        <div class="overflow-hidden rounded-[28px]">
            <img src="/assets/images/5d0124f9c93011ee351ef1b31f5c4904d49ca6f2.jpg" alt="Person standing on a mountain peak" class="h-96 w-full object-cover object-center sm:h-[520px] lg:h-[657px]">
        </div>
        
        <div class="text-[#626262] max-w-[660px]">
            <div class="relative bg-[#525E82]/[10%] mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-[#536CFE] uppercase">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#536CFE]"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#536CFE]"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#536CFE]"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#536CFE]"></span>
                    why BridgeGap
            </div>
            <h2 class="font-general text-4xl font-bold leading-[1.2] text-[#1E3AF1] sm:text-5xl">
                Chosen For Expertise.<br>
                Kept For Results.
            </h2>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-500">
                Since 2008, BridgeGap has helped organisations solve workforce and business challenges combining practical experience, industry expertise, technology-driven solutions, and a deep understanding of business realities.
            </p>
            <div class="mt-8 grid max-w-[620px] grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($values as $value): ?>
                    <div class="inline-flex items-center justify-center gap-2 rounded-full border border-[#3251FF] bg-[linear-gradient(180deg,_#1739FF_0%,_#0D25C5_48%,_#06146F_100%)] py-2.5 pl-2 pr-4 shadow-[0_6px_18px_rgba(1,32,210,0.2)]">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/15">
                            <img src="<?php echo htmlspecialchars($value['icon']); ?>" alt="" class="h-4 w-4 brightness-0 invert">
                        </span>
                        <span class="font-serif italic text-white">
                            <?php echo htmlspecialchars($value['label']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

</section>