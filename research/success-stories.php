<?php
$page_title = 'Success Stories';
include '../includes/header.php';
include '../includes/navbar.php';

$stories = [
    [
        'title' => 'Smart Irrigation Controller',
        'description' => 'IoT-based controller reduces water usage by 40% in wheat and sugarcane fields. Successfully licensed to AquaTech Solutions for commercial production across Punjab. Currently deployed on over 2,000 farms.',
        'researcher_name' => 'Dr. Tariq Mehmood',
        'faculty' => 'Faculty of Agri. Engineering',
        'patent_status' => 'Commercialized',
        'image' => '../assets/images/stories/story-irrigation.jpg',
    ],
    [
        'title' => 'BioPesticide Formula BPF-7',
        'description' => 'Natural pest control solution developed from indigenous plant extracts now sold under the brand "CropShield" by BioCure Pakistan. Adopted by 500+ farms across Sindh and Punjab.',
        'researcher_name' => 'Dr. Imran Qureshi',
        'faculty' => 'Faculty of Sciences',
        'patent_status' => 'Filed',
        'image' => '../assets/images/stories/story-biopesticide.jpg',
    ],
    [
        'title' => 'Climate-Resilient Wheat W-2024',
        'description' => 'Disease-resistant high-yield wheat variety increasing crop yield by 25% under water-stress conditions. Adopted by Punjab Seed Corporation for large-scale certified seed production.',
        'researcher_name' => 'Dr. Aslam Khan',
        'faculty' => 'Faculty of Agriculture',
        'patent_status' => 'Published',
        'image' => '../assets/images/stories/story-wheat.jpg',
    ],
    [
        'title' => 'AI Crop Disease Detector App',
        'description' => 'Mobile app using convolutional neural networks to identify 28 crop diseases from smartphone photos with 94% accuracy. Deployed by 10,000+ farmers across Pakistan.',
        'researcher_name' => 'Dr. Nadia Hassan',
        'faculty' => 'Faculty of CS & IT',
        'patent_status' => 'Commercialized',
        'image' => '../assets/images/stories/story-ai-app.jpg',
    ],
];

$counts = ['total' => count($stories), 'commercialized' => 0, 'patent_filed' => 0, 'published' => 0];

try {
    $rows = fetchAll(
        "SELECT title, description, researcher_name, faculty, patent_status, image
         FROM success_stories
         WHERE status = 'published'
         ORDER BY created_at DESC"
    );
    if (!empty($rows)) {
        $stories = $rows;
    }

    $countRow = fetchOne("SELECT
        COUNT(*) AS total,
        SUM(patent_status = 'Commercialized') AS commercialized,
        SUM(patent_status IN ('Patent Filed','Filed')) AS patent_filed,
        SUM(patent_status = 'Published') AS published
        FROM success_stories WHERE status = 'published'");
    if ($countRow) {
        $counts = [
            'total'        => (int)$countRow['total'],
            'commercialized' => (int)$countRow['commercialized'],
            'patent_filed' => (int)$countRow['patent_filed'],
            'published'    => (int)$countRow['published'],
        ];
    }
} catch (Exception $e) { /* use fallback */ }

$badgeClasses = [
    'Commercialized'    => 'bg-blue-100 text-blue-800',
    'Filed'             => 'bg-green-100 text-green-800',
    'Patent Filed'      => 'bg-green-100 text-green-800',
    'Published'         => 'bg-purple-100 text-purple-800',
    'Granted'           => 'bg-teal-100 text-teal-800',
    'Under Examination' => 'bg-amber-100 text-amber-800',
];
$placeholder = '../assets/images/success-placeholder.jpg';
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
                        <li class="breadcrumb-item"><a href="../research/projects.php" class="hover:text-white transition">Research</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Success Stories</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Success Stories</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Celebrating research excellence, innovation, and commercialization at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="py-8 bg-white border-b" aria-label="Statistics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl font-bold text-green-700"><?php echo $counts['total']; ?>+</div>
                    <p class="text-gray-600 text-sm">Total Success Stories</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl font-bold text-blue-700"><?php echo $counts['commercialized']; ?></div>
                    <p class="text-gray-600 text-sm">Commercialized</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl font-bold text-purple-700"><?php echo $counts['patent_filed']; ?></div>
                    <p class="text-gray-600 text-sm">Patents Filed</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl font-bold text-amber-700"><?php echo $counts['published']; ?></div>
                    <p class="text-gray-600 text-sm">Published</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Tabs -->
    <section class="py-6 bg-white border-b sticky top-[72px] z-30">
        <div class="container mx-auto px-4 flex flex-wrap gap-3 justify-center" id="story-filters">
            <button class="story-filter px-5 py-2 bg-green-700 text-white rounded-full text-sm font-medium" data-filter="all">All Stories</button>
            <button class="story-filter px-5 py-2 bg-white border text-gray-700 rounded-full text-sm font-medium hover:bg-green-50 transition" data-filter="Commercialized">Commercialized</button>
            <button class="story-filter px-5 py-2 bg-white border text-gray-700 rounded-full text-sm font-medium hover:bg-green-50 transition" data-filter="Filed">Filed / Patent Filed</button>
            <button class="story-filter px-5 py-2 bg-white border text-gray-700 rounded-full text-sm font-medium hover:bg-green-50 transition" data-filter="Published">Published</button>
        </div>
    </section>

    <!-- Stories Grid -->
    <section class="content-section bg-gray-50" aria-label="Success Stories">
        <div class="container mx-auto px-4">
            <?php
            $storyImgPool = [
                '../assets/images/stories/story-irrigation.jpg',
                '../assets/images/stories/story-biopesticide.jpg',
                '../assets/images/stories/story-wheat.jpg',
                '../assets/images/stories/story-ai-app.jpg',
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="stories-grid">
                <?php foreach ($stories as $i => $story):
                    $badge = $badgeClasses[$story['patent_status'] ?? ''] ?? 'bg-gray-100 text-gray-700';
                    $img   = !empty($story['image'])
                        ? (strpos($story['image'], 'http') === 0 || strpos($story['image'], '../') === 0 ? $story['image'] : '../admin/public/storage/' . $story['image'])
                        : $storyImgPool[$i % count($storyImgPool)];
                ?>
                <div class="story-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300"
                     data-status="<?php echo htmlspecialchars($story['patent_status'] ?? ''); ?>"
                     data-aos="fade-up" data-aos-delay="<?php echo ($i % 4 + 1) * 100; ?>">
                    <div class="md:flex h-full">
                        <div class="md:w-2/5 h-48 md:h-auto overflow-hidden flex-shrink-0">
                            <img src="<?php echo htmlspecialchars($img); ?>"
                                 alt="<?php echo htmlspecialchars($story['title']); ?>"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="md:w-3/5 p-6 flex flex-col justify-between">
                            <div>
                                <?php if (!empty($story['patent_status'])): ?>
                                <span class="<?php echo $badge; ?> px-2.5 py-1 rounded-full text-xs font-semibold">
                                    <?php echo htmlspecialchars($story['patent_status']); ?>
                                </span>
                                <?php endif; ?>
                                <h3 class="text-xl font-bold text-gray-800 mt-3 mb-2 font-poppins leading-snug">
                                    <?php echo htmlspecialchars($story['title']); ?>
                                </h3>
                                <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                    <?php echo htmlspecialchars(substr($story['description'] ?? '', 0, 160)); ?><?php echo strlen($story['description'] ?? '') > 160 ? '…' : ''; ?>
                                </p>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    <p class="font-medium text-gray-700"><?php echo htmlspecialchars($story['researcher_name'] ?? ''); ?></p>
                                    <p class="text-xs"><?php echo htmlspecialchars($story['faculty'] ?? ''); ?></p>
                                </div>
                                <a href="../contact.php?subject=<?php echo urlencode('Story Inquiry: ' . $story['title']); ?>"
                                   class="inline-flex items-center gap-1.5 bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-600 transition">
                                    <i class="fas fa-envelope text-xs"></i>Inquire
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($stories)): ?>
            <div class="text-center py-16 text-gray-400">
                <i class="fas fa-star text-5xl mb-4 block"></i>
                <p class="text-lg">No success stories available yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 bg-green-700 text-white text-center">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4 font-poppins" data-aos="fade-up">Have a Research Innovation to Share?</h2>
            <p class="text-green-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Contact ORIC to get support for patenting, commercializing, or publishing your research innovation.
            </p>
            <a href="../contact.php" class="inline-flex items-center bg-white text-green-700 px-8 py-3 rounded-lg font-bold hover:bg-green-100 transition btn-hover" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-paper-plane mr-2"></i>Get in Touch
            </a>
        </div>
    </section>
</main>

<?php
$extra_js = '<script>
document.addEventListener("DOMContentLoaded", function () {
    var filters = document.querySelectorAll(".story-filter");
    var cards   = document.querySelectorAll(".story-card");
    filters.forEach(function (btn) {
        btn.addEventListener("click", function () {
            filters.forEach(function (b) {
                b.classList.remove("bg-green-700","text-white");
                b.classList.add("bg-white","border","text-gray-700");
            });
            this.classList.add("bg-green-700","text-white");
            this.classList.remove("bg-white","border","text-gray-700");
            var f = this.dataset.filter;
            cards.forEach(function (card) {
                var s = card.dataset.status || "";
                var show = f === "all"
                    || (f === "Filed" && (s === "Filed" || s === "Patent Filed"))
                    || s === f;
                card.style.display = show ? "" : "none";
            });
        });
    });
});
</script>';
include '../includes/footer.php';
?>