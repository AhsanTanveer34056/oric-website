<?php
$page_title = 'Industry Funding';
include '../includes/header.php';
include '../includes/navbar.php';

$industry_partners = [
    ['name'=>'Engro Corporation',  'projects'=>5, 'funding'=>'45M PKR', 'description'=>'', 'link'=>''],
    ['name'=>'Fatima Fertilizer',  'projects'=>3, 'funding'=>'28M PKR', 'description'=>'', 'link'=>''],
    ['name'=>'Nestle Pakistan',    'projects'=>4, 'funding'=>'35M PKR', 'description'=>'', 'link'=>''],
    ['name'=>'Jubilee Life',       'projects'=>2, 'funding'=>'15M PKR', 'description'=>'', 'link'=>''],
    ['name'=>'Packages Limited',   'projects'=>3, 'funding'=>'22M PKR', 'description'=>'', 'link'=>''],
    ['name'=>'Unilever Pakistan',  'projects'=>4, 'funding'=>'38M PKR', 'description'=>'', 'link'=>''],
];

// Also load active industry funding opportunities
$industry_opportunities = [];
try {
    $rows = fetchAll(
        "SELECT title, organization, description,
                deadline, budget, application_link AS link, status
         FROM funding_opportunities
         WHERE status IN ('active','upcoming')
         AND (organization LIKE '%Industry%' OR organization LIKE '%Ltd%'
              OR organization LIKE '%Corporation%' OR organization LIKE '%Company%'
              OR organization LIKE '%Engro%' OR organization LIKE '%Nestle%'
              OR organization LIKE '%Unilever%')
         ORDER BY deadline ASC
         LIMIT 6"
    );
    if (!empty($rows)) {
        $industry_opportunities = $rows;
    }
    // Use research_projects to show industry partners dynamically
    $partnerRows = fetchAll(
        "SELECT pi_name AS name, faculty, budget, title
         FROM research_projects
         WHERE funding_source LIKE '%industry%' OR funding_source LIKE '%Industry%'
         ORDER BY start_date DESC LIMIT 6"
    );
    if (!empty($partnerRows)) {
        $industry_partners = array_map(function ($r) {
            return [
                'name'        => $r['name'],
                'projects'    => 1,
                'funding'     => $r['budget'] ? number_format($r['budget'] / 1000000, 1) . 'M PKR' : '—',
                'description' => $r['title'] ?? '',
                'link'        => '',
            ];
        }, $partnerRows);
    }
} catch (Exception $e) { error_log("industry fetchAll failed: " . $e->getMessage()); }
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
                        <li class="breadcrumb-item active" aria-current="page">Industry Funding</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Industry Funding</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Collaborate with industry partners for research funding
                </p>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="content-section bg-white" aria-label="Benefits">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Why Industry Partnership?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Benefits of collaborating with industry for research</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hand-holding-usd text-green-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Funding Support</h3>
                    <p class="text-gray-600 text-sm">Access to significant research funding from industry partners</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-flask text-blue-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Real-World Problems</h3>
                    <p class="text-gray-600 text-sm">Work on practical challenges with immediate impact potential</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-rocket text-purple-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Commercialization</h3>
                    <p class="text-gray-600 text-sm">Direct pathway to commercialize research outcomes</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Industry Partners -->
    <section class="content-section bg-gray-50" aria-label="Industry Partners">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Industry Partners</h2>
                <p class="text-gray-600">Companies collaborating with UAF for research</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <?php foreach ($industry_partners as $index => $partner): ?>
                <div class="bg-white p-6 rounded-xl shadow-md text-center" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 50; ?>">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-gray-500 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($partner['name']); ?></h3>
                    <div class="flex justify-center gap-4 text-sm text-gray-600">
                        <span><i class="fas fa-project-diagram mr-1 text-green-600"></i><?php echo htmlspecialchars((string)$partner['projects']); ?> Projects</span>
                        <span><i class="fas fa-money-bill mr-1 text-blue-600"></i><?php echo htmlspecialchars($partner['funding']); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Open Industry Funding Opportunities (DB-driven) -->
    <?php if (!empty($industry_opportunities)): ?>
    <section class="content-section bg-white border-t" aria-label="Open Opportunities">
        <div class="container mx-auto px-4">
            <div class="text-center mb-10" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-3 font-poppins">Open Funding Opportunities</h2>
                <p class="text-gray-600">Industry-funded grants currently accepting applications</p>
            </div>
            <div class="space-y-5 max-w-4xl mx-auto">
                <?php foreach ($industry_opportunities as $i => $opp): ?>
                <div class="bg-gray-50 rounded-xl p-6 flex flex-wrap items-start justify-between gap-4" data-aos="fade-up" data-aos-delay="<?php echo ($i+1)*80; ?>">
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-lg mb-1"><?php echo htmlspecialchars($opp['title']); ?></h3>
                        <?php if (!empty($opp['organization'])): ?>
                        <p class="text-sm text-green-700 font-medium mb-2"><i class="fas fa-building mr-1"></i><?php echo htmlspecialchars($opp['organization']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($opp['description'])): ?>
                        <p class="text-gray-600 text-sm"><?php echo htmlspecialchars(substr($opp['description'], 0, 150)); ?><?php echo strlen($opp['description']) > 150 ? '…' : ''; ?></p>
                        <?php endif; ?>
                        <div class="flex flex-wrap gap-4 mt-3 text-sm text-gray-600">
                            <?php if (!empty($opp['budget'])): ?><span><i class="fas fa-money-bill-wave mr-1 text-green-600"></i>PKR <?php echo number_format((float)$opp['budget']); ?></span><?php endif; ?>
                            <?php if (!empty($opp['deadline'])): ?><span><i class="fas fa-calendar mr-1 text-amber-600"></i>Deadline: <?php echo date('M d, Y', strtotime($opp['deadline'])); ?></span><?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($opp['link'])): ?>
                    <a href="<?php echo htmlspecialchars($opp['link']); ?>" target="_blank" rel="noopener"
                       class="bg-green-700 text-white px-5 py-2 rounded-lg hover:bg-green-600 transition text-sm flex-shrink-0">
                        <i class="fas fa-external-link-alt mr-1"></i>Apply Now
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="content-section bg-green-700 text-white" aria-label="Call to Action">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4 font-poppins" data-aos="fade-up">Interested in Industry Collaboration?</h2>
            <p class="text-green-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Contact us to explore partnership opportunities and discuss your research needs.
            </p>
            <a href="../contact.php" class="inline-flex items-center bg-white text-green-700 px-8 py-3 rounded-lg font-bold hover:bg-green-100 transition btn-hover" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-handshake mr-2"></i>Partner With Us
            </a>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
