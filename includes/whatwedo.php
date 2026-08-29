    <?php
    require_once __DIR__ . '/../data/pratices.php';
    ?>

    <section class="bg-[#0A165B] py-16 text-[#F3F3F7] sm:py-20 lg:py-24">
        <div class="flex flex-col gap-8 px-5 sm:px-8 lg:flex-row lg:items-center lg:justify-between lg:px-11">
            <div>
                <div class="relative bg-[#525E82]/[18%] mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-[#F3F3F7] uppercase">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#F3F3F7]"></span>
                    what we do
                </div>

                <p class="max-w-[471px] font-general text-4xl font-medium leading-[1.2] text-[#F3F3F7] sm:text-5xl">
                    Five practices, one partnership.
                </p>
            </div>

            <a href="#OurServices" class="inline-flex items-center gap-3 rounded-full border border-[#F3F3F7] px-6 py-3 text-[11px] font-medium uppercase tracking-[0.12em] text-[#F3F3F7]">
                <span>all services</span>
                <img src="/assets/icons/ArrowLineUpRight light.svg" alt="" class="h-4 w-4 brightness-0 invert">
            </a>
        </div>

        <div class="mt-10 divide-y divide-white/20 px-5 sm:px-8 lg:px-11">
            <?php foreach ($practices as $practice): ?>
                <?php $isRecruitment = $practice['title'] === 'Recruitment'; ?>
                <?php $isFirstNum = $practice['num'] === '01'; ?>

                <div class="px-0 py-6 sm:px-4 lg:px-11 <?php echo $isFirstNum ? 'border-t border-[#F3F3F7]/20' : ''; ?>">
                    <div class="grid grid-cols-[44px_minmax(0,1fr)_28px] items-start gap-3 sm:grid-cols-[60px_minmax(0,1.2fr)_minmax(0,1.5fr)_40px] sm:items-center sm:gap-6">
                        <div class="font-general text-2xl leading-none text-[#D4A72C] sm:text-[36px]">
                            <?php echo htmlspecialchars($practice['num']); ?>
                        </div>

                        <div class="font-general text-2xl leading-[1.1] text-[#F3F3F7] sm:text-[32px]">
                            <?php echo htmlspecialchars($practice['title']); ?>
                        </div>

                        <div class="col-span-2 text-base font-thin leading-[1.6] text-[#F3F3F7]/80 sm:col-span-1 sm:text-[18px]">
                                <?php echo htmlspecialchars($practice['description']); ?>
                                <?php if ($isRecruitment): ?>
                                    <div class=" mt-4 font-normal">
                                        <button class="inline-flex items-center gap-2 rounded-full border border-[#F3F3F7]/60 px-4 py-2 text-[12px] uppercase tracking-[0.12em] text-[#F3F3F7]">
                                            <span>See more</span>
                                            <img src="/assets/icons/ArrowLineUpRight light.svg" alt="" class="h-4 w-4 brightness-0 invert">
                                        </button>
                                     </div>  
                                <?php endif; ?>
                        </div>
                        

                        <div class="col-start-3 row-start-1 justify-self-end sm:col-start-auto sm:row-start-auto">
                            <img src="/assets/icons/ArrowLineUpRight light.svg" alt="" class="h-5 w-5 brightness-0 invert sm:h-6 sm:w-6">
                        </div>
                    </div>

                    

                    <?php if ($isRecruitment && !empty($practice['image'])): ?>
                        
                        
                        <div class="mt-6 max-w-[1224px] overflow-hidden rounded-xs p-0 sm:ml-11 sm:mt-8 sm:p-4">
                            <img src="<?php echo htmlspecialchars($practice['image']); ?>" alt="<?php echo htmlspecialchars($practice['title']); ?>" class="h-56 w-full rounded-[18px] object-cover object-center sm:h-[350px]">
                        </div>

                        
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>