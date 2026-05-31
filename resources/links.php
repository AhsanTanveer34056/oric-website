<?php
$page_title = 'Useful Links';
include '../includes/header.php';
include '../includes/navbar.php';

$links = [
    'Funding Agencies' => [
        ['name' => 'Higher Education Commission (HEC)', 'url' => 'https://www.hec.gov.pk'],
        ['name' => 'Pakistan Science Foundation (PSF)', 'url' => 'https://www.psf.gov.pk'],
        ['name' => 'Pakistan Agricultural Research Council', 'url' => 'https://www.parc.gov.pk'],
    ],
    'International Funding' => [
        ['name' => 'USDA Research Grants', 'url' => 'https://www.usda.gov'],
        ['name' => 'DAAD Germany', 'url' => 'https://www.daad.de'],
        ['name' => 'British Council', 'url' => 'https://www.britishcouncil.org'],
    ],
    'Research Resources' => [
        ['name' => 'Google Scholar', 'url' => 'https://scholar.google.com'],
        ['name' => 'ResearchGate', 'url' => 'https://www.researchgate.net'],
        ['name' => 'PubMed', 'url' => 'https://pubmed.ncbi.nlm.nih.gov'],
    ],
];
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
                        <li class="breadcrumb-item active" aria-current="page">Useful Links</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Useful Links</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    External resources for researchers
                </p>
            </div>
        </div>
    </section>

    <!-- Links Section -->
    <section class="content-section bg-gray-50" aria-label="Links">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($links as $category => $items): ?>
                <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 font-poppins"><?php echo htmlspecialchars($category); ?></h3>
                    <ul class="space-y-3">
                        <?php foreach ($items as $item): ?>
                        <li>
                            <a href="<?php echo htmlspecialchars($item['url']); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center text-gray-600 hover:text-green-700 transition">
                                <i class="fas fa-external-link-alt mr-2 text-sm"></i>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
