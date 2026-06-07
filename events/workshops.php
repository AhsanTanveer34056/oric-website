<?php
$page_title = 'Workshops';
include '../includes/header.php';
include '../includes/navbar.php';

$fallback = [
    ['title' => 'Grant Writing Masterclass',    'date' => '2025-02-28', 'time' => '10:00 AM - 2:00 PM', 'venue' => 'ORIC Seminar Hall',   'instructor' => 'Dr. Sarah Ahmad',   'seats' => 50, 'registered' => 35, 'status' => 'Open',        'image' => '../assets/images/events/workshop-1.jpg'],
    ['title' => 'Research Ethics Training',     'date' => '2025-03-10', 'time' => '9:00 AM - 12:00 PM', 'venue' => 'Conference Room A',   'instructor' => 'Dr. Kamran Hussain', 'seats' => 30, 'registered' => 28, 'status' => 'Almost Full', 'image' => '../assets/images/events/workshop-2.jpg'],
    ['title' => 'Patent Filing Workshop',       'date' => '2025-03-20', 'time' => '2:00 PM - 5:00 PM',  'venue' => 'ORIC Meeting Room',   'instructor' => 'Mr. Usman Farooq',  'seats' => 25, 'registered' => 10, 'status' => 'Open',        'image' => '../assets/images/events/workshop-3.jpg'],
    ['title' => 'Statistical Analysis with R',  'date' => '2025-04-05', 'time' => '10:00 AM - 4:00 PM', 'venue' => 'Computer Lab 2',      'instructor' => 'Dr. Imran Qureshi', 'seats' => 40, 'registered' => 0,  'status' => 'Upcoming',   'image' => '../assets/images/events/workshop-4.jpg'],
];
$workshops = getEventsByType('workshop') ?: $fallback;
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
                        <li class="breadcrumb-item active" aria-current="page">Workshops</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Workshops</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Capacity building programs for researchers
                </p>
            </div>
        </div>
    </section>

    <!-- Workshops List -->
    <section class="content-section bg-gray-50" aria-label="Workshops">
        <div class="container mx-auto px-4">
            <?php
            $wsImgPool = [
                '../assets/images/events/workshop-1.jpg',
                '../assets/images/events/workshop-2.jpg',
                '../assets/images/events/workshop-3.jpg',
                '../assets/images/events/workshop-4.jpg',
            ];
            ?>
            <h2 style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">Workshop List</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <?php foreach ($workshops as $index => $workshop): ?>
                <?php
                $wsImg = !empty($workshop['image'])
                    ? (strpos($workshop['image'], 'http') === 0 || strpos($workshop['image'], '../') === 0 ? $workshop['image'] : '../admin/public/storage/' . $workshop['image'])
                    : $wsImgPool[$index % count($wsImgPool)];
                ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="h-40 overflow-hidden relative">
                        <img src="<?php echo htmlspecialchars($wsImg); ?>" alt="<?php echo htmlspecialchars($workshop['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                        <div class="absolute bottom-0 left-0 right-0 px-4 py-2 bg-gradient-to-t from-black/60 to-transparent">
                            <p class="text-white text-xs font-semibold truncate"><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($workshop['venue']); ?></p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <?php
                            $statusClass = [
                                'Open'        => 'bg-green-100 text-green-800',
                                'Almost Full' => 'bg-amber-100 text-amber-800',
                                'Upcoming'    => 'bg-blue-100 text-blue-800',
                                'Closed'      => 'bg-gray-100 text-gray-800',
                            ][$workshop['status']] ?? 'bg-gray-100 text-gray-800';
                            $pct = $workshop['seats'] > 0 ? min(100, (int)round($workshop['registered'] / $workshop['seats'] * 100)) : 0;
                            $barColor = $pct >= 100 ? 'bg-red-500' : ($pct >= 80 ? 'bg-amber-500' : 'bg-green-500');
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($workshop['status']); ?>
                            </span>
                            <span class="text-gray-500 text-sm font-medium">
                                <i class="fas fa-users mr-1"></i><?php echo $workshop['registered']; ?> / <?php echo $workshop['seats']; ?> seats
                            </span>
                        </div>

                        <!-- Capacity progress bar -->
                        <?php if ($workshop['seats'] > 0): ?>
                        <div class="mb-4">
                            <div class="capacity-bar">
                                <div class="capacity-bar-fill <?php echo $barColor; ?>" style="width: <?php echo $pct; ?>%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?php echo $pct; ?>% capacity filled</p>
                        </div>
                        <?php endif; ?>

                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins"><?php echo htmlspecialchars($workshop['title']); ?></h3>
                        <div class="space-y-2 text-sm text-gray-600 mb-5">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar w-4 text-green-600"></i>
                                <span><?php echo htmlspecialchars(date('F d, Y', strtotime($workshop['date']))); ?></span>
                            </div>
                            <?php if (!empty($workshop['time'])): ?>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock w-4 text-blue-600"></i>
                                <span><?php echo htmlspecialchars($workshop['time']); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-map-marker-alt w-4 text-red-600"></i>
                                <span><?php echo htmlspecialchars($workshop['venue']); ?></span>
                            </div>
                            <?php if (!empty($workshop['instructor'])): ?>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-user w-4 text-purple-600"></i>
                                <span><?php echo htmlspecialchars($workshop['instructor']); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php
                        $subject = urlencode('Workshop Registration: ' . $workshop['title']);
                        $registerUrl = '../contact.php?subject=' . $subject;
                        ?>
                        <?php if ($workshop['status'] === 'Open' || $workshop['status'] === 'Almost Full'): ?>
                        <a href="<?php echo $registerUrl; ?>"
                           class="block w-full bg-green-700 text-white py-2.5 rounded-lg text-center hover:bg-green-600 transition font-medium">
                            <i class="fas fa-user-plus mr-2"></i>Register Now
                        </a>
                        <?php elseif ($workshop['status'] === 'Upcoming'): ?>
                        <a href="<?php echo $registerUrl; ?>"
                           class="block w-full bg-blue-600 text-white py-2.5 rounded-lg text-center hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-bell mr-2"></i>Notify Me When Open
                        </a>
                        <?php else: ?>
                        <button disabled class="block w-full bg-gray-200 text-gray-400 py-2.5 rounded-lg cursor-not-allowed font-medium">
                            Registration Closed
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
