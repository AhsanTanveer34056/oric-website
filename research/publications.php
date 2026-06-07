<?php
$page_title = 'Publications';
include '../includes/header.php';
include '../includes/navbar.php';

$publications = [
    ['title' => 'Climate-resilient wheat varieties for South Asia: A comprehensive review', 'authors' => 'Khan, A., Ahmad, S., & Hassan, N.', 'journal' => 'Field Crops Research', 'year' => 2024, 'doi' => '10.1016/j.fcr.2024.108923', 'type' => 'Journal Article', 'citations' => 15, 'file_path' => '', 'external_link' => ''],
    ['title' => 'Machine learning approaches for early detection of cotton leaf curl disease', 'authors' => 'Hassan, N., Ali, M., & Qureshi, I.', 'journal' => 'Computers and Electronics in Agriculture', 'year' => 2024, 'doi' => '10.1016/j.compag.2024.107845', 'type' => 'Journal Article', 'citations' => 23, 'file_path' => '', 'external_link' => ''],
    ['title' => 'Water use efficiency in drip irrigation systems for vegetable crops', 'authors' => 'Mehmood, T., Khan, R., & Akram, S.', 'journal' => 'Agricultural Water Management', 'year' => 2023, 'doi' => '10.1016/j.agwat.2023.108234', 'type' => 'Journal Article', 'citations' => 31, 'file_path' => '', 'external_link' => ''],
    ['title' => 'Sustainable pest management practices in organic farming systems', 'authors' => 'Qureshi, I., Aslam, R., & Zahra, F.', 'journal' => 'Journal of Integrated Pest Management', 'year' => 2023, 'doi' => '10.1093/jipm/pmad015', 'type' => 'Journal Article', 'citations' => 18, 'file_path' => '', 'external_link' => ''],
    ['title' => 'Impact of climate change on livestock productivity in Pakistan', 'authors' => 'Akram, S., Hussain, K., & Ali, M.', 'journal' => 'Livestock Science', 'year' => 2023, 'doi' => '10.1016/j.livsci.2023.105432', 'type' => 'Journal Article', 'citations' => 12, 'file_path' => '', 'external_link' => ''],
    ['title' => 'Socio-economic factors affecting technology adoption among smallholder farmers', 'authors' => 'Aslam, R., Khan, A., & Mehmood, T.', 'journal' => 'Agricultural Systems', 'year' => 2022, 'doi' => '10.1016/j.agsy.2022.103456', 'type' => 'Journal Article', 'citations' => 45, 'file_path' => '', 'external_link' => ''],
];
try {
    $rows = fetchAll(
        "SELECT title, authors, journal, year, doi, external_link, category AS type, citations, file_path
         FROM publications WHERE status = 'published'
         ORDER BY year DESC, citations DESC LIMIT 50"
    );
    if (!empty($rows)) {
        $publications = array_map(function ($r) {
            return [
                'title'         => $r['title'],
                'authors'       => $r['authors'],
                'journal'       => $r['journal'] ?? '',
                'year'          => $r['year'],
                'doi'           => $r['doi'] ?? '',
                'external_link' => $r['external_link'] ?? '',
                'type'          => $r['type'] ?? 'Journal Article',
                'citations'     => (int)$r['citations'],
                'file_path'     => $r['file_path'] ?? '',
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
                        <li class="breadcrumb-item active" aria-current="page">Publications</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Publications</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Research publications from UAF faculty and researchers
                </p>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-8 bg-white border-b" aria-label="Statistics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl font-bold text-green-700">500+</div>
                    <p class="text-gray-600 text-sm">Total Publications</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl font-bold text-blue-700">250+</div>
                    <p class="text-gray-600 text-sm">Journal Articles</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl font-bold text-purple-700">150+</div>
                    <p class="text-gray-600 text-sm">Conference Papers</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl font-bold text-amber-700">2000+</div>
                    <p class="text-gray-600 text-sm">Total Citations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Publications List -->
    <section class="content-section bg-gray-50" aria-label="Publications">
        <div class="container mx-auto px-4">
            <!-- Filter -->
            <div class="flex flex-wrap gap-4 justify-center mb-8" id="pub-filters">
                <button class="pub-filter-btn px-6 py-2 bg-green-700 text-white rounded-full font-medium" data-filter="all">All</button>
                <button class="pub-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="journal article">Journal Articles</button>
                <button class="pub-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="conference paper">Conference Papers</button>
                <button class="pub-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="book">Books &amp; Chapters</button>
            </div>

            <!-- Publications -->
            <h2 style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">Publication List</h2>
            <div class="space-y-6">
                <?php foreach ($publications as $index => $pub): ?>
                <div class="publication-card" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 50; ?>" data-type="<?php echo htmlspecialchars(strtolower($pub['type'] ?? 'journal article')); ?>">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <?php
                                $typeLabel = $pub['type'] ?? 'Journal Article';
                                $typeBadge = [
                                    'Journal Article'  => 'bg-green-100 text-green-800',
                                    'Conference Paper' => 'bg-blue-100 text-blue-800',
                                    'Book'             => 'bg-purple-100 text-purple-800',
                                ][$typeLabel] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="<?php echo $typeBadge; ?> px-2 py-0.5 rounded text-xs font-semibold"><?php echo htmlspecialchars($typeLabel); ?></span>
                                <span class="text-gray-500 text-xs"><?php echo htmlspecialchars((string)$pub['year']); ?></span>
                            </div>
                            <h3 class="text-base font-bold text-gray-800 mb-1.5 font-poppins leading-snug"><?php echo htmlspecialchars($pub['title']); ?></h3>
                            <p class="text-gray-500 text-sm mb-1"><?php echo htmlspecialchars($pub['authors']); ?></p>
                            <p class="text-green-700 text-sm font-medium"><?php echo htmlspecialchars($pub['journal']); ?></p>
                            <?php if (!empty($pub['doi'])): ?>
                            <p class="text-gray-500 text-xs mt-1">DOI: <?php echo htmlspecialchars($pub['doi']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-col items-end gap-3 flex-shrink-0">
                            <span class="bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap">
                                <i class="fas fa-quote-right mr-1"></i><?php echo htmlspecialchars((string)$pub['citations']); ?> citations
                            </span>
                            <?php if (!empty($pub['file_path'])): ?>
                            <a href="../admin/public/storage/<?php echo htmlspecialchars($pub['file_path']); ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-red-500 transition font-medium">
                                <i class="fas fa-file-pdf text-xs"></i>Download PDF
                            </a>
                            <?php endif; ?>
                            <?php
                            $viewUrl = '';
                            if (!empty($pub['external_link'])) {
                                $viewUrl = $pub['external_link'];
                            } elseif (!empty($pub['doi'])) {
                                $viewUrl = 'https://doi.org/' . $pub['doi'];
                            }
                            ?>
                            <?php if ($viewUrl): ?>
                            <a href="<?php echo htmlspecialchars($viewUrl); ?>"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-600 transition font-medium">
                                <i class="fas fa-external-link-alt text-xs"></i>View Paper
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                <nav aria-label="Page navigation">
                    <div class="flex space-x-2">
                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition" disabled>Previous</button>
                        <button class="px-4 py-2 bg-green-700 text-white rounded-lg">1</button>
                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">2</button>
                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">3</button>
                        <button class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition">Next</button>
                    </div>
                </nav>
            </div>
        </div>
    </section>
</main>

<?php
$extra_js = '<script>
document.addEventListener("DOMContentLoaded", function() {
    var btns  = document.querySelectorAll(".pub-filter-btn");
    var cards = document.querySelectorAll(".publication-card");

    btns.forEach(function(btn) {
        btn.addEventListener("click", function() {
            btns.forEach(function(b) {
                b.classList.remove("bg-green-700","text-white");
                b.classList.add("bg-white","text-gray-700","border");
            });
            this.classList.add("bg-green-700","text-white");
            this.classList.remove("bg-white","text-gray-700","border");

            var f = this.dataset.filter;
            cards.forEach(function(card) {
                var t = card.dataset.type || "";
                var show = f === "all" || t.indexOf(f) !== -1;
                card.style.display = show ? "" : "none";
            });
        });
    });
});
</script>';
?>
<?php include '../includes/footer.php'; ?>
