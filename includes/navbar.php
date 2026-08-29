<?php $currentPage= basename($_SERVER['PHP_SELF']);?>

<nav class="absolute inset-x-0 top-0 z-20 bg-[#081126]/10 font-general">
    <div class="flex items-center justify-between gap-4 px-5 py-3 sm:px-8 lg:px-11 lg:py-[14px]">
    <div class="shrink-0">
        <img class="h-10 w-auto sm:h-[50px]" src="assets/icons/Bridgegap consult logo 1 [Vectorized].svg" alt="BridgeGap Logo">
    </div>

    <div class="flex items-center gap-3">
        <ul class="hidden items-center gap-2 text-[11px] uppercase text-gray-200 lg:flex">
            <li class="<?php echo $currentPage === "index.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 "><a href="/index.php">Home</a></li>
            <li class="<?php echo $currentPage === "careers.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="https://56bridge.com">Careers</a></li>
            <li class="<?php echo $currentPage === "training.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="training.php">Training</a></li>
            <li class="<?php echo $currentPage === "about-us.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="/about-us.php">About Us</a></li>
            <li class="<?php echo $currentPage === "services.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="services.php">Services</a></li>
            <li class="<?php echo $currentPage === "csr.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="/csr.php">CSR</a></li>
            <li class="<?php echo $currentPage === "contact.php" ?'text-[#D4A72C]' : '' ; ?> bg-[#1d1f2f] px-4 py-3 hover:text-[#d4a72c]"><a href="contact.php">Contact Us</a></li>
        </ul>

        <a href="contact.php" class="hidden items-center gap-2 bg-[#d4a72c] px-3 py-2.5 text-[10px] uppercase text-[#1d1f2f] sm:gap-3 sm:px-4 sm:py-3 sm:text-[11px] lg:flex">Lets Talk <img class="h-3.5 w-3.5 sm:h-4 sm:w-4" src="assets/icons/north-east arrow.svg" alt=""></a>

        <button id="menu-toggle" type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-[#1d1f2f]/80 text-white transition hover:border-[#d4a72c] lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open navigation menu">
            <span class="sr-only">Menu</span>
            <span class="relative block h-4 w-5">
                <span class="menu-line absolute left-0 top-0 h-px w-5 bg-white transition"></span>
                <span class="menu-line absolute left-0 top-2 h-px w-5 bg-white transition"></span>
                <span class="menu-line absolute left-0 top-4 h-px w-5 bg-white transition"></span>
            </span>
        </button>
    </div>
    </div>

    <div id="mobile-menu" class="mobile-menu border-t border-white/10 bg-[#081126]/95 px-5 pb-6 pt-4 shadow-2xl backdrop-blur-xl sm:px-8 lg:hidden">
        <ul class="grid gap-1 text-sm uppercase tracking-[0.12em] text-gray-200">
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "index.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="index.php">Home</a></li>
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "careers.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="careers.php">Careers</a></li>
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "training.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="training.php">Training</a></li>
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "about-us.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="about-us.php">About Us</a></li>
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "services.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="services.php">Services</a></li>
            <li><a class="block border-b border-white/10 px-2 py-3 <?php echo $currentPage === "csr.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="csr.php">CSR</a></li>
            <li><a class="block px-2 py-3 <?php echo $currentPage === "contact.php" ? 'text-[#D4A72C]' : 'hover:text-[#d4a72c]'; ?>" href="contact.php">Contact Us</a></li>
        </ul>
        <a href="contact.php" class="mt-4 flex items-center justify-between bg-[#d4a72c] px-4 py-3 text-xs uppercase tracking-[0.12em] text-[#1d1f2f]">Lets Talk <img class="h-4 w-4" src="assets/icons/north-east arrow.svg" alt=""></a>
    </div>
</nav>