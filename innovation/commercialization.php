<?php
$page_title = 'Commercialization';
include '../includes/header.php';
include '../includes/navbar.php';

$stories = [
    ['title' => 'Smart Irrigation Controller',   'description' => 'IoT-based controller reduces water usage by 40%. Licensed to AquaTech Solutions for commercial production across Punjab.', 'researcher_name' => 'Dr. Tariq Mehmood', 'faculty' => 'Faculty of Agri. Engineering', 'patent_status' => 'Commercialized'],
    ['title' => 'BioPesticide Formula BPF-7',     'description' => 'Natural pest control solution now sold under the brand "CropShield" by BioCure Pakistan. Adopted by 500+ farms.',         'researcher_name' => 'Dr. Imran Qureshi',  'faculty' => 'Faculty of Sciences',        'patent_status' => 'Filed'],
    ['title' => 'Climate-Resilient Wheat W-2024', 'description' => 'Disease-resistant variety increasing yield by 25%. Adopted by Punjab Seed Corporation for large-scale distribution.',       'researcher_name' => 'Dr. Aslam Khan',     'faculty' => 'Faculty of Agriculture',     'patent_status' => 'Published'],
    ['title' => 'AI Crop Disease Detector',       'description' => 'Mobile app using machine learning to identify crop diseases from photos. Deployed by 10,000+ farmers across Pakistan.',     'researcher_name' => 'Dr. Nadia Hassan',   'faculty' => 'Faculty of CS & IT',         'patent_status' => 'Commercialized'],
];
try {
    $rows = fetchAll(
        "SELECT title, description, researcher_name, faculty, patent_status
         FROM success_stories WHERE status = 'published'
         ORDER BY id DESC LIMIT 4"
    );
    if (!empty($rows)) {
        $stories = array_map(function ($r) {
            return [
                'title'           => $r['title'],
                'description'     => $r['description'],
                'researcher_name' => $r['researcher_name'] ?? '',
                'faculty'         => $r['faculty'] ?? '',
                'patent_status'   => $r['patent_status'] ?? '',
            ];
        }, $rows);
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
                        <li class="breadcrumb-item active" aria-current="page">Commercialization</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Commercialization</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Turning research innovations into marketable products
                </p>
            </div>
        </div>
    </section>

    <!-- Revenue Sharing -->
    <section class="content-section bg-white" aria-label="Revenue Sharing">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6 font-poppins" data-aos="fade-up">Revenue Sharing Model</h2>
                <div class="bg-green-50 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex flex-wrap justify-center items-center gap-8">
                        <div class="text-center">
                            <div class="text-5xl font-bold text-green-700 mb-2">70%</div>
                            <p class="text-gray-700 font-medium">Inventors</p>
                        </div>
                        <div class="text-4xl text-gray-300">+</div>
                        <div class="text-center">
                            <div class="text-5xl font-bold text-blue-700 mb-2">20%</div>
                            <p class="text-gray-700 font-medium">University</p>
                        </div>
                        <div class="text-4xl text-gray-300">+</div>
                        <div class="text-center">
                            <div class="text-5xl font-bold text-purple-700 mb-2">10%</div>
                            <p class="text-gray-700 font-medium">Department</p>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 mt-6" data-aos="fade-up" data-aos-delay="200">
                    UAF follows an industry-leading revenue sharing model that ensures inventors receive the majority share 
                    of commercialization proceeds, encouraging innovation and entrepreneurship.
                </p>
            </div>
        </div>
    </section>

    <!-- Commercialization Pathways -->
    <section class="content-section bg-gray-50" aria-label="Pathways">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Commercialization Pathways</h2>
                <p class="text-gray-600">Multiple routes to bring your innovation to market</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="policy-card text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="policy-icon mx-auto">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Licensing</h3>
                    <p class="text-gray-600 text-sm">License your technology to existing companies for royalties and milestone payments.</p>
                </div>
                <div class="policy-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="policy-icon bg-blue-100 mx-auto">
                        <i class="fas fa-rocket text-blue-700"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Spin-off Company</h3>
                    <p class="text-gray-600 text-sm">Create a new company around your technology with ORIC's incubation support.</p>
                </div>
                <div class="policy-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="policy-icon bg-purple-100 mx-auto">
                        <i class="fas fa-users text-purple-700"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Joint Venture</h3>
                    <p class="text-gray-600 text-sm">Partner with industry for joint development and commercialization.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="content-section bg-white" aria-label="Success Stories">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Success Stories</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Research innovations that made it to market</p>
            </div>

            <?php
            $storyBadgeColors = [
                'Filed'             => 'bg-green-100 text-green-800',
                'Under Examination' => 'bg-amber-100 text-amber-800',
                'Published'         => 'bg-purple-100 text-purple-800',
                'Granted'           => 'bg-blue-100 text-blue-800',
                'Commercialized'    => 'bg-indigo-100 text-indigo-800',
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($stories as $i => $story):
                    $sBadge = $storyBadgeColors[$story['patent_status']] ?? 'bg-gray-100 text-gray-800';
                ?>
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="<?php echo ($i + 1) * 100; ?>">
                    <?php if (!empty($story['patent_status'])): ?>
                    <span class="<?php echo $sBadge; ?> px-3 py-1 rounded-full text-xs font-semibold inline-block mb-3">
                        <?php echo htmlspecialchars($story['patent_status']); ?>
                    </span>
                    <?php endif; ?>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($story['title']); ?></h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed"><?php echo htmlspecialchars(substr($story['description'], 0, 150)); ?><?php echo strlen($story['description']) > 150 ? '...' : ''; ?></p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                        <p class="text-sm text-gray-500 truncate">
                            <i class="fas fa-user mr-1 text-gray-400"></i><?php echo htmlspecialchars($story['researcher_name']); ?>
                            <?php if (!empty($story['faculty'])): ?><span class="text-gray-300 mx-1">|</span><?php echo htmlspecialchars($story['faculty']); ?><?php endif; ?>
                        </p>
                        <a href="../contact.php?subject=<?php echo urlencode('Licensing Inquiry: ' . $story['title']); ?>"
                           class="flex-shrink-0 text-green-700 hover:text-green-800 text-sm font-medium flex items-center gap-1 ml-3">
                            Licensing Info <i class="fas fa-arrow-right text-xs"></i>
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
            <h2 class="text-3xl font-bold mb-4 font-poppins" data-aos="fade-up">Ready to Commercialize Your Research?</h2>
            <p class="text-green-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                ORIC provides end-to-end support — from invention disclosure to licensing and startup incubation.
            </p>
            <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="200">
                <a href="../contact.php?subject=Invention+Disclosure" class="inline-flex items-center bg-white text-green-700 px-8 py-3 rounded-lg font-bold hover:bg-green-100 transition btn-hover">
                    <i class="fas fa-file-alt mr-2"></i>Submit Invention Disclosure
                </a>
                <a href="ip-management.php" class="inline-flex items-center border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-green-600 transition btn-hover">
                    <i class="fas fa-brain mr-2"></i>Learn About IP Rights
                </a>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
