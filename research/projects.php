<?php
$page_title = 'Research Projects';
include '../includes/header.php';
include '../includes/navbar.php';

$projects = [
    ['title' => 'Climate-Smart Agriculture for Punjab', 'pi' => 'Dr. Aslam Khan', 'faculty' => 'Faculty of Agriculture', 'funding' => 'HEC - NRPU', 'budget' => '25.5 Million PKR', 'duration' => '2023-2026', 'status' => 'Active', 'description' => 'Developing climate-resilient crop varieties and sustainable farming practices for Punjab region.'],
    ['title' => 'AI-Based Crop Disease Detection', 'pi' => 'Dr. Nadia Hassan', 'faculty' => 'Faculty of CS & IT', 'funding' => 'PSF', 'budget' => '12.8 Million PKR', 'duration' => '2024-2026', 'status' => 'Active', 'description' => 'Machine learning algorithms for early detection of crop diseases using image processing.'],
    ['title' => 'Water-Efficient Irrigation Systems', 'pi' => 'Dr. Tariq Mehmood', 'faculty' => 'Faculty of Agri. Engineering', 'funding' => 'International - USDA', 'budget' => '45.0 Million PKR', 'duration' => '2023-2027', 'status' => 'Active', 'description' => 'Smart irrigation systems to reduce water consumption in agriculture by 40%.'],
    ['title' => 'Livestock Disease Management', 'pi' => 'Dr. Saima Akram', 'faculty' => 'Faculty of Veterinary Sciences', 'funding' => 'HEC - TDF', 'budget' => '18.2 Million PKR', 'duration' => '2024-2026', 'status' => 'Active', 'description' => 'Developing vaccines and treatment protocols for common livestock diseases.'],
    ['title' => 'Sustainable Pest Management', 'pi' => 'Dr. Imran Qureshi', 'faculty' => 'Faculty of Sciences', 'funding' => 'Industry - Engro', 'budget' => '8.5 Million PKR', 'duration' => '2024-2025', 'status' => 'Active', 'description' => 'Biological pest control methods to reduce chemical pesticide usage.'],
    ['title' => 'Rural Development Studies', 'pi' => 'Dr. Rabia Aslam', 'faculty' => 'Faculty of Social Sciences', 'funding' => 'HEC - NRPU', 'budget' => '6.0 Million PKR', 'duration' => '2023-2025', 'status' => 'Active', 'description' => 'Socio-economic impact assessment of agricultural interventions in rural Punjab.'],
];
$stats = ['active' => 0, 'completed' => 0, 'pending' => 0, 'total' => 0];
try {
    $sr = fetchOne("SELECT
        SUM(status='active') AS active,
        SUM(status='completed') AS completed,
        SUM(status='pending') AS pending,
        COUNT(*) AS total
        FROM research_projects");
    if ($sr) {
        $stats = ['active'=>(int)$sr['active'],'completed'=>(int)$sr['completed'],'pending'=>(int)$sr['pending'],'total'=>(int)$sr['total']];
    }
} catch (Exception $e) {}

try {
    $rows = fetchAll(
        "SELECT title, pi_name AS pi, faculty, funding_source AS funding,
                CONCAT(FORMAT(budget / 1000000, 1), ' Million PKR') AS budget,
                CONCAT(YEAR(start_date), '-', YEAR(end_date)) AS duration,
                status, description
         FROM research_projects
         ORDER BY status ASC, start_date DESC LIMIT 50"
    );
    if (!empty($rows)) {
        $projects = array_map(function ($r) {
            return [
                'title'       => $r['title'],
                'pi'          => $r['pi'] ?? '',
                'faculty'     => $r['faculty'] ?? '',
                'funding'     => $r['funding'] ?? '',
                'budget'      => $r['budget'] ?? '',
                'duration'    => $r['duration'] ?? '',
                'status'      => ucfirst($r['status']),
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
                        <li class="breadcrumb-item active" aria-current="page">Research Projects</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Research Projects</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Explore ongoing and completed research projects at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-8 bg-white border-b" aria-label="Statistics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl font-bold text-green-700"><?php echo $stats['active'] ?: '45'; ?>+</div>
                    <p class="text-gray-600 text-sm">Active Projects</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl font-bold text-blue-700"><?php echo $stats['completed'] ?: '120'; ?>+</div>
                    <p class="text-gray-600 text-sm">Completed Projects</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl font-bold text-purple-700"><?php echo $stats['total'] ?: '165'; ?>+</div>
                    <p class="text-gray-600 text-sm">Total Projects</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl font-bold text-amber-700"><?php echo $stats['pending'] ?: '0'; ?></div>
                    <p class="text-gray-600 text-sm">Pending Review</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Filter -->
    <section class="py-8 bg-gray-50" aria-label="Filter">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap gap-4 justify-center" id="project-filters">
                <button class="filter-btn px-6 py-2 bg-green-700 text-white rounded-full font-medium hover:bg-green-600 transition" data-filter="all">All Projects</button>
                <button class="filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="active">Active</button>
                <button class="filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="completed">Completed</button>
                <button class="filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="hec">HEC Funded</button>
                <button class="filter-btn px-6 py-2 bg-white text-gray-700 rounded-full font-medium hover:bg-green-50 transition border" data-filter="international">International</button>
            </div>
        </div>
    </section>

    <!-- Projects Grid -->
    <section class="content-section bg-gray-50" aria-label="Projects">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($projects as $index => $project): ?>
                <?php
                $projectGradient = [
                    'Active'    => 'from-green-700 to-green-600',
                    'Completed' => 'from-blue-700 to-blue-600',
                    'Pending'   => 'from-amber-600 to-amber-500',
                ][$project['status']] ?? 'from-gray-600 to-gray-500';
                $projectIcon = [
                    'Active'    => 'fa-flask',
                    'Completed' => 'fa-check-circle',
                    'Pending'   => 'fa-clock',
                ][$project['status']] ?? 'fa-flask';
                ?>
                <div class="project-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition flex flex-col" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>" data-status="<?php echo htmlspecialchars(strtolower($project['status'])); ?>" data-funding="<?php echo htmlspecialchars(strtolower($project['funding'])); ?>">
                    <div class="h-28 bg-gradient-to-r <?php echo $projectGradient; ?> flex flex-col items-center justify-center">
                        <i class="fas <?php echo $projectIcon; ?> text-white/70 text-3xl mb-2"></i>
                        <p class="text-white/90 text-xs font-semibold tracking-wide uppercase"><?php echo htmlspecialchars($project['funding']); ?></p>
                    </div>
                    <div class="p-6 flex-1">
                        <div class="flex items-center justify-between mb-4">
                            <?php
                            $projectStatusClass = [
                                'Active'    => 'bg-green-100 text-green-800',
                                'Completed' => 'bg-blue-100 text-blue-800',
                                'Pending'   => 'bg-amber-100 text-amber-800',
                            ][$project['status']] ?? 'bg-gray-100 text-gray-700';
                            ?>
                            <span class="<?php echo $projectStatusClass; ?> px-3 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($project['status']); ?></span>
                            <span class="text-gray-500 text-sm"><i class="fas fa-calendar mr-1"></i><?php echo htmlspecialchars($project['duration']); ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed"><?php echo htmlspecialchars($project['description']); ?></p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-user w-5 text-green-600 flex-shrink-0"></i>
                                <span><strong>PI:</strong> <?php echo htmlspecialchars($project['pi']); ?></span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-university w-5 text-blue-600 flex-shrink-0"></i>
                                <span><?php echo htmlspecialchars($project['faculty']); ?></span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-hand-holding-usd w-5 text-purple-600 flex-shrink-0"></i>
                                <span><?php echo htmlspecialchars($project['funding']); ?></span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-money-bill w-5 text-amber-600 flex-shrink-0"></i>
                                <span><strong>Budget:</strong> <?php echo htmlspecialchars($project['budget']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 pb-6 pt-4 border-t border-gray-100">
                        <a href="<?php echo htmlspecialchars('../contact.php?subject=' . urlencode('Project Inquiry: ' . $project['title'])); ?>"
                           class="block w-full bg-green-700 text-white py-2.5 rounded-lg text-center hover:bg-green-600 transition font-medium text-sm">
                            <i class="fas fa-info-circle mr-2"></i>Request Details
                        </a>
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
    var btns  = document.querySelectorAll(".filter-btn");
    var cards = document.querySelectorAll(".project-card");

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
                var s = card.dataset.status;
                var fd = card.dataset.funding;
                var show = f === "all"
                    || (f === "active"        && s === "active")
                    || (f === "completed"     && s === "completed")
                    || (f === "hec"           && fd.indexOf("hec") !== -1)
                    || (f === "international" && (fd.indexOf("international") !== -1 || fd.indexOf("usda") !== -1 || fd.indexOf("world bank") !== -1));
                card.style.display = show ? "" : "none";
            });
        });
    });
});
</script>';
?>
<?php include '../includes/footer.php'; ?>
