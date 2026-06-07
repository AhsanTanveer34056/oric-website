<?php
$page_title = 'Home';
$no_cache = true; // page contains CSRF-protected forms
include 'includes/header.php';
include 'includes/navbar.php';

// Get data for homepage
$deadlines = getUpcomingDeadlines();
$stats = getStatistics();
$events = getUpcomingEvents();
$stories = getSuccessStories();

// Site settings for dynamic content
$directorName   = getSetting('contact_director_name', '');
$directorEmail  = getSetting('contact_director_email', 'director.oric@uaf.edu.pk');
$contactEmail   = getSetting('contact_email', 'oric@uaf.edu.pk');
$contactPhone   = getSetting('contact_phone', '+92-41-9200161');
?>

<main id="main-content">
    <!-- Hero Section -->
    <section id="home" class="hero-bg pt-32 pb-20 text-white relative" aria-label="Hero Section"
             style="background-image: linear-gradient(135deg, rgba(21,128,61,0.92) 0%, rgba(20,83,45,0.95) 100%), url('assets/images/hero-bg.webp'); background-size: cover; background-position: center;">
        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0" data-aos="fade-right">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins">Office of Research, Innovation & Commercialization
                    </h1>
                    <p class="text-xl mb-8 max-w-lg text-green-100">Promoting research excellence, fostering innovation, and
                        facilitating commercialization at the University of Agriculture, Faisalabad.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="funding/hec-grants.php" class="bg-accent-500 text-green-900 font-bold px-6 py-3 rounded-lg hover:bg-accent-400 transition transform hover:-translate-y-1 focus-visible shadow-lg btn-hover inline-block text-center">
                            <i class="fas fa-search-dollar mr-2"></i>
                            Find Funding Opportunities
                        </a>
                        <a href="resources/proposal-toolkit.php" class="bg-transparent border-2 border-white text-white font-bold px-6 py-3 rounded-lg hover:bg-white hover:text-green-800 transition focus-visible btn-hover inline-block text-center">
                            <i class="fas fa-file-alt mr-2"></i>
                            Submit Research Proposal
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2" data-aos="fade-left">
                    <div class="bg-white rounded-xl p-6 shadow-2xl text-gray-800">
                        <h2 class="text-xl font-bold mb-4 text-green-800 flex items-center">
                            <i class="fas fa-clock mr-2 text-green-600"></i>
                            Upcoming Deadlines
                        </h2>
                        <div class="deadlines-container">
                            <div class="deadlines-scroll">
                                <!-- First set of deadlines -->
                                <div class="space-y-4">
                                    <?php foreach ($deadlines as $deadline): ?>
                                    <div class="flex justify-between items-center border-b pb-3">
                                        <div>
                                            <p class="font-medium text-gray-800"><?php echo h($deadline['title']); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo h($deadline['description']); ?></p>
                                        </div>
                                        <div class="text-center bg-green-100 text-green-800 px-3 py-2 rounded-lg min-w-[70px]">
                                            <p class="text-xl font-bold"><?php echo (int)$deadline['days']; ?></p>
                                            <p class="text-xs">Days</p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <!-- Duplicate set for seamless scrolling -->
                                <div class="space-y-4">
                                    <?php foreach ($deadlines as $deadline): ?>
                                    <div class="flex justify-between items-center border-b pb-3">
                                        <div>
                                            <p class="font-medium text-gray-800"><?php echo h($deadline['title']); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo h($deadline['description']); ?></p>
                                        </div>
                                        <div class="text-center bg-green-100 text-green-800 px-3 py-2 rounded-lg min-w-[70px]">
                                            <p class="text-xl font-bold"><?php echo (int)$deadline['days']; ?></p>
                                            <p class="text-xs">Days</p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Metrics -->
    <section class="py-12 bg-white" aria-label="Key Metrics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="stat-card bg-green-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl font-bold text-green-700 mb-2 counter" data-target="<?php echo $stats['active_projects']; ?>"><?php echo $stats['active_projects']; ?>+</div>
                    <p class="text-gray-700">Active Research Projects</p>
                </div>
                <div class="stat-card bg-green-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl font-bold text-green-700 mb-2 counter" data-target="<?php echo $stats['industry_partners']; ?>"><?php echo $stats['industry_partners']; ?>+</div>
                    <p class="text-gray-700">Industry Partners</p>
                </div>
                <div class="stat-card bg-green-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl font-bold text-green-700 mb-2 counter" data-target="<?php echo $stats['patents_filed']; ?>"><?php echo $stats['patents_filed']; ?></div>
                    <p class="text-gray-700">Patents Filed This Year</p>
                </div>
                <div class="stat-card bg-green-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-4xl font-bold text-green-700 mb-2 counter" data-target="<?php echo $stats['workshops_conducted']; ?>"><?php echo $stats['workshops_conducted']; ?>+</div>
                    <p class="text-gray-700">Workshops Conducted</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Resource Hub -->
    <section id="resources" class="py-16 bg-gray-50" aria-label="Resource Hub">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Centralized Resource Hub</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Access all the tools and information you need for successful
                    research and innovation</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- For Researchers -->
                <div class="resource-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="resource-image"
                        style="background: linear-gradient(135deg, rgba(20,83,45,0.75) 0%, rgba(22,163,74,0.65) 100%), url('assets/images/resource-researchers.jpg'); background-size: cover; background-position: center;">
                        <div class="resource-icon">
                            <i class="fas fa-flask text-green-700" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-green-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-flask text-green-700 text-xl" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 font-poppins">For Researchers</h3>
                        </div>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-green-600 mr-2" aria-hidden="true"></i>
                                <a href="funding/hec-grants.php"
                                    class="text-gray-700 hover:text-green-600 transition focus-visible rounded px-1">Funding
                                    Gateway</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-green-600 mr-2" aria-hidden="true"></i>
                                <a href="resources/proposal-toolkit.php"
                                    class="text-gray-700 hover:text-green-600 transition focus-visible rounded px-1">Proposal
                                    Toolkit</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-green-600 mr-2" aria-hidden="true"></i>
                                <a href="research/projects.php"
                                    class="text-gray-700 hover:text-green-600 transition focus-visible rounded px-1">Project
                                    Management Portal</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-green-600 mr-2" aria-hidden="true"></i>
                                <a href="policies/ethics-policy.php"
                                    class="text-gray-700 hover:text-green-600 transition focus-visible rounded px-1">Ethics
                                    Guidelines</a>
                            </li>
                        </ul>
                        <a href="resources/proposal-toolkit.php" class="block w-full bg-green-700 text-white py-2 rounded-lg hover:bg-green-600 transition focus-visible btn-hover text-center">
                            <i class="fas fa-arrow-right mr-2"></i>Access Resources
                        </a>
                    </div>
                </div>

                <!-- For Industry -->
                <div class="resource-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="resource-image"
                        style="background: linear-gradient(135deg, rgba(30,58,95,0.78) 0%, rgba(37,99,235,0.68) 100%), url('assets/images/resource-industry.jpg'); background-size: cover; background-position: center;">
                        <div class="resource-icon">
                            <i class="fas fa-industry text-blue-700" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-industry text-blue-700 text-xl" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 font-poppins">For Industry Partners</h3>
                        </div>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-600 mr-2" aria-hidden="true"></i>
                                <a href="innovation/commercialization.php"
                                    class="text-gray-700 hover:text-blue-600 transition focus-visible rounded px-1">Partnership
                                    Opportunities</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-600 mr-2" aria-hidden="true"></i>
                                <a href="research/database.php"
                                    class="text-gray-700 hover:text-blue-600 transition focus-visible rounded px-1">Facilities
                                    & Expertise Database</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-600 mr-2" aria-hidden="true"></i>
                                <a href="innovation/technology-transfer.php"
                                    class="text-gray-700 hover:text-blue-600 transition focus-visible rounded px-1">Technical
                                    Challenge Solutions</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-600 mr-2" aria-hidden="true"></i>
                                <a href="contact.php"
                                    class="text-gray-700 hover:text-blue-600 transition focus-visible rounded px-1">Contact
                                    for Collaboration</a>
                            </li>
                        </ul>
                        <a href="contact.php" class="block w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-600 transition focus-visible btn-hover text-center">
                            <i class="fas fa-handshake mr-2"></i>Partner With Us
                        </a>
                    </div>
                </div>

                <!-- For Students -->
                <div class="resource-card bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="resource-image"
                       style="background: linear-gradient(135deg, rgba(74,29,150,0.78) 0%, rgba(124,58,237,0.68) 100%), url('assets/images/resource-students.jpg'); background-size: cover; background-position: center;">
                        <div class="resource-icon">
                            <i class="fas fa-graduation-cap text-purple-700" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-graduation-cap text-purple-700 text-xl" aria-hidden="true"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 font-poppins">For Students</h3>
                        </div>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-purple-600 mr-2" aria-hidden="true"></i>
                                <a href="research/projects.php"
                                    class="text-gray-700 hover:text-purple-600 transition focus-visible rounded px-1">Research
                                    Opportunities</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-purple-600 mr-2" aria-hidden="true"></i>
                                <a href="events/workshops.php"
                                    class="text-gray-700 hover:text-purple-600 transition focus-visible rounded px-1">Workshops
                                    & Training</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-purple-600 mr-2" aria-hidden="true"></i>
                                <a href="events/announcements.php"
                                    class="text-gray-700 hover:text-purple-600 transition focus-visible rounded px-1">Innovation
                                    Competitions</a>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-chevron-right text-purple-600 mr-2" aria-hidden="true"></i>
                                <a href="funding/hec-grants.php"
                                    class="text-gray-700 hover:text-purple-600 transition focus-visible rounded px-1">Student
                                    Research Grants</a>
                            </li>
                        </ul>
                        <a href="events/workshops.php" class="block w-full bg-purple-700 text-white py-2 rounded-lg hover:bg-purple-600 transition focus-visible btn-hover text-center">
                            <i class="fas fa-rocket mr-2"></i>Explore Opportunities
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events & News -->
    <section id="events" class="py-16 bg-gray-50" aria-label="Events and News">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Events & Announcements</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Stay updated with the latest workshops, seminars, and
                    important announcements from ORIC</p>
            </div>

            <?php
            $typeColors = [
                'workshop'     => ['badge' => 'bg-blue-600',   'text' => 'text-blue-600',   'btn' => 'bg-blue-600 hover:bg-blue-700'],
                'seminar'      => ['badge' => 'bg-purple-600', 'text' => 'text-purple-600', 'btn' => 'bg-purple-600 hover:bg-purple-700'],
                'conference'   => ['badge' => 'bg-indigo-600', 'text' => 'text-indigo-600', 'btn' => 'bg-indigo-600 hover:bg-indigo-700'],
                'announcement' => ['badge' => 'bg-amber-600',  'text' => 'text-amber-600',  'btn' => 'bg-amber-600 hover:bg-amber-700'],
            ];
            $eventImgPool = [
                'assets/images/events/workshop-1.jpg',
                'assets/images/events/seminar-1.jpg',
                'assets/images/events/conference-1.jpg',
                'assets/images/events/workshop-2.jpg',
                'assets/images/events/seminar-2.jpg',
                'assets/images/events/conference-2.jpg',
                'assets/images/events/workshop-3.jpg',
                'assets/images/events/seminar-3.jpg',
                'assets/images/events/conference-3.jpg',
                'assets/images/events/workshop-4.jpg',
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach (array_slice($events, 0, 3) as $i => $event):
                    $tc = $typeColors[$event['type']] ?? ['badge' => 'bg-green-600', 'text' => 'text-green-600', 'btn' => 'bg-green-600 hover:bg-green-700'];
                    $imgSrc = !empty($event['image'])
                        ? (strpos($event['image'], 'http') === 0 ? $event['image'] : (strpos($event['image'], 'assets/') === 0 ? getBaseUrl() . $event['image'] : getBaseUrl() . 'storage/' . $event['image']))
                        : getBaseUrl() . $eventImgPool[$i % count($eventImgPool)];
                    $typeLink = ['workshop' => 'events/workshops.php', 'seminar' => 'events/seminars.php', 'conference' => 'events/conferences.php', 'announcement' => 'events/announcements.php'][$event['type']] ?? 'events/announcements.php';
                ?>
                <div class="event-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="<?php echo ($i + 1) * 100; ?>">
                    <div class="h-48 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    </div>
                    <div class="relative">
                        <div class="absolute -top-4 left-4">
                            <span class="<?php echo $tc['badge']; ?> text-white px-3 py-1 rounded-full text-xs font-semibold shadow-md">
                                <?php echo ucfirst($event['type']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-6 pt-8">
                        <div class="flex items-center <?php echo $tc['text']; ?> mb-2">
                            <i class="fas fa-calendar-day mr-2"></i>
                            <span class="text-sm font-medium"><?php echo date('F j, Y', strtotime($event['date'])); ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 font-poppins"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($event['description'] ?? '', 0, 120)) . (strlen($event['description'] ?? '') > 120 ? '...' : ''); ?></p>
                        <div class="flex items-center text-gray-500 text-sm mb-6">
                            <?php if (!empty($event['time'])): ?>
                            <i class="fas fa-clock mr-2"></i><span><?php echo htmlspecialchars($event['time']); ?></span>
                            <span class="mx-2">•</span>
                            <?php endif; ?>
                            <i class="fas fa-map-marker-alt mr-2"></i><span><?php echo htmlspecialchars($event['venue'] ?? ''); ?></span>
                        </div>
                        <a href="<?php echo $typeLink; ?>" class="block w-full <?php echo $tc['btn']; ?> text-white py-3 rounded-lg transition-all duration-300 focus-visible btn-hover font-medium text-center">
                            <i class="fas fa-ticket-alt mr-2"></i>View Details
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($events) > 3): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
                <?php foreach (array_slice($events, 3, 3) as $i => $event):
                    $tc = $typeColors[$event['type']] ?? ['badge' => 'bg-green-600', 'text' => 'text-green-600', 'btn' => 'bg-green-600 hover:bg-green-700'];
                    $typeLink = ['workshop' => 'events/workshops.php', 'seminar' => 'events/seminars.php', 'conference' => 'events/conferences.php', 'announcement' => 'events/announcements.php'][$event['type']] ?? 'events/announcements.php';
                    $imgSrc2 = !empty($event['image'])
                        ? (strpos($event['image'], 'http') === 0 ? $event['image'] : (strpos($event['image'], 'assets/') === 0 ? getBaseUrl() . $event['image'] : getBaseUrl() . 'storage/' . $event['image']))
                        : getBaseUrl() . $eventImgPool[($i + 3) % count($eventImgPool)];
                ?>
                <div class="event-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow"
                    data-aos="fade-up" data-aos-delay="<?php echo ($i + 4) * 100; ?>">
                    <div class="h-36 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($imgSrc2); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="<?php echo $tc['badge']; ?> text-white px-2.5 py-1 rounded-full text-xs font-semibold">
                                <?php echo ucfirst($event['type']); ?>
                            </span>
                            <span class="text-gray-500 text-xs font-medium">
                                <i class="fas fa-calendar mr-1"></i><?php echo date('M j, Y', strtotime($event['date'])); ?>
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-gray-800 mb-2 font-poppins leading-snug"><?php echo htmlspecialchars($event['title']); ?></h4>
                        <?php $desc = substr($event['description'] ?? '', 0, 100); ?>
                        <?php if ($desc): ?>
                        <p class="text-gray-500 text-sm mb-3 leading-relaxed"><?php echo htmlspecialchars($desc); ?><?php echo strlen($event['description'] ?? '') > 100 ? '…' : ''; ?></p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <span class="text-gray-400 text-xs truncate max-w-[55%]"><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($event['venue'] ?? ''); ?></span>
                            <a href="<?php echo $typeLink; ?>" class="<?php echo $tc['text']; ?> hover:opacity-80 font-semibold text-sm transition-opacity flex items-center gap-1 whitespace-nowrap">
                                Details <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="events/announcements.php" class="inline-flex items-center bg-green-700 text-white font-bold px-8 py-3 rounded-lg hover:bg-green-800 transition-all duration-300 focus-visible btn-hover shadow-md hover:shadow-lg">
                    <i class="fas fa-calendar-alt mr-3"></i>
                    View All Events &amp; Announcements
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section id="success" class="py-16 bg-gray-50" aria-label="Success Stories">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Success Stories</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Celebrating research excellence and innovation at UAF</p>
            </div>

            <?php
            $storyBadgeColors = [
                'Patent Filed'   => 'bg-green-100 text-green-800',
                'Commercialized' => 'bg-blue-100 text-blue-800',
                'Published'      => 'bg-purple-100 text-purple-800',
            ];
            $storyAos = ['fade-right', 'fade-left'];
            $storyImgPool = [
                'assets/images/stories/story-irrigation.jpg',
                'assets/images/stories/story-biopesticide.jpg',
                'assets/images/stories/story-wheat.jpg',
                'assets/images/stories/story-ai-app.jpg',
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach (array_slice($stories, 0, 4) as $i => $story):
                    $sBadge = $storyBadgeColors[$story['patent_status'] ?? ''] ?? 'bg-gray-100 text-gray-800';
                    $sImg   = !empty($story['image'])
                        ? (strpos($story['image'], 'http') === 0 ? $story['image'] : (strpos($story['image'], 'assets/') === 0 ? getBaseUrl() . $story['image'] : getBaseUrl() . 'storage/' . $story['image']))
                        : getBaseUrl() . $storyImgPool[$i % count($storyImgPool)];
                ?>
                <div class="success-card bg-white rounded-xl overflow-hidden shadow-lg" data-aos="<?php echo $storyAos[$i % 2]; ?>">
                    <div class="md:flex">
                        <div class="md:w-2/5 h-48 md:h-auto overflow-hidden flex-shrink-0">
                            <img src="<?php echo htmlspecialchars($sImg); ?>" alt="<?php echo htmlspecialchars($story['title']); ?>"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="md:w-3/5 p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins"><?php echo htmlspecialchars($story['title']); ?></h3>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($story['description'] ?? '', 0, 150)); ?><?php echo strlen($story['description'] ?? '') > 150 ? '...' : ''; ?></p>
                            <div class="flex items-center flex-wrap gap-2 text-sm text-gray-500 mb-5">
                                <?php if (!empty($story['patent_status'])): ?>
                                <span class="<?php echo $sBadge; ?> px-2 py-1 rounded-full text-xs font-semibold"><?php echo htmlspecialchars($story['patent_status']); ?></span>
                                <?php endif; ?>
                                <span class="truncate"><?php echo htmlspecialchars($story['researcher_name'] ?? ''); ?><?php if (!empty($story['faculty'])): ?><span class="text-gray-300 mx-1">|</span><?php echo htmlspecialchars($story['faculty']); ?><?php endif; ?></span>
                            </div>
                            <a href="research/success-stories.php"
                               class="inline-flex items-center bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition btn-hover">
                                View Story <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-10">
                <a href="research/success-stories.php" class="inline-block bg-green-700 text-white font-bold px-6 py-3 rounded-lg hover:bg-green-600 transition focus-visible btn-hover">
                    <i class="fas fa-star mr-2"></i>View All Success Stories
                </a>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
