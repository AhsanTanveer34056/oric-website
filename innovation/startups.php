<?php
$page_title = 'Startups & Incubation';
include '../includes/header.php';
include '../includes/navbar.php';

$startups = [
    ['name' => 'AgriTech Solutions', 'founder' => 'Dr. Tariq Mehmood', 'focus' => 'Smart irrigation systems',  'status' => 'Incubated', 'funding' => 'Seed',     'description' => null, 'website' => null, 'image' => null],
    ['name' => 'BioCure Pakistan',   'founder' => 'Dr. Sarah Ahmad',   'focus' => 'Biological pest control',   'status' => 'Graduated', 'funding' => 'Series A', 'description' => null, 'website' => null, 'image' => null],
    ['name' => 'CropAI',             'founder' => 'Dr. Nadia Hassan',  'focus' => 'AI-based crop monitoring',  'status' => 'Incubated', 'funding' => 'Pre-seed', 'description' => null, 'website' => null, 'image' => null],
    ['name' => 'DairyTech',          'founder' => 'Dr. Saima Akram',   'focus' => 'Dairy farm management',     'status' => 'Incubated', 'funding' => 'Seed',     'description' => null, 'website' => null, 'image' => null],
];

try {
    $rows = fetchAll(
        "SELECT name, founder, focus, status, funding_stage AS funding,
                description, website, image
         FROM startups WHERE is_active = 1
         ORDER BY sort_order ASC, id DESC"
    );
    if (!empty($rows)) {
        $startups = $rows;
    }
} catch (Exception $e) { /* use fallback */ }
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
                        <li class="breadcrumb-item active" aria-current="page">Startups & Incubation</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Startups & Incubation</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Nurturing entrepreneurial ventures from UAF innovations
                </p>
            </div>
        </div>
    </section>

    <!-- Incubation Support -->
    <section class="content-section bg-white" aria-label="Incubation Support">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Incubation Support</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Comprehensive support for startups at every stage</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-green-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Office Space</h3>
                    <p class="text-gray-600 text-sm">Dedicated workspace with internet, utilities, and meeting rooms</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-tie text-blue-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Mentorship</h3>
                    <p class="text-gray-600 text-sm">Guidance from experienced entrepreneurs and industry experts</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-money-bill-wave text-purple-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Funding Access</h3>
                    <p class="text-gray-600 text-sm">Connect with angel investors, VCs, and grant opportunities</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Startups -->
    <section class="content-section bg-gray-50" aria-label="Our Startups">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Startups</h2>
                <p class="text-gray-600">Companies incubated at UAF Technology Park</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($startups as $index => $startup): ?>
                <?php
                $startupStatusClass = [
                    'Incubated' => 'bg-green-100 text-green-800',
                    'Graduated' => 'bg-blue-100 text-blue-800',
                    'Alumni'    => 'bg-purple-100 text-purple-800',
                ][$startup['status']] ?? 'bg-gray-100 text-gray-700';
                $fundingClass = [
                    'Pre-seed'   => 'bg-gray-50 text-gray-600',
                    'Seed'       => 'bg-amber-50 text-amber-700',
                    'Series A'   => 'bg-blue-50 text-blue-700',
                    'Series B'   => 'bg-indigo-50 text-indigo-700',
                    'Bootstrapped' => 'bg-green-50 text-green-700',
                ][$startup['funding']] ?? 'bg-gray-50 text-gray-600';
                $startupGradient = [
                    'Incubated' => 'from-green-600 to-green-500',
                    'Graduated' => 'from-blue-600 to-blue-500',
                    'Alumni'    => 'from-purple-600 to-purple-500',
                ][$startup['status']] ?? 'from-gray-500 to-gray-400';
                $startupIcon = [
                    'Incubated' => 'fa-rocket',
                    'Graduated' => 'fa-graduation-cap',
                    'Alumni'    => 'fa-star',
                ][$startup['status']] ?? 'fa-lightbulb';
                ?>
                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all flex flex-col overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <?php if (!empty($startup['image'])): ?>
                    <img src="../admin/public/storage/<?php echo htmlspecialchars($startup['image']); ?>"
                         alt="<?php echo htmlspecialchars($startup['name']); ?>"
                         class="w-full h-40 object-cover">
                    <?php else: ?>
                    <div class="h-28 bg-gradient-to-r <?php echo $startupGradient; ?> flex flex-col items-center justify-center">
                        <i class="fas <?php echo $startupIcon; ?> text-white/70 text-3xl mb-2"></i>
                        <p class="text-white/90 text-xs font-semibold tracking-wide uppercase"><?php echo htmlspecialchars($startup['funding']); ?> Stage</p>
                    </div>
                    <?php endif; ?>
                    <div class="p-6 flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <span class="<?php echo $startupStatusClass; ?> px-3 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($startup['status']); ?></span>
                            <span class="<?php echo $fundingClass; ?> px-2.5 py-1 rounded-full text-xs font-medium border"><?php echo htmlspecialchars($startup['funding']); ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1 font-poppins"><?php echo htmlspecialchars($startup['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-2"><?php echo htmlspecialchars($startup['focus']); ?></p>
                        <?php if (!empty($startup['description'])): ?>
                        <p class="text-gray-500 text-sm mb-3 leading-relaxed"><?php echo htmlspecialchars(substr($startup['description'], 0, 100)); ?><?php echo strlen($startup['description']) > 100 ? '...' : ''; ?></p>
                        <?php endif; ?>
                        <p class="text-sm text-gray-500"><i class="fas fa-user mr-1.5 text-gray-400"></i><?php echo htmlspecialchars($startup['founder']); ?></p>
                    </div>
                    <div class="px-6 pb-5 flex gap-2">
                        <?php if (!empty($startup['website'])): ?>
                        <a href="<?php echo htmlspecialchars($startup['website']); ?>" target="_blank" rel="noopener"
                           class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg text-center hover:bg-gray-50 transition text-sm font-medium">
                            <i class="fas fa-globe mr-1.5"></i>Website
                        </a>
                        <?php endif; ?>
                        <a href="../contact.php?subject=<?php echo urlencode('Startup Inquiry: ' . $startup['name']); ?>"
                           class="flex-1 border border-green-700 text-green-700 py-2 rounded-lg text-center hover:bg-green-700 hover:text-white transition text-sm font-medium">
                            <i class="fas fa-envelope mr-1.5"></i>Get in Touch
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="content-section bg-green-700 text-white" aria-label="Call to Action">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4 font-poppins" data-aos="fade-up">Have a Startup Idea?</h2>
            <p class="text-green-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Apply to our incubation program and turn your innovative idea into a successful business.
            </p>
            <a href="../contact.php" class="inline-flex items-center bg-white text-green-700 px-8 py-3 rounded-lg font-bold hover:bg-green-100 transition btn-hover" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-rocket mr-2"></i>Apply for Incubation
            </a>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
