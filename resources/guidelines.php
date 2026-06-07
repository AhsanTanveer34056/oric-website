<?php
$page_title = 'Guidelines';
include '../includes/header.php';
include '../includes/navbar.php';

$guidelines = [
    ['title' => 'HEC Grant Application Guidelines', 'category' => 'Funding',        'file' => '#', 'description' => ''],
    ['title' => 'Research Ethics Guidelines',        'category' => 'Ethics',         'file' => '#', 'description' => ''],
    ['title' => 'Intellectual Property Guidelines',  'category' => 'IP',             'file' => '#', 'description' => ''],
    ['title' => 'Publication Policy Guidelines',     'category' => 'Publication',    'file' => '#', 'description' => ''],
    ['title' => 'Equipment Procurement Guidelines',  'category' => 'Administration', 'file' => '#', 'description' => ''],
    ['title' => 'Travel Grant Guidelines',           'category' => 'Funding',        'file' => '#', 'description' => ''],
];

try {
    $rows = fetchAll(
        "SELECT title, category, description, file_path, external_link, effective_date
         FROM policies WHERE status = 'published'
         ORDER BY sort_order ASC, title ASC"
    );
    if (!empty($rows)) {
        $guidelines = array_map(function ($r) {
            $href = '#';
            if (!empty($r['file_path'])) {
                $href = '../admin/public/storage/' . $r['file_path'];
            } elseif (!empty($r['external_link'])) {
                $href = $r['external_link'];
            }
            return [
                'title'       => $r['title'],
                'category'    => $r['category'] ?: 'General',
                'file'        => $href,
                'description' => $r['description'] ?? '',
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
                        <li class="breadcrumb-item active" aria-current="page">Guidelines</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Guidelines</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Official guidelines and procedures
                </p>
            </div>
        </div>
    </section>

    <!-- Guidelines List -->
    <section class="content-section bg-gray-50" aria-label="Guidelines">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <?php foreach ($guidelines as $index => $guideline): ?>
                <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 50; ?>">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-file-pdf text-green-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($guideline['title']); ?></h3>
                            <span class="text-gray-500 text-sm"><?php echo htmlspecialchars($guideline['category']); ?></span>
                        </div>
                    </div>
                    <a href="<?php echo htmlspecialchars($guideline['file']); ?>" class="text-green-700 hover:text-green-800" title="Download <?php echo htmlspecialchars($guideline['title']); ?>">
                        <i class="fas fa-download text-xl"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
