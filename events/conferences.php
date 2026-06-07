<?php
$page_title = 'Conferences';
include '../includes/header.php';
include '../includes/navbar.php';

$fallback = [
    ['title' => 'ORIC Annual Research Forum 2025',          'date' => 'March 15-16, 2025',  'venue' => 'UAF Auditorium',              'theme' => 'Sustainable Agriculture for Food Security',  'participants' => '500+', 'status' => 'Registration Open', 'image' => '../assets/images/events/conference-1.jpg'],
    ['title' => 'International Conference on Biotechnology', 'date' => 'April 20-22, 2025',  'venue' => 'UAF Convention Center',       'theme' => 'Biotech Innovations for Climate Resilience', 'participants' => '300+', 'status' => 'Call for Papers',   'image' => '../assets/images/events/conference-2.jpg'],
    ['title' => 'National Conference on Water Resources',    'date' => 'May 10-11, 2025',    'venue' => 'Faculty of Agri. Engineering','theme' => 'Water Security in Pakistan',                 'participants' => '200+', 'status' => 'Coming Soon',       'image' => '../assets/images/events/conference-3.jpg'],
];
$statusMap = ['upcoming' => 'Coming Soon', 'ongoing' => 'Registration Open', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
$conferences = array_map(function (array $r) use ($statusMap): array {
    return [
        'title'        => $r['title'],
        'date'         => $r['date'] ? date('F j, Y', strtotime($r['date'])) : '',
        'venue'        => $r['venue'],
        'theme'        => $r['description'] ? substr($r['description'], 0, 80) : '',
        'participants' => $r['seats'] > 0 ? $r['seats'] . '+' : 'TBD',
        'status'       => $statusMap[strtolower($r['status'])] ?? ucfirst($r['status']),
        'image'        => $r['image'] ?? '',
    ];
}, getEventsByType('conference') ?: $fallback);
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
                        <li class="breadcrumb-item active" aria-current="page">Conferences</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Conferences</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Major research conferences hosted at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Conferences List -->
    <section class="content-section bg-gray-50" aria-label="Conferences">
        <div class="container mx-auto px-4">
            <?php
            $confImgPool = [
                '../assets/images/events/conference-1.jpg',
                '../assets/images/events/conference-2.jpg',
                '../assets/images/events/conference-3.jpg',
                '../assets/images/events/seminar-1.jpg',
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($conferences as $index => $conference): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <?php
                    $statusClass = [
                        'Registration Open' => 'bg-green-100 text-green-800',
                        'Call for Papers'   => 'bg-blue-100 text-blue-800',
                        'Coming Soon'       => 'bg-amber-100 text-amber-800',
                        'Completed'         => 'bg-gray-100 text-gray-700',
                        'Cancelled'         => 'bg-red-100 text-red-800',
                    ][$conference['status']] ?? 'bg-gray-100 text-gray-800';
                    $confImg = !empty($conference['image'])
                        ? (strpos($conference['image'], 'http') === 0 || strpos($conference['image'], '../') === 0 ? $conference['image'] : '../admin/public/storage/' . $conference['image'])
                        : $confImgPool[$index % count($confImgPool)];
                    ?>
                    <div class="h-40 overflow-hidden relative">
                        <img src="<?php echo htmlspecialchars($confImg); ?>" alt="<?php echo htmlspecialchars($conference['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute bottom-0 left-0 right-0 px-4 py-2 bg-gradient-to-t from-black/60 to-transparent">
                            <p class="text-white text-xs font-semibold"><i class="fas fa-users mr-1"></i><?php echo htmlspecialchars($conference['participants']); ?> Expected Attendees</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $statusClass; ?> whitespace-nowrap">
                                <?php echo htmlspecialchars($conference['status']); ?>
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($conference['title']); ?></h3>
                        <?php if (!empty($conference['theme'])): ?>
                        <p class="text-gray-600 text-sm mb-3 leading-relaxed"><?php echo htmlspecialchars($conference['theme']); ?></p>
                        <?php endif; ?>
                        <div class="space-y-1.5 text-sm text-gray-600 mb-5">
                            <p><i class="fas fa-calendar mr-2 text-green-600"></i><?php echo htmlspecialchars($conference['date']); ?></p>
                            <p><i class="fas fa-map-marker-alt mr-2 text-red-600"></i><?php echo htmlspecialchars($conference['venue']); ?></p>
                        </div>
                        <?php
                        $subject = urlencode('Conference Inquiry: ' . $conference['title']);
                        $btnClass = $conference['status'] === 'Registration Open'
                            ? 'bg-green-700 hover:bg-green-600'
                            : ($conference['status'] === 'Call for Papers' ? 'bg-blue-700 hover:bg-blue-600' : 'bg-gray-600 hover:bg-gray-700');
                        $btnLabel = $conference['status'] === 'Registration Open' ? 'Register Now'
                            : ($conference['status'] === 'Call for Papers' ? 'Submit Paper' : 'Learn More');
                        ?>
                        <a href="../contact.php?subject=<?php echo $subject; ?>" class="block w-full <?php echo $btnClass; ?> text-white py-2.5 rounded-lg text-center transition font-medium">
                            <?php echo $btnLabel; ?>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
