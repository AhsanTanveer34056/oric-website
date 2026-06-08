<?php
$page_title = 'IPR Policy';
include '../includes/header.php';
include '../includes/navbar.php';

$policyDocs = [];
try {
    $policyDocs = fetchAll(
        "SELECT title, description, file_path, external_link, effective_date
         FROM policies WHERE status = 'published'
         AND category IN ('IP Policy','IPR Policy','Intellectual Property')
         ORDER BY sort_order ASC, id DESC"
    );
} catch (Exception $e) { /* no DB policy doc */ }
$policyDoc = $policyDocs[0] ?? null;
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
                        <li class="breadcrumb-item active" aria-current="page">IPR Policy</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">IPR Policy</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Intellectual Property Rights policy at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- IPR Content -->
    <section class="content-section bg-white" aria-label="IPR Content">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <?php if ($policyDoc):
                    $docHref = '#';
                    if (!empty($policyDoc['file_path']))         $docHref = '../admin/public/storage/' . $policyDoc['file_path'];
                    elseif (!empty($policyDoc['external_link'])) $docHref = $policyDoc['external_link'];
                ?>
                <div class="bg-gray-50 p-6 rounded-xl mb-4 flex items-center justify-between" data-aos="fade-up">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 font-poppins mb-1"><?php echo htmlspecialchars($policyDoc['title']); ?></h2>
                        <?php if (!empty($policyDoc['effective_date'])): ?>
                        <p class="text-sm text-gray-500">Effective: <?php echo date('F j, Y', strtotime($policyDoc['effective_date'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo htmlspecialchars($docHref); ?>" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition flex-shrink-0">
                        <i class="fas fa-download mr-2"></i>Download
                    </a>
                </div>
                <?php if (count($policyDocs) > 1): ?>
                <div class="bg-white border border-gray-200 rounded-xl mb-8" data-aos="fade-up">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                        <i class="fas fa-history text-gray-500"></i>
                        <h3 class="font-semibold text-gray-700">Previous Versions</h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        <?php foreach (array_slice($policyDocs, 1) as $ver):
                            $verHref = '#';
                            if (!empty($ver['file_path']))         $verHref = '../admin/public/storage/' . $ver['file_path'];
                            elseif (!empty($ver['external_link'])) $verHref = $ver['external_link'];
                        ?>
                        <li class="px-6 py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700"><?php echo htmlspecialchars($ver['title']); ?></p>
                                <?php if (!empty($ver['effective_date'])): ?>
                                <p class="text-xs text-gray-400">Effective: <?php echo date('F j, Y', strtotime($ver['effective_date'])); ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="<?php echo htmlspecialchars($verHref); ?>" class="text-sm text-green-700 hover:underline flex items-center gap-1">
                                <i class="fas fa-download text-xs"></i> Download
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php else: ?><div class="mb-8"></div><?php endif; ?>
                <?php endif; ?>
                <div class="bg-blue-50 p-6 rounded-xl mb-8" data-aos="fade-up">
                    <h3 class="text-lg font-bold text-blue-800 mb-2 font-poppins">Revenue Sharing Summary</h3>
                    <div class="flex flex-wrap gap-6 mt-4">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-700">70%</div>
                            <p class="text-gray-600 text-sm">Inventors</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-blue-700">20%</div>
                            <p class="text-gray-600 text-sm">University</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-purple-700">10%</div>
                            <p class="text-gray-600 text-sm">Department</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-8" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">1. Ownership of Intellectual Property</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Intellectual property created by university employees in the course of their employment belongs 
                            to the University of Agriculture, Faisalabad. This includes patents, copyrights, trademarks, 
                            and trade secrets developed using university resources or facilities.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">2. Invention Disclosure</h3>
                        <p class="text-gray-600 leading-relaxed">
                            All inventions must be disclosed to ORIC using the Invention Disclosure Form. Disclosure should 
                            be made as early as possible, preferably before any public disclosure or publication. ORIC will 
                            evaluate the invention for patentability and commercial potential.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">3. Patent Filing</h3>
                        <p class="text-gray-600 leading-relaxed">
                            ORIC will decide whether to file a patent application based on the evaluation. The university 
                            bears all costs associated with patent filing and maintenance. Inventors will be kept informed 
                            throughout the process.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">4. Licensing and Commercialization</h3>
                        <p class="text-gray-600 leading-relaxed">
                            ORIC is responsible for licensing and commercializing university IP. Licenses may be exclusive 
                            or non-exclusive depending on the technology and market conditions. ORIC will negotiate terms 
                            that maximize benefit to the university and inventors.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">5. Revenue Distribution</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Net revenue from IP commercialization (after deducting expenses) will be distributed as follows: 
                            70% to inventors, 20% to the university, and 10% to the department. Revenue is distributed 
                            annually based on actual receipts.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">6. Student IP</h3>
                        <p class="text-gray-600 leading-relaxed">
                            IP created by students as part of their coursework or using university resources is owned by 
                            the university. However, students may be entitled to revenue sharing if they are co-inventors. 
                            Students retain ownership of IP created independently without university resources.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
