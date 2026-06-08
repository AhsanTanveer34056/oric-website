<?php
$page_title = 'Research Policy';
include '../includes/header.php';
include '../includes/navbar.php';

$policyDocs = [];
try {
    $policyDocs = fetchAll(
        "SELECT title, description, file_path, external_link, effective_date
         FROM policies WHERE status = 'published'
         AND category IN ('Research Policy','Research')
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
                        <li class="breadcrumb-item active" aria-current="page">Research Policy</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Research Policy</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Guidelines for conducting research at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Policy Content -->
    <section class="content-section bg-white" aria-label="Policy Content">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <?php if ($policyDoc):
                    $docHref = '#';
                    if (!empty($policyDoc['file_path']))         $docHref = '../admin/public/storage/' . $policyDoc['file_path'];
                    elseif (!empty($policyDoc['external_link'])) $docHref = $policyDoc['external_link'];
                ?>
                <div class="bg-gray-50 p-8 rounded-xl mb-8" data-aos="fade-up">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold text-gray-800 font-poppins"><?php echo htmlspecialchars($policyDoc['title']); ?></h2>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Latest Version</span>
                    </div>
                    <?php if (!empty($policyDoc['effective_date'])): ?>
                    <p class="text-gray-600 mb-4">Effective Date: <?php echo date('F j, Y', strtotime($policyDoc['effective_date'])); ?></p>
                    <?php endif; ?>
                    <div class="flex gap-3">
                        <a href="<?php echo htmlspecialchars($docHref); ?>" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                            <i class="fas fa-download mr-2"></i>Download PDF
                        </a>
                    </div>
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
                <?php endif; ?>
                <?php endif; ?>

                <div class="space-y-8" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">1. Introduction</h3>
                        <p class="text-gray-600 leading-relaxed">
                            This policy establishes the framework for conducting research at the University of Agriculture, 
                            Faisalabad. It applies to all faculty members, researchers, staff, and students engaged in 
                            research activities under the university's auspices.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">2. Research Ethics</h3>
                        <p class="text-gray-600 leading-relaxed mb-3">
                            All research conducted at UAF must adhere to the highest ethical standards. Researchers must:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li>Obtain ethical approval for research involving human or animal subjects</li>
                            <li>Ensure informed consent from all participants</li>
                            <li>Maintain confidentiality and data protection</li>
                            <li>Avoid conflicts of interest</li>
                            <li>Report research misconduct</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">3. Funding and Grants</h3>
                        <p class="text-gray-600 leading-relaxed">
                            All external funding must be routed through ORIC. The university encourages researchers to 
                            seek funding from national and international sources. ORIC provides support for proposal 
                            development and submission.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">4. Intellectual Property</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Intellectual property generated from university research belongs to the university, with 
                            inventors receiving 70% of commercialization proceeds. All inventions must be disclosed 
                            to ORIC for evaluation and protection.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">5. Publication and Dissemination</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Researchers are encouraged to publish their findings in peer-reviewed journals. ORIC 
                            provides publication support and incentives for high-impact publications.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
