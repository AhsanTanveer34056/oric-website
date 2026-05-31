<?php
$page_title = 'Search';
include 'includes/header.php';
include 'includes/navbar.php';

$query = mb_substr(sanitize(isset($_GET['q']) ? $_GET['q'] : ''), 0, 100);

// Define all searchable pages
$pages = [
    ['title' => 'Home', 'url' => 'index.php', 'description' => 'ORIC homepage - research excellence, innovation, and commercialization at UAF', 'section' => 'Main'],
    ['title' => 'About ORIC', 'url' => 'about-oric/index.php', 'description' => 'Learn about the Office of Research, Innovation & Commercialization', 'section' => 'About'],
    ['title' => 'Introduction', 'url' => 'about-oric/introduction.php', 'description' => 'Introduction to ORIC and its role at University of Agriculture Faisalabad', 'section' => 'About'],
    ['title' => 'Vision & Mission', 'url' => 'about-oric/vision-mission.php', 'description' => 'ORIC vision and mission for promoting research excellence', 'section' => 'About'],
    ['title' => 'ORIC Team', 'url' => 'about-oric/oric-team.php', 'description' => 'Meet the ORIC team members and leadership', 'section' => 'About'],
    ['title' => 'Organogram', 'url' => 'about-oric/organogram.php', 'description' => 'Organizational structure of ORIC', 'section' => 'About'],
    ['title' => 'Functions & Responsibilities', 'url' => 'about-oric/functions.php', 'description' => 'Core functions and responsibilities of ORIC at UAF', 'section' => 'About'],
    ['title' => 'Research Projects', 'url' => 'research/projects.php', 'description' => 'Active research projects and ongoing studies', 'section' => 'Research'],
    ['title' => 'Research Centers', 'url' => 'research/centers.php', 'description' => 'Research centers and laboratories at UAF', 'section' => 'Research'],
    ['title' => 'Publications', 'url' => 'research/publications.php', 'description' => 'Research publications and journal articles', 'section' => 'Research'],
    ['title' => 'Patents', 'url' => 'research/patents.php', 'description' => 'Patents filed and intellectual property portfolio', 'section' => 'Research'],
    ['title' => 'Research Database', 'url' => 'research/database.php', 'description' => 'Searchable database of research projects and expertise', 'section' => 'Research'],
    ['title' => 'HEC Grants', 'url' => 'funding/hec-grants.php', 'description' => 'Higher Education Commission funding opportunities and grants', 'section' => 'Funding'],
    ['title' => 'PSF Grants', 'url' => 'funding/psf-grants.php', 'description' => 'Pakistan Science Foundation grants and research funding', 'section' => 'Funding'],
    ['title' => 'International Grants', 'url' => 'funding/international.php', 'description' => 'International funding opportunities and collaborations', 'section' => 'Funding'],
    ['title' => 'Industry Funding', 'url' => 'funding/industry.php', 'description' => 'Industry partnership and sponsored research funding', 'section' => 'Funding'],
    ['title' => 'Technology Transfer', 'url' => 'innovation/technology-transfer.php', 'description' => 'Technology transfer and licensing opportunities', 'section' => 'Innovation'],
    ['title' => 'Commercialization', 'url' => 'innovation/commercialization.php', 'description' => 'Research commercialization and partnership opportunities', 'section' => 'Innovation'],
    ['title' => 'Intellectual Property', 'url' => 'innovation/ip-management.php', 'description' => 'IP management, patent filing, and protection', 'section' => 'Innovation'],
    ['title' => 'Startups & Incubation', 'url' => 'innovation/startups.php', 'description' => 'Startup incubation and entrepreneurship support', 'section' => 'Innovation'],
    ['title' => 'Research Policy', 'url' => 'policies/research-policy.php', 'description' => 'Research policies and guidelines at UAF', 'section' => 'Policies'],
    ['title' => 'Ethics Policy', 'url' => 'policies/ethics-policy.php', 'description' => 'Research ethics policies and compliance guidelines', 'section' => 'Policies'],
    ['title' => 'Financial Policy', 'url' => 'policies/financial-policy.php', 'description' => 'Financial policies for research grants and funding', 'section' => 'Policies'],
    ['title' => 'IPR Policy', 'url' => 'policies/ipr-policy.php', 'description' => 'Intellectual property rights policy', 'section' => 'Policies'],
    ['title' => 'Workshops', 'url' => 'events/workshops.php', 'description' => 'Upcoming workshops and training programs', 'section' => 'Events'],
    ['title' => 'Seminars', 'url' => 'events/seminars.php', 'description' => 'Research seminars and academic presentations', 'section' => 'Events'],
    ['title' => 'Conferences', 'url' => 'events/conferences.php', 'description' => 'Academic conferences and research forums', 'section' => 'Events'],
    ['title' => 'Announcements', 'url' => 'events/announcements.php', 'description' => 'Latest announcements and news from ORIC', 'section' => 'Events'],
    ['title' => 'Proposal Toolkit', 'url' => 'resources/proposal-toolkit.php', 'description' => 'Proposal writing toolkit and resources', 'section' => 'Resources'],
    ['title' => 'Guidelines', 'url' => 'resources/guidelines.php', 'description' => 'Research guidelines and best practices', 'section' => 'Resources'],
    ['title' => 'Forms & Templates', 'url' => 'resources/downloads.php', 'description' => 'Downloadable forms and templates', 'section' => 'Resources'],
    ['title' => 'Useful Links', 'url' => 'resources/links.php', 'description' => 'Useful links and external resources', 'section' => 'Resources'],
    ['title' => 'Contact Us', 'url' => 'contact.php', 'description' => 'Contact ORIC team, office hours, and location', 'section' => 'Main'],
    ['title' => 'Privacy Policy', 'url' => 'privacy-policy.php', 'description' => 'Privacy policy for the ORIC website', 'section' => 'Legal'],
    ['title' => 'Terms of Service', 'url' => 'terms-of-service.php', 'description' => 'Terms and conditions for using the ORIC website', 'section' => 'Legal'],
];

// Page-based search (static site navigation)
$results = [];
if (!empty($query)) {
    foreach ($pages as $page) {
        if (
            stripos($page['title'], $query) !== false ||
            stripos($page['description'], $query) !== false ||
            stripos($page['section'], $query) !== false
        ) {
            $results[] = $page;
        }
    }
}

// DB content search
$db_results = [];
if (!empty($query)) {
    try {
        $q = '%' . $query . '%';

        $pub_rows = fetchAll(
            "SELECT title, CONCAT(authors, IF(journal IS NOT NULL AND journal != '', CONCAT(' — ', journal), '')) AS description,
                    'research/publications.php' AS url, 'Publications' AS section
             FROM publications WHERE status = 'published' AND (title LIKE :q1 OR authors LIKE :q2) LIMIT 8",
            ['q1' => $q, 'q2' => $q]
        );

        $evt_rows = fetchAll(
            "SELECT title, SUBSTRING(description, 1, 120) AS description,
                    CASE type WHEN 'workshop' THEN 'events/workshops.php'
                              WHEN 'seminar'  THEN 'events/seminars.php'
                              WHEN 'conference' THEN 'events/conferences.php'
                              ELSE 'events/announcements.php' END AS url,
                    CONCAT('Events — ', UPPER(LEFT(type,1)), LOWER(SUBSTRING(type,2))) AS section
             FROM events WHERE title LIKE :q1 OR description LIKE :q2 LIMIT 8",
            ['q1' => $q, 'q2' => $q]
        );

        $news_rows = fetchAll(
            "SELECT title, SUBSTRING(content, 1, 120) AS description,
                    'events/announcements.php' AS url, 'Announcements' AS section
             FROM news_announcements WHERE status = 'published' AND (title LIKE :q1 OR content LIKE :q2) LIMIT 5",
            ['q1' => $q, 'q2' => $q]
        );

        $proj_rows = fetchAll(
            "SELECT title, SUBSTRING(description, 1, 120) AS description,
                    'research/projects.php' AS url, 'Research Projects' AS section
             FROM research_projects WHERE title LIKE :q1 OR pi_name LIKE :q2 OR description LIKE :q3 LIMIT 5",
            ['q1' => $q, 'q2' => $q, 'q3' => $q]
        );

        $fund_rows = fetchAll(
            "SELECT title, SUBSTRING(description, 1, 120) AS description,
                    'funding/hec-grants.php' AS url, 'Funding Opportunities' AS section
             FROM funding_opportunities WHERE title LIKE :q1 OR description LIKE :q2 LIMIT 5",
            ['q1' => $q, 'q2' => $q]
        );

        $db_results = array_merge($pub_rows, $evt_rows, $news_rows, $proj_rows, $fund_rows);
    } catch (Exception $e) {
        // DB unavailable — page results only
    }
}

$all_results = array_merge($db_results, $results);
?>

<main id="main-content">
    <!-- Page Header -->
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Search</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Search</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Find what you're looking for
                </p>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="content-section bg-gray-50" aria-label="Search">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <!-- Search Form -->
                <form action="search.php" method="GET" class="mb-8">
                    <div class="flex shadow-md rounded-lg overflow-hidden">
                        <input type="text" name="q" value="<?php echo $query; ?>" 
                            placeholder="Search pages, topics, resources..." 
                            class="flex-1 px-6 py-4 text-lg border-0 focus:outline-none focus:ring-2 focus:ring-green-500"
                            autofocus>
                        <button type="submit" class="bg-green-700 text-white px-8 py-4 hover:bg-green-600 transition font-medium">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                    </div>
                </form>

                <!-- Results -->
                <?php if (!empty($query)): ?>
                    <p class="text-gray-600 mb-6">
                        Found <strong><?php echo count($all_results); ?></strong> result<?php echo count($all_results) !== 1 ? 's' : ''; ?> for "<strong><?php echo htmlspecialchars($query); ?></strong>"
                    </p>

                    <?php if (!empty($all_results)): ?>
                        <div class="space-y-4">
                            <?php foreach ($all_results as $result): ?>
                            <a href="<?php echo htmlspecialchars($result['url']); ?>" class="block bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border border-gray-100">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <span class="text-xs font-semibold text-green-700 bg-green-50 px-2 py-1 rounded mb-2 inline-block"><?php echo htmlspecialchars($result['section']); ?></span>
                                        <h3 class="text-lg font-bold text-gray-800 font-poppins"><?php echo htmlspecialchars($result['title']); ?></h3>
                                        <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars($result['description']); ?></p>
                                    </div>
                                    <i class="fas fa-arrow-right text-green-600 mt-2 ml-4"></i>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white p-12 rounded-xl shadow-sm text-center">
                            <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">No results found</h3>
                            <p class="text-gray-600">Try different keywords or browse our sections below.</p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="bg-white p-12 rounded-xl shadow-sm text-center">
                        <i class="fas fa-search text-green-200 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Enter a search term</h3>
                        <p class="text-gray-600">Type keywords above to search across all ORIC pages and resources.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
