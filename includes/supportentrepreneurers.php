    <?php
    require_once __DIR__ . '/../data/pratices.php';
    ?>
    
    <?php $services = [
        ['title' => 'Entrepreneurship Development',          
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/entrepreneurship.svg'],
        ['title' => 'Business Education & Capacity Building', 
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/buisness educaton.svg'],
        ['title' => 'Mentorship & Coaching',                  
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/mentorship.svg'],
        ['title' => 'Business Pitch Competitions',           
         'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
         'icon' => '/assets/icons/buisnesspitch.svg'],
        ['title' => 'SME Funding & Grants',                   
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/SME.svg'],
        ['title' => 'Networking Opportunities',               
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/Networking.svg'],
        ['title' => 'Leadership & Innovation Sessions',       
        'subtitle' => 'Growth Roadmaps & Competitive Positioning', 
        'icon' => '/assets/icons/leadership.svg'],
        ['title' => 'Business Growth Support',                
        'subtitle' => 'Growth Roadmaps & Competitive Positioning',
         'icon' => '/assets/icons/buisness growth.svg'],]; 
    ?>
    <section class="bg-[#0A165B] py-16 px-11 text-[#F3F3F7] sm:py-20 lg:py-24">
        <div>
                <div class="relative bg-[#525E82]/[18%] mb-6 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[11px] text-[#F3F3F7] uppercase">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#F3F3F7]"></span>
                    what we do
                </div>

            <h2 class="max-w-2xl font-general text-3xl leading-tight text-white md:text-5xl">Eight Ways We Support Entrepreneurs.</h2>

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($services as $service): ?>
                    <div class="group flex min-h-40 flex-col rounded-md bg-white p-6 transition-transform duration-300 hover:-translate-y-1">
                        <img src="<?= htmlspecialchars($service['icon']) ?>" alt="" class="mb-6 h-10 w-10 object-contain">
                        <h3 class="mb-1.5 text-[17px] font-semibold leading-snug text-[#0A165B]"><?= htmlspecialchars($service['title']) ?></h3>
                        <p class="text-[13px] text-slate-400"><?= htmlspecialchars($service['subtitle']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>