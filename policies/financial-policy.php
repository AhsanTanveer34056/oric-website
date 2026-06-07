<?php
$page_title = 'Financial Policy';
include '../includes/header.php';
include '../includes/navbar.php';

$policyDoc = null;
try {
    $policyDoc = fetchOne(
        "SELECT title, description, file_path, external_link, effective_date
         FROM policies WHERE status = 'published'
         AND category IN ('Funding Policy','Financial Policy','Finance')
         ORDER BY sort_order ASC, id DESC LIMIT 1"
    );
} catch (Exception $e) { /* no DB policy doc */ }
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
                        <li class="breadcrumb-item active" aria-current="page">Financial Policy</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Financial Policy</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Financial management guidelines for research projects
                </p>
            </div>
        </div>
    </section>

    <!-- Financial Content -->
    <section class="content-section bg-white" aria-label="Financial Content">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <?php if ($policyDoc): ?>
                <?php
                $docHref = '#';
                if (!empty($policyDoc['file_path']))         $docHref = '../admin/public/storage/' . $policyDoc['file_path'];
                elseif (!empty($policyDoc['external_link'])) $docHref = $policyDoc['external_link'];
                ?>
                <div class="bg-gray-50 p-6 rounded-xl mb-8 flex items-center justify-between" data-aos="fade-up">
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
                <?php endif; ?>
                <div class="space-y-8" data-aos="fade-up">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">1. Budget Management</h3>
                        <p class="text-gray-600 leading-relaxed">
                            All research grants must have an approved budget before project commencement. Budget revisions 
                            require prior approval from ORIC and the funding agency. Principal Investigators are responsible 
                            for ensuring that expenditures remain within the approved budget.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">2. Allowable Expenses</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-bold text-green-800 mb-2"><i class="fas fa-check-circle mr-2"></i>Allowable</h4>
                                <ul class="space-y-1 text-sm text-gray-600">
                                    <li>• Equipment and supplies</li>
                                    <li>• Research personnel salaries</li>
                                    <li>• Travel for research purposes</li>
                                    <li>• Publication costs</li>
                                    <li>• Participant incentives</li>
                                </ul>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <h4 class="font-bold text-red-800 mb-2"><i class="fas fa-times-circle mr-2"></i>Not Allowable</h4>
                                <ul class="space-y-1 text-sm text-gray-600">
                                    <li>• Personal expenses</li>
                                    <li>• Entertainment costs</li>
                                    <li>• Alcohol and tobacco</li>
                                    <li>• Gifts and donations</li>
                                    <li>• Fines and penalties</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">3. Overhead Charges</h3>
                        <p class="text-gray-600 leading-relaxed">
                            The university charges overhead on all external grants to support administrative and facility 
                            costs. The standard overhead rate is 15% for HEC grants and 20% for industry grants. 
                            International grants may have different rates based on agreements.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">4. Procurement</h3>
                        <p class="text-gray-600 leading-relaxed">
                            All procurement must follow university procurement policies. Equipment purchases over PKR 100,000 
                            require quotations from at least three vendors. Purchases over PKR 500,000 require tendering 
                            through the university procurement office.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins">5. Financial Reporting</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Principal Investigators must submit financial reports as required by the funding agency and ORIC. 
                            Unspent funds at project completion may need to be returned to the funding agency unless an 
                            extension is approved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
