<?php
$page_title = 'Patents';
include '../includes/header.php';
include '../includes/navbar.php';

$patents = [
    [
        'title' => 'Smart Irrigation Control System',
        'inventors' => 'Dr. Tariq Mehmood, Dr. Aslam Khan',
        'patent_no' => 'PK-123456',
        'filing_date' => '2024-01-15',
        'status' => 'Granted',
        'country' => 'Pakistan',
        'technology' => 'Agricultural Engineering'
    ],
    [
        'title' => 'AI-Based Plant Disease Detection Method',
        'inventors' => 'Dr. Nadia Hassan, Dr. Imran Qureshi',
        'patent_no' => 'PK-123457',
        'filing_date' => '2023-08-20',
        'status' => 'Published',
        'country' => 'Pakistan',
        'technology' => 'Computer Vision & AI'
    ],
    [
        'title' => 'Novel Biopesticide Formulation',
        'inventors' => 'Dr. Sarah Ahmad, Dr. Fatima Zahra',
        'patent_no' => 'PK-123458',
        'filing_date' => '2023-05-10',
        'status' => 'Under Examination',
        'country' => 'Pakistan',
        'technology' => 'Biotechnology'
    ],
    [
        'title' => 'Drought-Resistant Wheat Variety UAF-2024',
        'inventors' => 'Dr. Aslam Khan, Dr. Kamran Hussain',
        'patent_no' => 'PK-123459',
        'filing_date' => '2024-03-05',
        'status' => 'Filed',
        'country' => 'Pakistan',
        'technology' => 'Plant Breeding'
    ],
    [
        'title' => 'Livestock Feed Supplement for Heat Stress',
        'inventors' => 'Dr. Saima Akram, Dr. Rabia Aslam',
        'patent_no' => 'PK-123460',
        'filing_date' => '2023-11-12',
        'status' => 'Granted',
        'country' => 'Pakistan',
        'technology' => 'Animal Nutrition'
    ],
];
$pStats = ['total'=>0,'granted'=>0,'published'=>0,'examination'=>0];
try {
    $ps = fetchOne("SELECT COUNT(*) AS total,
        SUM(patent_status='Granted') AS granted,
        SUM(patent_status='Published') AS published,
        SUM(patent_status='Under Examination') AS examination
        FROM patents");
    if ($ps) $pStats = ['total'=>(int)$ps['total'],'granted'=>(int)$ps['granted'],'published'=>(int)$ps['published'],'examination'=>(int)$ps['examination']];
} catch (Exception $e) {}

try {
    $rows = fetchAll(
        "SELECT title, inventors, patent_no, filing_date, patent_status AS status, technology
         FROM patents
         ORDER BY filing_date DESC LIMIT 50"
    );
    if (!empty($rows)) {
        $patents = array_map(function ($r) {
            return [
                'title'       => $r['title'],
                'inventors'   => $r['inventors'] ?? '',
                'patent_no'   => $r['patent_no'] ?? '',
                'filing_date' => $r['filing_date'] ?? '',
                'status'      => $r['status'] ?? 'Filed',
                'country'     => 'Pakistan',
                'technology'  => $r['technology'] ?? '',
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
                        <li class="breadcrumb-item active" aria-current="page">Patents</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Patents</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Intellectual property generated at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-8 bg-white border-b" aria-label="Statistics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl font-bold text-green-700"><?php echo $pStats['total'] ?: '50'; ?>+</div>
                    <p class="text-gray-600 text-sm">Total Patents</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl font-bold text-blue-700"><?php echo $pStats['granted'] ?: '20'; ?></div>
                    <p class="text-gray-600 text-sm">Granted</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl font-bold text-purple-700"><?php echo $pStats['published'] ?: '15'; ?></div>
                    <p class="text-gray-600 text-sm">Published</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl font-bold text-amber-700"><?php echo $pStats['examination'] ?: '15'; ?></div>
                    <p class="text-gray-600 text-sm">Under Examination</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Patents Table -->
    <section class="content-section bg-gray-50" aria-label="Patents">
        <div class="container mx-auto px-4">
            <!-- Filter -->
            <div class="flex flex-wrap gap-4 justify-center mb-8" id="patent-filters">
                <button class="patent-filter-btn px-6 py-2 bg-green-700 text-white rounded-full font-medium" data-filter="all">All Patents</button>
                <button class="patent-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="granted">Granted</button>
                <button class="patent-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="published">Published</button>
                <button class="patent-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="filed">Filed</button>
                <button class="patent-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="under examination">Under Examination</button>
                <button class="patent-filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="commercialized">Commercialized</button>
            </div>

            <!-- Patents Table -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patent Title</th>
                                <th>Inventors</th>
                                <th>Patent No.</th>
                                <th>Filing Date</th>
                                <th>Status</th>
                                <th>Technology</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patents as $patent): ?>
                            <tr class="patent-row" data-status="<?php echo htmlspecialchars(strtolower($patent['status'])); ?>">
                                <td class="font-medium text-gray-800"><?php echo htmlspecialchars($patent['title']); ?></td>
                                <td><?php echo htmlspecialchars($patent['inventors']); ?></td>
                                <td><?php echo htmlspecialchars($patent['patent_no']); ?></td>
                                <td><?php echo htmlspecialchars(date('M d, Y', strtotime($patent['filing_date']))); ?></td>
                                <td>
                                    <?php
                                    $statusClass = [
                                        'Granted'          => 'bg-green-100 text-green-800',
                                        'Commercialized'   => 'bg-emerald-100 text-emerald-800',
                                        'Published'        => 'bg-blue-100 text-blue-800',
                                        'Under Examination'=> 'bg-amber-100 text-amber-800',
                                        'Filed'            => 'bg-gray-100 text-gray-800',
                                    ][$patent['status']] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($patent['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($patent['technology']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center mt-12" data-aos="fade-up">
                <p class="text-gray-600 mb-4">Have an invention to patent? Contact our IP management team.</p>
                <a href="../innovation/ip-management.php" class="inline-flex items-center bg-green-700 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-600 transition btn-hover">
                    <i class="fas fa-lightbulb mr-2"></i>Learn About IP Management
                </a>
            </div>
        </div>
    </section>
</main>

<?php
$extra_js = '<script>
document.addEventListener("DOMContentLoaded", function() {
    var btns = document.querySelectorAll(".patent-filter-btn");
    var rows = document.querySelectorAll(".patent-row");

    btns.forEach(function(btn) {
        btn.addEventListener("click", function() {
            btns.forEach(function(b) {
                b.classList.remove("bg-green-700", "text-white");
                b.classList.add("bg-white", "text-gray-700", "border");
            });
            this.classList.add("bg-green-700", "text-white");
            this.classList.remove("bg-white", "text-gray-700", "border");

            var f = this.dataset.filter;
            rows.forEach(function(row) {
                var s = row.dataset.status || "";
                var show = f === "all" || s.indexOf(f) !== -1;
                row.style.display = show ? "" : "none";
            });
        });
    });
});
</script>';
?>
<?php include '../includes/footer.php'; ?>
