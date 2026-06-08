<?php
$page_title = 'Ethics Policy';
include '../includes/header.php';
include '../includes/navbar.php';

$policyDocs = [];
try {
    $policyDocs = fetchAll(
        "SELECT title, description, file_path, external_link, effective_date
         FROM policies WHERE status = 'published'
         AND category IN ('Ethics Policy','Ethics')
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
                        <li class="breadcrumb-item active" aria-current="page">Ethics Policy</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Ethics Policy</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Ethical guidelines for research conduct
                </p>
            </div>
        </div>
    </section>

    <!-- Ethics Content -->
    <section class="content-section bg-white" aria-label="Ethics Content">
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
                <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-8" data-aos="fade-up">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-bold text-red-800 mb-2">Important Notice</h3>
                            <p class="text-red-700">
                                All research involving human subjects, animals, or sensitive data must obtain ethical 
                                approval before commencing. Failure to do so may result in disciplinary action.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-8" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">Research Ethics Committee</h3>
                        <p class="text-gray-600 leading-relaxed">
                            UAF has established Research Ethics Committees (RECs) to review and approve research proposals. 
                            The committees ensure that all research adheres to ethical standards and protects the rights 
                            and welfare of research participants.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">Human Subjects Research</h3>
                        <p class="text-gray-600 leading-relaxed mb-3">
                            Research involving human subjects must comply with the following principles:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li><strong>Respect for Persons:</strong> Protect autonomy and obtain informed consent</li>
                            <li><strong>Beneficence:</strong> Maximize benefits and minimize harm</li>
                            <li><strong>Justice:</strong> Ensure fair distribution of research burdens and benefits</li>
                            <li><strong>Privacy:</strong> Maintain confidentiality of participant data</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">Animal Research</h3>
                        <p class="text-gray-600 leading-relaxed">
                            All research involving animals must be approved by the Institutional Animal Ethics Committee 
                            (IAEC). Researchers must follow the 3Rs principle: Replacement, Reduction, and Refinement. 
                            Animal welfare must be prioritized throughout the research.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">Application Process</h3>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <ol class="space-y-3 text-gray-600">
                                <li class="flex items-start">
                                    <span class="bg-green-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm mr-3 flex-shrink-0">1</span>
                                    <span>Complete the ethics application form</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="bg-green-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm mr-3 flex-shrink-0">2</span>
                                    <span>Attach research proposal and consent forms</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="bg-green-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm mr-3 flex-shrink-0">3</span>
                                    <span>Submit to ORIC for initial review</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="bg-green-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm mr-3 flex-shrink-0">4</span>
                                    <span>Present to Ethics Committee if required</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="bg-green-700 text-white w-6 h-6 rounded-full flex items-center justify-center text-sm mr-3 flex-shrink-0">5</span>
                                    <span>Receive approval before starting research</span>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
