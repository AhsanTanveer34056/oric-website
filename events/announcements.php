<?php
$page_title = 'Announcements';
include '../includes/header.php';
include '../includes/navbar.php';

$fallback = [
    ['title' => 'UAF Research & Commercialization Policy 2025', 'date' => '2025-01-20', 'category' => 'Announcement', 'excerpt' => 'The new draft policy is now available for feedback. Key updates include IP rights, revenue sharing (70:30), and streamlined approval processes.', 'deadline' => '2025-03-30',  'image' => null, 'featured' => false],
    ['title' => 'HEC NRPU Grant Deadline Extended',             'date' => '2025-02-15', 'category' => 'News',         'excerpt' => 'The deadline for HEC NRPU grant applications has been extended to March 30, 2025. Interested researchers are encouraged to apply.',            'deadline' => '2025-03-30',  'image' => null, 'featured' => false],
    ['title' => 'New Research Equipment Available',             'date' => '2025-02-10', 'category' => 'News',         'excerpt' => 'New state-of-the-art equipment has been installed at the Center for Biotechnology. Training sessions will be conducted next week.',               'deadline' => null,          'image' => null, 'featured' => false],
    ['title' => 'Student Innovation Challenge 2025',            'date' => '2025-02-05', 'category' => 'Event',        'excerpt' => 'Annual competition for students to showcase innovative projects with cash prizes and incubation support. Registration now open.',                'deadline' => '2025-04-15',  'image' => null, 'featured' => false],
];
$announcements = getAnnouncements() ?: $fallback;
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
                        <li class="breadcrumb-item active" aria-current="page">Announcements</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Announcements</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Latest news and updates from ORIC
                </p>
            </div>
        </div>
    </section>

    <!-- Announcements List -->
    <section class="content-section bg-gray-50" aria-label="Announcements">
        <div class="container mx-auto px-4">

            <!-- Type filter tabs -->
            <div class="max-w-4xl mx-auto mb-8 flex flex-wrap gap-2" role="tablist" aria-label="Filter by type">
                <?php
                $tabs = ['all' => 'All', 'news' => 'News', 'announcement' => 'Announcement', 'event' => 'Event'];
                $tabColors = [
                    'all'          => 'bg-green-700 text-white',
                    'news'         => 'bg-blue-100 text-blue-800',
                    'announcement' => 'bg-amber-100 text-amber-800',
                    'event'        => 'bg-purple-100 text-purple-800',
                ];
                foreach ($tabs as $val => $label):
                ?>
                <button
                    role="tab"
                    data-filter="<?php echo $val; ?>"
                    class="filter-tab px-5 py-2 rounded-full text-sm font-semibold transition <?php echo $val === 'all' ? 'active ' . $tabColors['all'] : 'bg-white border border-gray-200 text-gray-600 hover:border-green-400'; ?>"
                    aria-selected="<?php echo $val === 'all' ? 'true' : 'false'; ?>">
                    <?php echo $label; ?>
                </button>
                <?php endforeach; ?>
            </div>

            <div id="announcements-list" class="space-y-6 max-w-4xl mx-auto">
                <?php foreach ($announcements as $index => $announcement): ?>
                <?php $typeKey = strtolower($announcement['category']); ?>
                <div class="announcement-card bg-white rounded-xl shadow-md p-6<?php echo !empty($announcement['featured']) ? ' ring-2 ring-green-500' : ''; ?>"
                     data-type="<?php echo htmlspecialchars($typeKey); ?>"
                     data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <?php if (!empty($announcement['image'])): ?>
                    <img src="../admin/public/storage/<?php echo htmlspecialchars($announcement['image']); ?>"
                         alt="<?php echo htmlspecialchars($announcement['title']); ?>"
                         class="w-full h-48 object-cover rounded-lg mb-4">
                    <?php endif; ?>
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <?php
                            $categoryColors = [
                                'News'         => 'bg-blue-100 text-blue-800',
                                'Announcement' => 'bg-amber-100 text-amber-800',
                                'Event'        => 'bg-purple-100 text-purple-800',
                                'Policy'       => 'bg-amber-100 text-amber-800',
                                'Funding'      => 'bg-green-100 text-green-800',
                                'Facility'     => 'bg-blue-100 text-blue-800',
                                'Competition'  => 'bg-purple-100 text-purple-800',
                            ][$announcement['category']] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $categoryColors; ?>">
                                <?php echo htmlspecialchars($announcement['category']); ?>
                            </span>
                            <?php if (!empty($announcement['featured'])): ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-700 text-white">
                                <i class="fas fa-star mr-1"></i>Featured
                            </span>
                            <?php endif; ?>
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-calendar mr-1"></i><?php echo date('F d, Y', strtotime($announcement['date'])); ?>
                            </span>
                        </div>
                        <?php if (!empty($announcement['deadline'])): ?>
                        <span class="text-red-600 text-sm font-medium">
                            <i class="fas fa-clock mr-1"></i>Deadline: <?php echo date('M d, Y', strtotime($announcement['deadline'])); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($announcement['excerpt']); ?></p>
                </div>
                <?php endforeach; ?>
                <div id="no-results" class="hidden text-center py-16 text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-3 block"></i>
                    <p class="text-lg">No items found for this filter.</p>
                </div>
            </div><!-- #announcements-list -->

        </div>
    </section>
</main>

<script>
(function () {
    const tabs  = document.querySelectorAll('.filter-tab');
    const cards = document.querySelectorAll('.announcement-card');
    const activeBase   = 'bg-green-700 text-white';
    const inactiveBase = 'bg-white border border-gray-200 text-gray-600 hover:border-green-400';
    const typeActive   = { news: 'bg-blue-100 text-blue-800', announcement: 'bg-amber-100 text-amber-800', event: 'bg-purple-100 text-purple-800' };

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const filter = tab.dataset.filter;

            tabs.forEach(function (t) {
                const key = t.dataset.filter;
                t.className = 'filter-tab px-5 py-2 rounded-full text-sm font-semibold transition ' +
                    (t === tab ? (key === 'all' ? activeBase : typeActive[key] || activeBase) : inactiveBase);
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });

            let visible = 0;
            cards.forEach(function (card) {
                const match = filter === 'all' || card.dataset.type === filter;
                card.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            const empty = document.getElementById('no-results');
            if (empty) empty.style.display = visible === 0 ? '' : 'none';
        });
    });
})();
</script>

<?php include '../includes/footer.php'; ?>
