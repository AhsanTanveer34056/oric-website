<?php
$page_title = 'International Grants';
include '../includes/header.php';
include '../includes/navbar.php';

$international_programs = [
    ['name'=>'USDA Research Grants',         'country'=>'USA',     'description'=>'Agricultural research funding from the United States Department of Agriculture.', 'deadline'=>'Rolling',     'budget'=>'Up to $500,000',  'focus'=>'Agriculture',    'link'=>''],
    ['name'=>'DAAD Research Fellowship',     'country'=>'Germany', 'description'=>'Research fellowships and project funding for collaboration with German institutions.','deadline'=>'2025-05-30', 'budget'=>'Varies',          'focus'=>'All Disciplines','link'=>''],
    ['name'=>'British Council Newton Fund',  'country'=>'UK',      'description'=>'Research partnerships between UK and Pakistani institutions.',                       'deadline'=>'2025-06-15', 'budget'=>'Up to £200,000',  'focus'=>'Innovation',     'link'=>''],
    ['name'=>'Erasmus+ Program',             'country'=>'EU',      'description'=>'Capacity building and mobility projects in higher education.',                       'deadline'=>'2025-04-01', 'budget'=>'Up to €500,000',  'focus'=>'Education',      'link'=>''],
];

try {
    $rows = fetchAll(
        "SELECT title, organization AS country, description,
                COALESCE(deadline_date, deadline) AS deadline,
                budget, type AS focus, application_link AS link, status
         FROM funding_opportunities
         WHERE status IN ('active','upcoming')
         AND (type LIKE '%international%' OR type LIKE '%International%'
              OR organization NOT LIKE '%HEC%' AND organization NOT LIKE '%PSF%'
              AND organization NOT LIKE '%Pakistan%' AND organization NOT LIKE '%Industry%')
         ORDER BY COALESCE(deadline_date, deadline) ASC
         LIMIT 8"
    );
    if (!empty($rows)) {
        $international_programs = array_map(function ($r) {
            return [
                'name'        => $r['title'],
                'country'     => $r['country'] ?? '',
                'description' => $r['description'] ?? '',
                'deadline'    => $r['deadline'] ?? 'See website',
                'budget'      => $r['budget'] ? 'PKR ' . number_format((float)$r['budget']) : 'Contact for details',
                'focus'       => $r['focus'] ?? 'International',
                'link'        => $r['link'] ?? '',
            ];
        }, $rows);
    }
} catch (Exception $e) { error_log("international fetchAll failed: " . $e->getMessage()); }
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
                        <li class="breadcrumb-item active" aria-current="page">International Grants</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">International Grants</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Global funding opportunities for international collaboration
                </p>
            </div>
        </div>
    </section>

    <!-- International Programs -->
    <section class="content-section bg-gray-50" aria-label="International Programs">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">International Funding Opportunities</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Explore grants from international organizations and foreign governments</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($international_programs as $index => $program): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="bg-gradient-to-r from-green-700 to-green-600 p-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-white font-poppins"><?php echo htmlspecialchars($program['name']); ?></h3>
                            <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs"><?php echo htmlspecialchars($program['country']); ?></span>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($program['description']); ?></p>
                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-money-bill-wave w-5 text-green-600"></i>
                                <span><?php echo htmlspecialchars($program['budget']); ?></span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-tag w-5 text-blue-600"></i>
                                <span><?php echo htmlspecialchars($program['focus']); ?></span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-calendar w-5 text-amber-600"></i>
                                <span>Deadline: <?php echo htmlspecialchars($program['deadline']); ?></span>
                            </div>
                        </div>
                        <?php if (!empty($program['link'])): ?>
                        <a href="<?php echo htmlspecialchars($program['link']); ?>" target="_blank" rel="noopener"
                           class="block w-full bg-green-700 text-white py-2 rounded-lg text-center hover:bg-green-600 transition">
                            <i class="fas fa-external-link-alt mr-2"></i>Apply Now
                        </a>
                        <?php else: ?>
                        <a href="../contact.php?subject=<?php echo urlencode('International Grant Inquiry: ' . $program['name']); ?>"
                           class="block w-full bg-green-700 text-white py-2 rounded-lg text-center hover:bg-green-600 transition">
                            <i class="fas fa-envelope mr-2"></i>Learn More
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
