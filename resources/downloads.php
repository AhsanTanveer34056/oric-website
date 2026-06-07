<?php
$page_title = 'Forms & Downloads';
include '../includes/header.php';
include '../includes/navbar.php';

$hardcodedCategories = [
    ['name'=>'Research Proposal Forms',  'icon'=>'fa-file-alt',        'color'=>'green',  'items'=>[
        ['name'=>'HEC NRPU Proposal Template',          'format'=>'DOCX','size'=>'245 KB','file'=>'#'],
        ['name'=>'PSF Research Proposal Format',         'format'=>'DOCX','size'=>'180 KB','file'=>'#'],
        ['name'=>'Research Project Proposal Form',       'format'=>'DOCX','size'=>'120 KB','file'=>'#'],
        ['name'=>'Industry-Academia Proposal Template',  'format'=>'DOCX','size'=>'155 KB','file'=>'#'],
    ]],
    ['name'=>'Financial & Budget Forms', 'icon'=>'fa-money-bill-wave', 'color'=>'blue',   'items'=>[
        ['name'=>'Research Budget Template',       'format'=>'XLSX','size'=>'120 KB','file'=>'#'],
        ['name'=>'Gantt Chart Template',           'format'=>'XLSX','size'=>'95 KB', 'file'=>'#'],
        ['name'=>'Financial Progress Report Form', 'format'=>'XLSX','size'=>'88 KB', 'file'=>'#'],
        ['name'=>'Equipment Procurement Form',     'format'=>'DOCX','size'=>'65 KB', 'file'=>'#'],
    ]],
    ['name'=>'IP & Patent Forms',        'icon'=>'fa-certificate',     'color'=>'purple', 'items'=>[
        ['name'=>'Invention Disclosure Form (IDF)',   'format'=>'DOCX','size'=>'75 KB','file'=>'#'],
        ['name'=>'IP Assignment Agreement',           'format'=>'DOCX','size'=>'95 KB','file'=>'#'],
        ['name'=>'Technology Licensing Request Form', 'format'=>'DOCX','size'=>'60 KB','file'=>'#'],
        ['name'=>'Confidentiality Agreement (NDA)',   'format'=>'DOCX','size'=>'55 KB','file'=>'#'],
    ]],
    ['name'=>'Researcher CV & Team Forms','icon'=>'fa-user-graduate',  'color'=>'amber',  'items'=>[
        ['name'=>'CV Format for Principal Investigators','format'=>'DOCX','size'=>'65 KB','file'=>'#'],
        ['name'=>'Co-Investigator Profile Form',         'format'=>'DOCX','size'=>'55 KB','file'=>'#'],
        ['name'=>'Collaboration Letter Template',        'format'=>'DOCX','size'=>'45 KB','file'=>'#'],
        ['name'=>'Student Research Agreement',           'format'=>'DOCX','size'=>'50 KB','file'=>'#'],
    ]],
    ['name'=>'Ethics & Compliance',      'icon'=>'fa-shield-alt',      'color'=>'rose',   'items'=>[
        ['name'=>'Research Ethics Application Form', 'format'=>'DOCX','size'=>'110 KB','file'=>'#'],
        ['name'=>'Informed Consent Form Template',   'format'=>'DOCX','size'=>'70 KB', 'file'=>'#'],
        ['name'=>'Data Management Plan Template',    'format'=>'DOCX','size'=>'85 KB', 'file'=>'#'],
        ['name'=>'Plagiarism Declaration Form',      'format'=>'DOCX','size'=>'40 KB', 'file'=>'#'],
    ]],
    ['name'=>'Progress & Reporting',     'icon'=>'fa-chart-line',      'color'=>'teal',   'items'=>[
        ['name'=>'Quarterly Progress Report Form',   'format'=>'DOCX','size'=>'90 KB', 'file'=>'#'],
        ['name'=>'Annual Research Report Template',  'format'=>'DOCX','size'=>'130 KB','file'=>'#'],
        ['name'=>'Project Completion Report Form',   'format'=>'DOCX','size'=>'100 KB','file'=>'#'],
        ['name'=>'Publication Submission Checklist', 'format'=>'PDF', 'size'=>'45 KB', 'file'=>'#'],
    ]],
];

$categoryIconMap = [
    'Forms & Templates'        => ['fa-file-alt',        'green'],
    'Research Proposal Forms'  => ['fa-file-alt',        'green'],
    'Financial & Budget Forms' => ['fa-money-bill-wave', 'blue'],
    'Researcher CV & Team Forms' => ['fa-user-graduate', 'amber'],
    'Reports'                  => ['fa-chart-line',      'blue'],
    'Brochures'                => ['fa-newspaper',       'purple'],
    'Guidelines'               => ['fa-book-open',       'amber'],
    'Presentations'            => ['fa-file-powerpoint', 'rose'],
    'General'                  => ['fa-folder-open',     'teal'],
];

$categories = $hardcodedCategories;

try {
    $rows = fetchAll(
        "SELECT id, title, category, description, file_path, external_link,
                file_type, file_size, download_count
         FROM downloads WHERE status = 'published'
         ORDER BY sort_order ASC, title ASC"
    );
    if (!empty($rows)) {
        // Group by category
        $grouped = [];
        foreach ($rows as $row) {
            $cat = $row['category'] ?: 'General';
            $grouped[$cat][] = $row;
        }
        $categories = [];
        foreach ($grouped as $catName => $items) {
            [$icon, $color] = $categoryIconMap[$catName] ?? ['fa-file', 'green'];
            $mappedItems = array_map(function ($item) {
                $ext = strtoupper($item['file_type'] ?: pathinfo($item['file_path'] ?? '', PATHINFO_EXTENSION) ?: 'FILE');
                $size = '';
                if ($item['file_size']) {
                    $kb = $item['file_size'] / 1024;
                    $size = $kb < 1024 ? round($kb, 0) . ' KB' : round($kb / 1024, 1) . ' MB';
                }
                $href = '#';
                if (!empty($item['id'])) {
                    $href = 'download-track.php?id=' . (int) $item['id'];
                } elseif (!empty($item['external_link'])) {
                    $href = $item['external_link'];
                }
                return ['name' => $item['title'], 'format' => $ext, 'size' => $size, 'file' => $href, 'description' => $item['description'] ?? ''];
            }, $items);
            $categories[] = ['name' => $catName, 'icon' => $icon, 'color' => $color, 'items' => $mappedItems];
        }
    }
} catch (Exception $e) { /* use fallback */ }

$formatIcon  = ['DOCX'=>'fa-file-word','XLSX'=>'fa-file-excel','PDF'=>'fa-file-pdf','PPTX'=>'fa-file-powerpoint','DOC'=>'fa-file-word','XLS'=>'fa-file-excel'];
$formatColor = ['DOCX'=>'text-blue-700','XLSX'=>'text-green-700','PDF'=>'text-red-700','PPTX'=>'text-orange-700','DOC'=>'text-blue-700','XLS'=>'text-green-700'];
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
                        <li class="breadcrumb-item active" aria-current="page">Forms &amp; Downloads</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Forms &amp; Downloads</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    All official forms, templates, and guidelines in one place
                </p>
            </div>
        </div>
    </section>

    <!-- Search Downloads -->
    <section class="py-6 bg-white border-b" aria-label="Search">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto">
                <div class="relative">
                    <input type="text" id="download-search" placeholder="Search forms and templates..."
                           class="w-full px-5 py-3 pl-12 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent shadow-sm">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Downloads Grid -->
    <section class="content-section bg-gray-50" aria-label="Downloads">
        <div class="container mx-auto px-4">
            <div class="space-y-10" id="downloads-container">
                <?php foreach ($categories as $catIdx => $category): ?>
                <div class="download-category" data-aos="fade-up" data-aos-delay="<?php echo ($catIdx + 1) * 50; ?>">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-<?php echo $category['color']; ?>-100 rounded-lg flex items-center justify-center">
                            <i class="fas <?php echo $category['icon']; ?> text-<?php echo $category['color']; ?>-700"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 font-poppins"><?php echo htmlspecialchars($category['name']); ?></h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <?php foreach ($category['items'] as $item):
                            $icon  = $formatIcon[$item['format']]  ?? 'fa-file';
                            $fclr  = $formatColor[$item['format']] ?? 'text-gray-600';
                        ?>
                        <div class="download-item bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between hover:border-green-400 hover:shadow-md transition-all group">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 bg-gray-50 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-50 transition">
                                    <i class="fas <?php echo $icon; ?> <?php echo $fclr; ?> text-lg"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-800 leading-tight line-clamp-2"><?php echo htmlspecialchars($item['name']); ?></p>
                                    <p class="text-xs text-gray-400 mt-0.5"><?php echo htmlspecialchars($item['format']); ?> &bull; <?php echo htmlspecialchars($item['size']); ?></p>
                                </div>
                            </div>
                            <a href="<?php echo htmlspecialchars($item['file']); ?>"
                               class="ml-3 w-9 h-9 bg-green-50 rounded-lg flex items-center justify-center text-green-700 hover:bg-green-700 hover:text-white transition flex-shrink-0"
                               aria-label="Download <?php echo htmlspecialchars($item['name']); ?>">
                                <i class="fas fa-download text-sm"></i>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- No results message -->
                <div id="no-results" class="hidden text-center py-16">
                    <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500 text-lg">No forms found matching your search.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Request Custom Form CTA -->
    <section class="content-section bg-white border-t" aria-label="Request Form">
        <div class="container mx-auto px-4 text-center">
            <i class="fas fa-question-circle text-green-600 text-4xl mb-4" data-aos="fade-up"></i>
            <h2 class="text-2xl font-bold text-gray-800 mb-3 font-poppins" data-aos="fade-up">Can't find what you need?</h2>
            <p class="text-gray-600 mb-6 max-w-md mx-auto" data-aos="fade-up" data-aos-delay="100">
                Contact ORIC and our team will provide the form or template you require.
            </p>
            <a href="../contact.php?subject=Form+Request"
               class="inline-flex items-center bg-green-700 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-600 transition btn-hover"
               data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-envelope mr-2"></i>Request a Form
            </a>
        </div>
    </section>
</main>

<?php
$extra_js = '<script>
document.addEventListener("DOMContentLoaded", function() {
    var input = document.getElementById("download-search");
    var noResults = document.getElementById("no-results");
    if (!input) return;

    input.addEventListener("input", function() {
        var q = this.value.toLowerCase().trim();
        var items = document.querySelectorAll(".download-item");
        var categories = document.querySelectorAll(".download-category");
        var anyVisible = false;

        categories.forEach(function(cat) {
            var catItems = cat.querySelectorAll(".download-item");
            var catVisible = false;
            catItems.forEach(function(item) {
                var text = item.querySelector("p").textContent.toLowerCase();
                var match = !q || text.indexOf(q) !== -1;
                item.style.display = match ? "" : "none";
                if (match) catVisible = true;
            });
            cat.style.display = catVisible ? "" : "none";
            if (catVisible) anyVisible = true;
        });

        noResults.classList.toggle("hidden", anyVisible || !q);
    });
});
</script>';
?>
<?php include '../includes/footer.php'; ?>
