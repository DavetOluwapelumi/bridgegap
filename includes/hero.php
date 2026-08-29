<section class="relative flex min-h-screen flex-col justify-center overflow-hidden bg-[#081126]">
    <!-- Background image = color overlay -->
    <div class="absolute inset-0 z-0">
        <img src="/assets/images/homepage hero.png" class="h-full w-full object-cover object-center" alt="BridgeGap consultants">
        <div class="absolute inset-0 bg-[#050b1b]/45"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 mx-auto w-full max-w-full px-5 pt-24 font-general sm:px-8 lg:px-11 lg:pt-16">
        

        <div class="mt-10 max-w-[600px] sm:mt-16 lg:mt-24">
            <div class="relative mb-6 inline-flex items-center gap-2 bg-[#525E82]/[18%] border-y border-gray-400/50 px-3 py-2 text-[11px] text-gray-200">
                <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-gray-400/50"></span>
                <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-gray-400/50"></span>
                <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-gray-400/50"></span>
                <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-gray-400/50"></span>
                <span class="h-2 w-2 rounded-full bg-[#f5ed42]"></span>
                17+ Years Partnering With Organisations
            </div>

            <h1 class="mb-4  font-nib text-[36px] leading-[1.15] text-white sm:text-[42px] md:text-[52px]">
                Helping organisations 
                build <span class="text-[#f5ed42]"> stronger teams,</span> 
                better processes, and 
                sustainable growth.
                
            </h1>

            <div class="absolute max-w-[510px] text-xs leading-[1.45] tracking-[0.01em] text-gray-200 sm:text-[13px] lg:top-5 lg:right-10 lg:text-right">
                    BridgeGap Consults Limited is a leading Human Resource Consulting, <br>
                    Outsourcing, Recruitment, Payroll Management, and Learning <br>
                    & Development firm helping organizations strengthen <br>
                    their workforce, improve operational efficiency,  <br>
                    and achieve sustainable growth.
            </div>
        </div> 
    </div>
    <!-- Marquee -->
        <div class="absolute inset-x-0 bottom-0 z-10 flex overflow-hidden border-t border-[#d4a72c]/30 bg-black/25 py-3">
            <div class="animate-marquee flex w-max shrink-0 gap-4 whitespace-nowrap font-nib text-base text-[#d4a72c] sm:gap-6 sm:text-[20px]">
            <?php
                $items = ['OUTSOURCING','RECRUITMENT','LEARNING & DEVELOPMENT', 'PAYROLL MANAGEMENT'];

                foreach(array_merge($items, $items) as $item){
                        echo "<span class='flex items-center gap-6'>$item <img src= '/assets/icons/asterik.svg' class='text-[#D4A72C]'></span>";
                }
            ?>
            </div>
        </div>


    
</section>
