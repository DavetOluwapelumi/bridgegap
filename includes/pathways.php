    <?php
    require_once __DIR__ . '/../data/pratices.php';
    ?>
    
    <?php $services = [
        ['title' => 'Career Development Support', 
        'icon' => '/assets/icons/strategy.svg'],
        ['title' => 'CV And Resume Development', 
        'icon' => '/assets/icons/learning.svg'],
        ['title' => 'Interview Preparation',
         'icon' => '/assets/icons/workforce.svg'],
        ['title' => 'Employability Skills Training',
         'icon' => '/assets/icons/accounting.svg'],
        ['title' => 'Job Readiness Programmes', 
        'icon' => '/assets/icons/mentorship.svg'],
        ['title' => 'Career Coaching And Guidance', 
        'icon' => '/assets/icons/leadership.svg'],
        ['title' => 'Job Fairs And Community Outreach',
         'icon' => '/assets/icons/customer focus.svg'],
        ['title' => 'Employer And Candidate Connections', 
        'icon' => '/assets/icons/networking.svg'],
        ['title' => 'Workforce Development Initiatives', 
        'icon' => '/assets/icons/performance.svg'],
    ];
    ?>
    <section class="bg-[#0A165B] px-5 py-12 text-[#F3F3F7] sm:px-10 sm:py-16 lg:px-10 lg:py-12">
        <div>
                <div class="relative bg-[#525E82]/[18%] mb-5 inline-flex items-center gap-2 border-y border-gray-400/50 px-3 py-2 text-[10px] uppercase tracking-wide text-[#F3F3F7]">
                    <span class="absolute -top-1.5 -bottom-1.5 left-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -top-1.5 -bottom-1.5 right-0 w-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 top-0 h-px bg-[#F3F3F7]"></span>
                    <span class="absolute -left-1.5 -right-1.5 bottom-0 h-[0.5px] bg-[#F3F3F7]"></span>
                    what we do
                </div>

            <h2 class="max-w-2xl font-general text-4xl leading-[1.15] text-white sm:text-5xl">Nine Pathways To<br>Meaningful Employment.</h2>

            <div class="mt-10 grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($services as $service): ?>
                    <div class="group flex min-h-32 flex-col justify-between rounded-lg bg-white p-4 transition-transform duration-300 hover:-translate-y-1 sm:p-5">
                        <img src="<?= htmlspecialchars($service['icon']) ?>" alt="" class="mb-7 h-7 w-7 object-contain">
                        <div>
                            <h3 class="mb-1 text-sm font-semibold leading-snug text-[#0A165B] sm:text-[15px]"><?= htmlspecialchars($service['title']) ?></h3>
                            <p class="text-[10px] leading-tight text-slate-400 sm:text-[11px]">Growth Roadmaps &amp; Competitive Positioning</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>