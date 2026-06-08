<?php
$page_title = 'ORIC Team';
include '../includes/header.php';
include '../includes/navbar.php';

$defaultPhoto = 'https://ui-avatars.com/api/?background=14532d&color=fff&size=200&name=';

$hardcodedLeadership = [
    ['name'=>'Prof. Dr. Muhammad Ali', 'designation'=>'Director ORIC',               'qualification'=>'Ph.D. in Agricultural Sciences',   'experience'=>'20+ years in research management',  'email'=>'director.oric@uaf.edu.pk', 'image'=>'', 'linkedin'=>'', 'twitter'=>''],
    ['name'=>'Dr. Sarah Ahmad',        'designation'=>'Deputy Director (Research)',   'qualification'=>'Ph.D. in Biotechnology',            'experience'=>'15+ years in research coordination','email'=>'dd.research@uaf.edu.pk',   'image'=>'', 'linkedin'=>'', 'twitter'=>''],
];
$hardcodedTeam = [
    ['name'=>'Dr. Kamran Hussain', 'designation'=>'Manager (Innovation & Commercialization)', 'email'=>'manager.ic@uaf.edu.pk', 'image'=>'', 'linkedin'=>'', 'twitter'=>''],
    ['name'=>'Ms. Ayesha Khan',    'designation'=>'Research Coordinator',                      'email'=>'rc@uaf.edu.pk',          'image'=>'', 'linkedin'=>'', 'twitter'=>''],
    ['name'=>'Mr. Usman Farooq',   'designation'=>'IPR Officer',                               'email'=>'ipr@uaf.edu.pk',         'image'=>'', 'linkedin'=>'', 'twitter'=>''],
    ['name'=>'Ms. Fatima Zahra',   'designation'=>'Grants Officer',                            'email'=>'grants@uaf.edu.pk',      'image'=>'', 'linkedin'=>'', 'twitter'=>''],
];

$leaders = $hardcodedLeadership;
$members = $hardcodedTeam;

try {
    $rows = fetchAll(
        "SELECT name, designation, qualification, experience, email, phone,
                linkedin, twitter, image, role
         FROM team_members WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC"
    );
    if (!empty($rows)) {
        $leaders = array_values(array_filter($rows, fn($r) => $r['role'] === 'leadership'));
        $members = array_values(array_filter($rows, fn($r) => $r['role'] === 'team'));
        // coordinators are rendered separately if present
        $coordinators = array_values(array_filter($rows, fn($r) => $r['role'] === 'coordinator'));
    }
} catch (Exception $e) { /* use fallback */ }

function teamPhoto(array $m, string $defaultPhoto): string {
    if (!empty($m['image'])) {
        return strpos($m['image'], 'http') === 0 ? $m['image'] : '../admin/public/storage/' . $m['image'];
    }
    // Check local team assets by slugified name (e.g. "Dr. Ali" → dr-ali.jpg)
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($m['name'])));
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $local = __DIR__ . '/../assets/images/about-oric/team/' . $slug . '.' . $ext;
        if (file_exists($local)) {
            return '../assets/images/about-oric/team/' . $slug . '.' . $ext;
        }
    }
    return $defaultPhoto . urlencode($m['name']);
}
?>

<main id="main-content">
    <!-- Page Header -->
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">About ORIC</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">ORIC Team</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">ORIC Team</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Meet the dedicated professionals driving research excellence at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="content-section bg-white" aria-label="Leadership">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Leadership</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Our leadership team guiding ORIC towards excellence</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <?php foreach ($leaders as $idx => $m): ?>
                <div class="team-card" data-aos="fade-up" data-aos-delay="<?php echo ($idx + 1) * 100; ?>">
                    <img src="<?php echo htmlspecialchars(teamPhoto($m, $defaultPhoto)); ?>" alt="<?php echo htmlspecialchars($m['name']); ?>" class="team-image">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-1 font-poppins"><?php echo htmlspecialchars($m['name']); ?></h3>
                        <p class="text-green-700 font-medium mb-2"><?php echo htmlspecialchars($m['designation']); ?></p>
                        <?php if (!empty($m['qualification'])): ?><p class="text-gray-600 text-sm mb-1"><i class="fas fa-graduation-cap mr-2 text-gray-400"></i><?php echo htmlspecialchars($m['qualification']); ?></p><?php endif; ?>
                        <?php if (!empty($m['experience'])): ?><p class="text-gray-600 text-sm mb-2"><i class="fas fa-briefcase mr-2 text-gray-400"></i><?php echo htmlspecialchars($m['experience']); ?></p><?php endif; ?>
                        <?php if (!empty($m['bio'])): ?><p class="text-gray-500 text-sm mb-3 leading-relaxed"><?php echo htmlspecialchars($m['bio']); ?></p><?php endif; ?>
                        <div class="team-social">
                            <?php if (!empty($m['linkedin'])): ?><a href="<?php echo htmlspecialchars($m['linkedin']); ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                            <?php if (!empty($m['twitter'])): ?><a href="<?php echo htmlspecialchars($m['twitter']); ?>" aria-label="Twitter" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a><?php endif; ?>
                            <?php if (!empty($m['email'])): ?><a href="mailto:<?php echo htmlspecialchars($m['email']); ?>" aria-label="Email"><i class="fas fa-envelope"></i></a><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Team Members Section -->
    <section class="content-section bg-gray-50" aria-label="Team Members">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Team</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Dedicated professionals working to advance research and innovation</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($members as $index => $member): ?>
                <div class="team-card" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <img src="<?php echo htmlspecialchars(teamPhoto($member, $defaultPhoto)); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" class="team-image" style="height: 200px;">
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800 mb-1 font-poppins"><?php echo htmlspecialchars($member['name']); ?></h3>
                        <p class="text-green-700 font-medium text-sm mb-2"><?php echo htmlspecialchars($member['designation']); ?></p>
                        <?php if (!empty($member['email'])): ?><p class="text-gray-500 text-xs mb-3"><i class="fas fa-envelope mr-1"></i><?php echo htmlspecialchars($member['email']); ?></p><?php endif; ?>
                        <div class="team-social">
                            <?php if (!empty($member['linkedin'])): ?><a href="<?php echo htmlspecialchars($member['linkedin']); ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                            <?php if (!empty($member['email'])): ?><a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" aria-label="Email"><i class="fas fa-envelope"></i></a><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Faculty Coordinators -->
    <section class="content-section bg-white" aria-label="Faculty Coordinators">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Faculty Research Coordinators</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Research coordinators from various faculties at UAF</p>
            </div>

            <?php
            $displayCoordinators = !empty($coordinators) ? $coordinators : [
                ['name' => 'Dr. Aslam Khan',   'designation' => 'Faculty of Agriculture',          'email' => 'agriculture.rc@uaf.edu.pk'],
                ['name' => 'Dr. Nadia Hassan', 'designation' => 'Faculty of CS & IT',              'email' => 'cs.rc@uaf.edu.pk'],
                ['name' => 'Dr. Imran Qureshi','designation' => 'Faculty of Sciences',             'email' => 'science.rc@uaf.edu.pk'],
                ['name' => 'Dr. Tariq Mehmood','designation' => 'Faculty of Agri. Engineering',    'email' => 'engg.rc@uaf.edu.pk'],
                ['name' => 'Dr. Saima Akram',  'designation' => 'Faculty of Veterinary Sciences',  'email' => 'vets.rc@uaf.edu.pk'],
                ['name' => 'Dr. Rabia Aslam',  'designation' => 'Faculty of Social Sciences',      'email' => 'social.rc@uaf.edu.pk'],
            ];
            $iconColors = [
                'bg-green-100 text-green-700', 'bg-blue-100 text-blue-700',
                'bg-purple-100 text-purple-700', 'bg-amber-100 text-amber-700',
                'bg-rose-100 text-rose-700', 'bg-teal-100 text-teal-700',
            ];
            $icons = ['fa-seedling','fa-laptop-code','fa-dna','fa-tractor','fa-leaf','fa-chart-bar'];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($displayCoordinators as $i => $coord): ?>
                <?php $ic = $iconColors[$i % count($iconColors)]; $icn = $icons[$i % count($icons)]; ?>
                <div class="bg-gray-50 p-6 rounded-xl" data-aos="fade-up" data-aos-delay="<?php echo ($i + 1) * 100; ?>">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 <?php echo explode(' ', $ic)[0]; ?> rounded-full flex items-center justify-center mr-4">
                            <i class="fas <?php echo $icn; ?> <?php echo explode(' ', $ic)[1]; ?>"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800"><?php echo htmlspecialchars($coord['designation']); ?></h4>
                            <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($coord['name']); ?></p>
                        </div>
                    </div>
                    <?php if (!empty($coord['email'])): ?>
                    <a href="mailto:<?php echo htmlspecialchars($coord['email']); ?>" class="<?php echo explode(' ', $ic)[1]; ?> text-sm hover:underline">
                        <i class="fas fa-envelope mr-1"></i><?php echo htmlspecialchars($coord['email']); ?>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
