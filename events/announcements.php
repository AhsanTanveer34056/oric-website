<?php
$page_title = 'Announcements';
include '../includes/header.php';
include '../includes/navbar.php';

$fallback = [
    ['title' => 'UAF Research & Commercialization Policy 2025', 'date' => '2025-01-20', 'category' => 'Policy',      'excerpt' => 'The new draft policy is now available for feedback. Key updates include IP rights, revenue sharing (70:30), and streamlined approval processes.', 'deadline' => '2025-03-30'],
    ['title' => 'HEC NRPU Grant Deadline Extended',             'date' => '2025-02-15', 'category' => 'Funding',     'excerpt' => 'The deadline for HEC NRPU grant applications has been extended to March 30, 2025. Interested researchers are encouraged to apply.',            'deadline' => '2025-03-30'],
    ['title' => 'New Research Equipment Available',             'date' => '2025-02-10', 'category' => 'Facility',    'excerpt' => 'New state-of-the-art equipment has been installed at the Center for Biotechnology. Training sessions will be conducted next week.',               'deadline' => null],
    ['title' => 'Student Innovation Challenge 2025',            'date' => '2025-02-05', 'category' => 'Competition', 'excerpt' => 'Annual competition for students to showcase innovative projects with cash prizes and incubation support. Registration now open.',                'deadline' => '2025-04-15'],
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
            <div class="space-y-6 max-w-4xl mx-auto">
                <?php foreach ($announcements as $index => $announcement): ?>
                <div class="bg-white rounded-xl shadow-md p-6" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-3">
                        <div>
                            <?php 
                            $categoryColors = [
                                'Policy' => 'bg-amber-100 text-amber-800',
                                'Funding' => 'bg-green-100 text-green-800',
                                'Facility' => 'bg-blue-100 text-blue-800',
                                'Competition' => 'bg-purple-100 text-purple-800'
                            ][$announcement['category']] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $categoryColors; ?>">
                                <?php echo htmlspecialchars($announcement['category']); ?>
                            </span>
                            <span class="text-gray-500 text-sm ml-3">
                                <i class="fas fa-calendar mr-1"></i><?php echo date('F d, Y', strtotime($announcement['date'])); ?>
                            </span>
                        </div>
                        <?php if ($announcement['deadline']): ?>
                        <span class="text-red-600 text-sm font-medium">
                            <i class="fas fa-clock mr-1"></i>Deadline: <?php echo date('M d, Y', strtotime($announcement['deadline'])); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($announcement['excerpt']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
