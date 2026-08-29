<?php
require_once __DIR__ . '/../data/footer.php';
$year = date('2026');
?>

<footer class="bg-[#0A165B] pt-12 text-[#F3F3F7] sm:pt-16">
    <div class="grid gap-10 px-5 sm:grid-cols-2 sm:px-8 lg:grid-cols-[2fr_1fr_1fr] lg:px-11">

        <!-- Brand + tagline -->
        <div>
            <p class="font-general text-2xl text-white">BridgeGap.</p>
            <p class="mt-4 max-w-[312px] text-sm leading-relaxed text-[#F3F3F7]/60">
                Helping organizations build stronger teams, better processes, and sustainable growth since 2008.
            </p>
        </div>

        <!-- Explore links -->
        <div>
            <p class="font-semibold text-white">Explore</p>
            <ul class="mt-4 space-y-3">
                <?php foreach ($exploreLinks as $link): ?>
                    <li>
                        <a href="<?php echo htmlspecialchars($link['url']); ?>" class="text-sm text-[#F3F3F7]/70">
                            <?php echo htmlspecialchars($link['label']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Contact info -->
        <div>
            <p class="font-semibold text-white">Contact</p>
            <ul class="mt-4 space-y-3 text-sm text-[#F3F3F7]/70">
                <li><a href="mailto:hello@bridgegapconsults.com">hello@bridgegapconsults.com</a></li>
                <li><a href="tel:+2348000000000">+234 (0) 800 000 0000</a></li>
                <li>Lagos, Nigeria</li>
            </ul>
        </div>

    </div>

    
    <div class="mt-12 border-t border-white/15 px-5 py-6 sm:mt-14 sm:px-8 lg:px-11">
        <div class="flex flex-col gap-6 text-center sm:items-center lg:flex-row lg:justify-between lg:text-left">
            <p class="text-sm text-[#F3F3F7]/50">Powered by 56Bridge Limited</p>

            <p class="flex items-center justify-center gap-1 text-sm text-[#F3F3F7]/70">
                <span class="flex h-10 w-10 items-center justify-center rounded-full text-2xl text-[#F3F3F7]">
                    &copy;
                </span>
                <?php echo $year; ?> BridgeGap Consults Limited. All rights reserved.
            </p>

            <div class="flex items-center justify-center gap-3 self-center lg:self-auto">
                <?php foreach ($socialLinks as $social): ?>
                    <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank" rel="noopener noreferrer" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/30">
                        <img src="<?php echo htmlspecialchars($social['icon']); ?>" alt="" class="h-4 w-4 brightness-0 invert">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>