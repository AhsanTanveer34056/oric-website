<?php
$page_title = 'Technology Transfer';
include '../includes/header.php';
include '../includes/navbar.php';

$ttStories = [
    ['title' => 'Drought-Resistant Wheat Variety', 'description' => 'Licensed to leading seed companies in Pakistan, benefiting thousands of farmers.', 'partner' => 'Engro Seeds', 'year' => '2023', 'icon' => 'fa-seedling', 'color' => 'from-green-600 to-green-500', 'link_color' => 'text-green-700 hover:text-green-800'],
    ['title' => 'Smart Irrigation Controller', 'description' => 'IoT-based system for automated irrigation, reducing water usage by 40%.', 'partner' => 'AgriTech Solutions', 'year' => '2024', 'icon' => 'fa-tint', 'color' => 'from-blue-600 to-blue-500', 'link_color' => 'text-blue-700 hover:text-blue-800'],
];

try {
    $rows = fetchAll(
        "SELECT title, description, researcher_name AS partner, YEAR(created_at) AS year
         FROM success_stories
         WHERE status = 'published' AND patent_status IN ('Commercialized','Filed','Granted')
         ORDER BY id DESC LIMIT 4"
    );
    if (!empty($rows)) {
        $colors = ['from-green-600 to-green-500','from-blue-600 to-blue-500','from-purple-600 to-purple-500','from-amber-500 to-amber-400'];
        $icons  = ['fa-seedling','fa-tint','fa-microscope','fa-robot'];
        $linkColors = ['text-green-700 hover:text-green-800','text-blue-700 hover:text-blue-800','text-purple-700 hover:text-purple-800','text-amber-700 hover:text-amber-800'];
        $ttStories = array_map(function ($r, $i) use ($colors, $icons, $linkColors) {
            return array_merge($r, [
                'color'      => $colors[$i % 4],
                'icon'       => $icons[$i % 4],
                'link_color' => $linkColors[$i % 4],
            ]);
        }, $rows, array_keys($rows));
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
                        <li class="breadcrumb-item active" aria-current="page">Technology Transfer</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Technology Transfer</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Bridging the gap between research and commercial application
                </p>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="content-section bg-white" aria-label="Technology Transfer Process">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Technology Transfer Process</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">From invention disclosure to commercialization</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl font-bold text-green-700">1</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Invention Disclosure</h3>
                    <p class="text-gray-600 text-sm">Researchers submit invention disclosure form to ORIC</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl font-bold text-blue-700">2</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Evaluation</h3>
                    <p class="text-gray-600 text-sm">Assessment of commercial potential and patentability</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl font-bold text-purple-700">3</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Protection</h3>
                    <p class="text-gray-600 text-sm">File patents and protect intellectual property</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl font-bold text-amber-700">4</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Commercialization</h3>
                    <p class="text-gray-600 text-sm">License to industry or create spin-off company</p>
                </div>
            </div>

            <!-- Start process CTA -->
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center max-w-xl mx-auto" data-aos="fade-up">
                <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Ready to Start?</h3>
                <p class="text-gray-600 text-sm mb-4">Submit your invention disclosure form to begin the technology transfer process.</p>
                <a href="../contact.php?subject=Invention+Disclosure+%E2%80%93+Technology+Transfer"
                   class="inline-flex items-center bg-green-700 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-green-600 transition btn-hover">
                    <i class="fas fa-file-upload mr-2"></i>Submit Invention Disclosure
                </a>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="content-section bg-gray-50" aria-label="Success Stories">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Technology Transfer Success Stories</h2>
                <p class="text-gray-600">Technologies successfully transferred to industry</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($ttStories as $i => $story): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($i + 1) * 100; ?>">
                    <div class="h-48 bg-gradient-to-r <?php echo $story['color']; ?> flex items-center justify-center">
                        <i class="fas <?php echo $story['icon']; ?> text-white text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($story['title']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($story['description'] ?? '', 0, 120)); ?><?php echo strlen($story['description'] ?? '') > 120 ? '...' : ''; ?></p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-500 gap-3">
                                <?php if (!empty($story['partner'])): ?>
                                <span><i class="fas fa-building mr-1"></i><?php echo htmlspecialchars($story['partner']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($story['year'])): ?>
                                <span><i class="fas fa-calendar mr-1"></i><?php echo htmlspecialchars($story['year']); ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="../contact.php?subject=<?php echo urlencode('Licensing Inquiry: ' . $story['title']); ?>"
                               class="<?php echo $story['link_color']; ?> text-sm font-medium whitespace-nowrap">
                                Licensing Info <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
