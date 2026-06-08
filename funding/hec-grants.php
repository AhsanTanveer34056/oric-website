<?php
$page_title = 'HEC Grants';
include '../includes/header.php';
include '../includes/navbar.php';

$hec_programs = [
    ['name' => 'National Research Program for Universities (NRPU)', 'description' => 'Supports high-quality research projects across all disciplines with funding up to PKR 10 million.', 'deadline' => '2025-03-30', 'budget' => 'Up to 10 Million PKR', 'duration' => '2-3 Years', 'eligibility' => 'Full-time faculty members', 'status' => 'Open', 'application_link' => '#'],
    ['name' => 'Technology Development Fund (TDF)', 'description' => 'Supports development of innovative technologies with commercialization potential.', 'deadline' => '2025-04-15', 'budget' => 'Up to 15 Million PKR', 'duration' => '2-3 Years', 'eligibility' => 'Faculty with industry partners', 'status' => 'Open', 'application_link' => '#'],
    ['name' => 'International Research Support Program', 'description' => 'Supports collaborative research with international partners.', 'deadline' => '2025-05-01', 'budget' => 'Up to 20 Million PKR', 'duration' => '3 Years', 'eligibility' => 'Faculty with MOUs', 'status' => 'Open', 'application_link' => '#'],
    ['name' => 'Indigenous PhD Fellowship Program', 'description' => 'Fellowships for PhD students conducting research in priority areas.', 'deadline' => '2025-06-30', 'budget' => 'PKR 25,000/month', 'duration' => '3-4 Years', 'eligibility' => 'PhD students', 'status' => 'Upcoming', 'application_link' => '#'],
];
try {
    $rows = fetchAll(
        "SELECT title AS name, description, deadline, budget, organization,
                application_link, status
         FROM funding_opportunities
         WHERE status IN ('active','upcoming')
         AND (organization LIKE '%HEC%' OR organization LIKE '%Higher Education%')
         ORDER BY deadline ASC LIMIT 20"
    );
    if (!empty($rows)) {
        $statusMap = ['active' => 'Open', 'closed' => 'Closed', 'upcoming' => 'Upcoming'];
        $hec_programs = array_map(function ($r) use ($statusMap) {
            $budgetNum = (float)$r['budget'];
            $budgetStr = $budgetNum >= 1000000
                ? 'Up to ' . number_format($budgetNum / 1000000, 1) . ' Million PKR'
                : ($budgetNum > 0 ? 'PKR ' . number_format($budgetNum) : 'N/A');
            return [
                'name'             => $r['name'],
                'description'      => $r['description'],
                'deadline'         => $r['deadline'],
                'budget'           => $budgetStr,
                'duration'         => '',
                'eligibility'      => $r['organization'] ?? '',
                'status'           => $statusMap[$r['status']] ?? ucfirst($r['status']),
                'application_link' => $r['application_link'] ?: '#',
            ];
        }, $rows);
    }
} catch (Exception $e) { error_log("hec-grants fetchAll failed: " . $e->getMessage()); }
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
                        <li class="breadcrumb-item active" aria-current="page">HEC Grants</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">HEC Grants</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Higher Education Commission funding opportunities for researchers
                </p>
            </div>
        </div>
    </section>

    <!-- HEC Programs -->
    <section class="content-section bg-gray-50" aria-label="HEC Programs">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Active Funding Programs</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Current HEC funding opportunities for UAF researchers</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <?php foreach ($hec_programs as $index => $program): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                <?php echo h($program['status']); ?>
                            </span>
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-clock mr-1"></i>Deadline: <?php echo date('M d, Y', strtotime($program['deadline'])); ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins"><?php echo h($program['name']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo h($program['description']); ?></p>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Budget</p>
                                <p class="font-medium text-gray-800"><?php echo h($program['budget']); ?></p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Duration</p>
                                <p class="font-medium text-gray-800"><?php echo h($program['duration']); ?></p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">
                            <i class="fas fa-user-check mr-2 text-green-600"></i><strong>Eligibility:</strong> <?php echo h($program['eligibility']); ?>
                        </p>
                        <div class="flex gap-3">
                            <?php $applyHref = !empty($program['application_link']) && $program['application_link'] !== '#' ? htmlspecialchars($program['application_link']) : '#'; ?>
                            <a href="<?php echo $applyHref; ?>" <?php if ($applyHref !== '#') echo 'target="_blank" rel="noopener"'; ?> class="flex-1 bg-green-700 text-white py-2 rounded-lg text-center hover:bg-green-600 transition">
                                <i class="fas fa-file-alt mr-2"></i>Apply Now
                            </a>
                            <a href="#" class="flex-1 border border-green-700 text-green-700 py-2 rounded-lg text-center hover:bg-green-50 transition">
                                <i class="fas fa-info-circle mr-2"></i>Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Resources -->
    <section class="content-section bg-white" aria-label="Resources">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Application Resources</h2>
                <p class="text-gray-600">Tools and guides to help you prepare successful proposals</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-green-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Proposal Templates</h3>
                    <p class="text-gray-600 text-sm mb-4">Download HEC-approved proposal formats and budget templates</p>
                    <a href="../resources/downloads.php" class="inline-flex items-center gap-2 bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition">
                        <i class="fas fa-download"></i>Download Templates
                    </a>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-blue-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Guidelines</h3>
                    <p class="text-gray-600 text-sm mb-4">Read detailed HEC application guidelines and requirements</p>
                    <a href="../resources/proposal-toolkit.php" class="inline-flex items-center gap-2 bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-600 transition">
                        <i class="fas fa-book-open"></i>View Guidelines
                    </a>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chalkboard-teacher text-purple-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Workshops</h3>
                    <p class="text-gray-600 text-sm mb-4">Attend grant writing workshops and training sessions</p>
                    <a href="../events/workshops.php" class="inline-flex items-center gap-2 bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-purple-600 transition">
                        <i class="fas fa-calendar-check"></i>View Schedule
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
