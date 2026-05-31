<?php
$page_title = 'PSF Grants';
include '../includes/header.php';
include '../includes/navbar.php';

$psf_programs = [
    ['name'=>'PSF Research Support Program',         'description'=>'Funding for basic and applied research in science and technology disciplines.',              'deadline'=>'2025-04-30', 'budget'=>'Up to 8 Million PKR',  'duration'=>'2 Years',   'focus'=>'Science & Technology',   'link'=>''],
    ['name'=>'PSF Industry-Academia Linkage Program','description'=>'Supports collaborative research projects between universities and industry.',               'deadline'=>'2025-05-15', 'budget'=>'Up to 12 Million PKR', 'duration'=>'2-3 Years', 'focus'=>'Industry Collaboration', 'link'=>''],
    ['name'=>'PSF Young Scientist Research Grant',   'description'=>'Supports early-career researchers (under 40) in conducting independent research.',         'deadline'=>'2025-06-01', 'budget'=>'Up to 5 Million PKR',  'duration'=>'2 Years',   'focus'=>'Young Researchers',      'link'=>''],
];

try {
    $rows = fetchAll(
        "SELECT title, description, COALESCE(deadline_date, deadline) AS deadline,
                budget, type AS focus, application_link AS link, status
         FROM funding_opportunities
         WHERE status IN ('active','upcoming')
         AND (organization LIKE '%PSF%' OR organization LIKE '%Pakistan Science%'
              OR type LIKE '%PSF%')
         ORDER BY COALESCE(deadline_date, deadline) ASC"
    );
    if (!empty($rows)) {
        $psf_programs = array_map(function ($r) {
            return [
                'name'        => $r['title'],
                'description' => $r['description'] ?? '',
                'deadline'    => $r['deadline'],
                'budget'      => $r['budget'] ? 'PKR ' . number_format((float)$r['budget']) : 'Contact for details',
                'duration'    => '',
                'focus'       => $r['focus'] ?? 'Science & Technology',
                'link'        => $r['link'] ?? '',
            ];
        }, $rows);
    }
} catch (Exception $e) { error_log("psf-grants fetchAll failed: " . $e->getMessage()); }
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
                        <li class="breadcrumb-item active" aria-current="page">PSF Grants</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">PSF Grants</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Pakistan Science Foundation funding opportunities
                </p>
            </div>
        </div>
    </section>

    <!-- PSF Programs -->
    <section class="content-section bg-gray-50" aria-label="PSF Programs">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">PSF Funding Programs</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Science and technology research funding opportunities</p>
            </div>

            <div class="space-y-6 max-w-4xl mx-auto">
                <?php foreach ($psf_programs as $index => $program): ?>
                <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-bold text-gray-800 font-poppins"><?php echo htmlspecialchars($program['name']); ?></h3>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($program['focus']); ?></span>
                            </div>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($program['description']); ?></p>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <span class="text-gray-700"><i class="fas fa-money-bill-wave mr-2 text-green-600"></i><?php echo htmlspecialchars($program['budget']); ?></span>
                                <?php if (!empty($program['duration'])): ?>
                                <span class="text-gray-700"><i class="fas fa-clock mr-2 text-blue-600"></i><?php echo htmlspecialchars($program['duration']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($program['deadline'])): ?>
                                <span class="text-gray-700"><i class="fas fa-calendar mr-2 text-amber-600"></i>Deadline: <?php echo htmlspecialchars(date('M d, Y', strtotime($program['deadline']))); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <?php if (!empty($program['link'])): ?>
                            <a href="<?php echo htmlspecialchars($program['link']); ?>" target="_blank" rel="noopener"
                               class="bg-blue-700 text-white px-6 py-2 rounded-lg text-center hover:bg-blue-600 transition">
                                <i class="fas fa-external-link-alt mr-1"></i>Apply Now
                            </a>
                            <?php else: ?>
                            <a href="../contact.php?subject=<?php echo urlencode('PSF Grant Application: ' . $program['name']); ?>"
                               class="bg-blue-700 text-white px-6 py-2 rounded-lg text-center hover:bg-blue-600 transition">
                                <i class="fas fa-file-alt mr-1"></i>Apply
                            </a>
                            <?php endif; ?>
                            <a href="../resources/proposal-toolkit.php"
                               class="border border-blue-700 text-blue-700 px-6 py-2 rounded-lg text-center hover:bg-blue-50 transition">
                                <i class="fas fa-info-circle mr-1"></i>Details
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
