<?php
$page_title = 'Research Database';
include '../includes/header.php';
include '../includes/navbar.php';

$q       = trim($_GET['q'] ?? '');
$type    = $_GET['type'] ?? 'all';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;
$results = [];
$total   = 0;

try {
    $like = '%' . $q . '%';

    if ($type === 'all' || $type === 'publications') {
        $rows = fetchAll(
            "SELECT 'publication' AS record_type, title, authors AS subtitle,
                    journal AS meta1,
                    CONCAT(COALESCE(year,''), IF(category != '', CONCAT(' • ', category), '')) AS meta2,
                    doi AS link_ref, citations
             FROM publications WHERE status = 'published'
             AND (:q1 = '' OR title LIKE :q2 OR authors LIKE :q3 OR journal LIKE :q4)
             ORDER BY year DESC, citations DESC",
            ['q1'=>$q,'q2'=>$like,'q3'=>$like,'q4'=>$like]
        );
        $results = array_merge($results, array_map(fn($r) => array_merge($r, ['_order' => 0]), $rows ?? []));
    }

    if ($type === 'all' || $type === 'projects') {
        $rows = fetchAll(
            "SELECT 'project' AS record_type, title, pi_name AS subtitle,
                    faculty AS meta1,
                    CONCAT(funding_source, ' • ', status) AS meta2,
                    '' AS link_ref, 0 AS citations
             FROM research_projects
             WHERE (:q1 = '' OR title LIKE :q2 OR pi_name LIKE :q3 OR faculty LIKE :q4)
             ORDER BY start_date DESC",
            ['q1'=>$q,'q2'=>$like,'q3'=>$like,'q4'=>$like]
        );
        $results = array_merge($results, array_map(fn($r) => array_merge($r, ['_order' => 1]), $rows ?? []));
    }

    if ($type === 'all' || $type === 'patents') {
        $rows = fetchAll(
            "SELECT 'patent' AS record_type, title, inventors AS subtitle,
                    technology AS meta1,
                    CONCAT(country, ' • ', patent_status) AS meta2,
                    patent_no AS link_ref, 0 AS citations
             FROM patents
             WHERE (:q1 = '' OR title LIKE :q2 OR inventors LIKE :q3 OR technology LIKE :q4)
             ORDER BY filing_date DESC",
            ['q1'=>$q,'q2'=>$like,'q3'=>$like,'q4'=>$like]
        );
        $results = array_merge($results, array_map(fn($r) => array_merge($r, ['_order' => 2]), $rows ?? []));
    }

    if ($type === 'all' || $type === 'funding') {
        $rows = fetchAll(
            "SELECT 'funding' AS record_type, title, organization AS subtitle,
                    type AS meta1,
                    CONCAT('Deadline: ', DATE_FORMAT(COALESCE(deadline_date, deadline), '%b %d, %Y')) AS meta2,
                    application_link AS link_ref, 0 AS citations
             FROM funding_opportunities WHERE status IN ('active','upcoming')
             AND (:q1 = '' OR title LIKE :q2 OR organization LIKE :q3)
             ORDER BY COALESCE(deadline_date, deadline) ASC",
            ['q1'=>$q,'q2'=>$like,'q3'=>$like]
        );
        $results = array_merge($results, array_map(fn($r) => array_merge($r, ['_order' => 3]), $rows ?? []));
    }

    $total   = count($results);
    $results = array_slice($results, $offset, $perPage);

} catch (Exception $e) { /* DB unavailable */ }

$totalPages = $total > 0 ? ceil($total / $perPage) : 1;

$typeConfig = [
    'publication' => ['icon'=>'fa-book',            'bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'badge'=>'bg-blue-100 text-blue-800',   'label'=>'Publication'],
    'project'     => ['icon'=>'fa-project-diagram', 'bg'=>'bg-green-100',  'text'=>'text-green-700',  'badge'=>'bg-green-100 text-green-800', 'label'=>'Project'],
    'patent'      => ['icon'=>'fa-certificate',     'bg'=>'bg-purple-100', 'text'=>'text-purple-700', 'badge'=>'bg-purple-100 text-purple-800','label'=>'Patent'],
    'funding'     => ['icon'=>'fa-dollar-sign',     'bg'=>'bg-amber-100',  'text'=>'text-amber-700',  'badge'=>'bg-amber-100 text-amber-800', 'label'=>'Funding'],
];

// Stats
$stats = ['publications' => 0, 'projects' => 0, 'patents' => 0, 'funding' => 0];
try {
    $stats['publications'] = fetchOne("SELECT COUNT(*) AS c FROM publications WHERE status='published'")['c'] ?? 0;
    $stats['projects']     = fetchOne("SELECT COUNT(*) AS c FROM research_projects")['c'] ?? 0;
    $stats['patents']      = fetchOne("SELECT COUNT(*) AS c FROM patents")['c'] ?? 0;
    $stats['funding']      = fetchOne("SELECT COUNT(*) AS c FROM funding_opportunities WHERE status IN ('active','upcoming')")['c'] ?? 0;
} catch (Exception $e) {}
?>

<main id="main-content">
    <section class="page-header text-white">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active">Research Database</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Research Database</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Unified search across publications, projects, patents and funding
                </p>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-6 bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ([
                    ['label'=>'Publications','val'=>$stats['publications'],'icon'=>'fa-book','color'=>'text-blue-700'],
                    ['label'=>'Projects',    'val'=>$stats['projects'],    'icon'=>'fa-project-diagram','color'=>'text-green-700'],
                    ['label'=>'Patents',     'val'=>$stats['patents'],     'icon'=>'fa-certificate','color'=>'text-purple-700'],
                    ['label'=>'Funding Open','val'=>$stats['funding'],     'icon'=>'fa-dollar-sign','color'=>'text-amber-700'],
                ] as $s): ?>
                <div class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                    <i class="fas <?php echo $s['icon']; ?> text-2xl <?php echo $s['color']; ?>"></i>
                    <div>
                        <p class="text-xl font-bold text-gray-800"><?php echo $s['val']; ?>+</p>
                        <p class="text-xs text-gray-500"><?php echo $s['label']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Search Bar -->
    <section class="py-6 bg-white shadow-sm sticky top-[72px] z-30 border-b">
        <div class="container mx-auto px-4">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Keyword</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>"
                               placeholder="Title, author, technology, faculty..."
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Category</label>
                    <select name="type" class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="all"          <?php echo $type==='all'?'selected':''; ?>>All Categories</option>
                        <option value="publications" <?php echo $type==='publications'?'selected':''; ?>>Publications</option>
                        <option value="projects"     <?php echo $type==='projects'?'selected':''; ?>>Research Projects</option>
                        <option value="patents"      <?php echo $type==='patents'?'selected':''; ?>>Patents</option>
                        <option value="funding"      <?php echo $type==='funding'?'selected':''; ?>>Funding Opportunities</option>
                    </select>
                </div>
                <button type="submit" class="bg-green-700 text-white px-6 py-2.5 rounded-lg hover:bg-green-600 transition text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-search"></i>Search
                </button>
                <?php if ($q || $type !== 'all'): ?>
                <a href="database.php" class="border border-gray-300 text-gray-600 px-5 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm flex items-center gap-2">
                    <i class="fas fa-times"></i>Clear
                </a>
                <?php endif; ?>
            </form>
        </div>
    </section>

    <!-- Results -->
    <section class="content-section bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-600 text-sm">
                    <?php if ($q): ?>
                    <strong><?php echo $total; ?></strong> results for "<strong><?php echo htmlspecialchars($q); ?></strong>"
                    <?php else: ?>
                    <strong><?php echo $total; ?></strong> <?php echo $type !== 'all' ? ucfirst($type) : 'total records'; ?>
                    <?php endif; ?>
                </p>
                <span class="text-gray-400 text-xs">Page <?php echo $page; ?> / <?php echo $totalPages; ?></span>
            </div>

            <?php if (!empty($results)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <?php foreach ($results as $i => $r):
                    $cfg = $typeConfig[$r['record_type']] ?? ['icon'=>'fa-file','bg'=>'bg-gray-100','text'=>'text-gray-600','badge'=>'bg-gray-100 text-gray-700','label'=>ucfirst($r['record_type'])];
                ?>
                <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="<?php echo ($i%6+1)*50; ?>">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 <?php echo $cfg['bg']; ?> rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas <?php echo $cfg['icon']; ?> <?php echo $cfg['text']; ?> text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap gap-2 mb-1.5">
                                <span class="<?php echo $cfg['badge']; ?> px-2 py-0.5 rounded text-xs font-semibold"><?php echo $cfg['label']; ?></span>
                                <?php if (!empty($r['meta2'])): ?>
                                <span class="text-gray-400 text-xs"><?php echo htmlspecialchars($r['meta2']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="font-semibold text-gray-800 text-sm mb-1 leading-snug">
                                <?php echo htmlspecialchars($r['title']); ?>
                            </h3>
                            <?php if (!empty($r['subtitle'])): ?>
                            <p class="text-gray-500 text-xs mb-1"><?php echo htmlspecialchars($r['subtitle']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($r['meta1'])): ?>
                            <p class="<?php echo $cfg['text']; ?> text-xs font-medium"><?php echo htmlspecialchars($r['meta1']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($r['citations']) && $r['citations'] > 0): ?>
                            <p class="text-gray-400 text-xs mt-1"><i class="fas fa-quote-right mr-1"></i><?php echo $r['citations']; ?> citations</p>
                            <?php endif; ?>
                            <?php if (!empty($r['link_ref'])): ?>
                            <div class="mt-2">
                                <?php if ($r['record_type']==='publication'): ?>
                                <a href="https://doi.org/<?php echo htmlspecialchars($r['link_ref']); ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 text-blue-600 hover:underline text-xs font-medium">
                                    <i class="fas fa-external-link-alt text-xs"></i>View Paper
                                </a>
                                <?php elseif ($r['record_type']==='funding' && filter_var($r['link_ref'],FILTER_VALIDATE_URL)): ?>
                                <a href="<?php echo htmlspecialchars($r['link_ref']); ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 text-green-700 hover:underline text-xs font-medium">
                                    <i class="fas fa-arrow-right text-xs"></i>Apply Now
                                </a>
                                <?php elseif ($r['record_type']==='patent'): ?>
                                <span class="text-gray-400 text-xs font-mono"><?php echo htmlspecialchars($r['link_ref']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <div class="flex justify-center mt-10 gap-2 flex-wrap">
                <?php if ($page > 1): ?>
                <a href="?q=<?php echo urlencode($q); ?>&type=<?php echo $type; ?>&page=<?php echo $page-1; ?>"
                   class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition text-sm">← Previous</a>
                <?php endif; ?>
                <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
                <a href="?q=<?php echo urlencode($q); ?>&type=<?php echo $type; ?>&page=<?php echo $p; ?>"
                   class="px-4 py-2 rounded-lg text-sm transition <?php echo $p===$page ? 'bg-green-700 text-white' : 'border hover:bg-gray-100'; ?>">
                    <?php echo $p; ?>
                </a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?q=<?php echo urlencode($q); ?>&type=<?php echo $type; ?>&page=<?php echo $page+1; ?>"
                   class="px-4 py-2 border rounded-lg hover:bg-gray-100 transition text-sm">Next →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-database text-5xl mb-4 block opacity-40"></i>
                <p class="text-lg font-medium mb-2">No records found</p>
                <p class="text-sm">Try a different keyword or select another category</p>
                <?php if ($q || $type !== 'all'): ?>
                <a href="database.php" class="mt-4 inline-block text-green-700 hover:underline text-sm">← Clear filters</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>