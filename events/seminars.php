<?php
$page_title = 'Seminars';
include '../includes/header.php';
include '../includes/navbar.php';

$fallback = [
    ['title' => 'Climate Change and Agriculture: Challenges and Opportunities', 'speaker' => 'Dr. John Smith, Cornell University', 'date' => '2025-03-05', 'time' => '11:00 AM - 12:30 PM', 'venue' => 'UAF Auditorium',    'type' => 'International', 'image' => '../assets/images/events/seminar-1.jpg'],
    ['title' => 'Advances in Plant Biotechnology',                              'speaker' => 'Dr. Ayesha Khan, NIBGE',            'date' => '2025-03-12', 'time' => '2:00 PM - 3:30 PM',   'venue' => 'ORIC Seminar Hall', 'type' => 'National',       'image' => '../assets/images/events/seminar-2.jpg'],
    ['title' => 'Research Funding Opportunities in 2025',                       'speaker' => 'Dr. Muhammad Ali, HEC',             'date' => '2025-03-18', 'time' => '10:00 AM - 11:30 AM', 'venue' => 'Conference Room B', 'type' => 'National',       'image' => '../assets/images/events/seminar-3.jpg'],
];
$seminars = getEventsByType('seminar') ?: $fallback;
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
                        <li class="breadcrumb-item active" aria-current="page">Seminars</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Seminars</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Knowledge sharing sessions with experts
                </p>
            </div>
        </div>
    </section>

    <!-- Seminars List -->
    <section class="content-section bg-gray-50" aria-label="Seminars">
        <div class="container mx-auto px-4">
            <?php
            $semImgPool = [
                '../assets/images/events/seminar-1.jpg',
                '../assets/images/events/seminar-2.jpg',
                '../assets/images/events/seminar-3.jpg',
                '../assets/images/events/conference-1.jpg',
            ];
            ?>
            <div class="space-y-6 max-w-4xl mx-auto">
                <?php foreach ($seminars as $index => $seminar):
                $typeClass = [
                    'International' => 'bg-purple-100 text-purple-800',
                    'National'      => 'bg-green-100 text-green-800',
                ][$seminar['type']] ?? 'bg-blue-100 text-blue-800';
                $semImg = !empty($seminar['image'])
                    ? (strpos($seminar['image'], 'http') === 0 || strpos($seminar['image'], '../') === 0 ? $seminar['image'] : '../admin/public/storage/' . $seminar['image'])
                    : $semImgPool[$index % count($semImgPool)];
                ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="h-40 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($semImg); ?>" alt="<?php echo htmlspecialchars($seminar['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    </div>
                    <div class="p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="<?php echo $typeClass; ?> px-3 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($seminar['type']); ?></span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($seminar['title']); ?></h3>
                                <?php if (!empty($seminar['speaker'])): ?>
                                <p class="text-gray-600 mb-3"><i class="fas fa-user mr-2 text-green-600"></i><?php echo htmlspecialchars($seminar['speaker']); ?></p>
                                <?php endif; ?>
                                <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                    <span><i class="fas fa-calendar mr-1"></i><?php echo date('F d, Y', strtotime($seminar['date'])); ?></span>
                                    <?php if (!empty($seminar['time'])): ?><span><i class="fas fa-clock mr-1"></i><?php echo htmlspecialchars($seminar['time']); ?></span><?php endif; ?>
                                    <span><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($seminar['venue']); ?></span>
                                </div>
                            </div>
                            <a href="../contact.php?subject=<?php echo urlencode('Seminar Registration: ' . $seminar['title']); ?>"
                               class="flex-shrink-0 bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition font-medium">
                                <i class="fas fa-user-plus mr-2"></i>Register
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
