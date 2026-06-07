<?php
$page_title = 'Research Centers';
include '../includes/header.php';
include '../includes/navbar.php';

$centerImgPool = [
    '../assets/images/events/conference-1.jpg',
    '../assets/images/events/seminar-1.jpg',
    '../assets/images/events/workshop-1.jpg',
    '../assets/images/events/conference-2.jpg',
    '../assets/images/events/seminar-2.jpg',
    '../assets/images/events/workshop-2.jpg',
];
$defaultImg = $centerImgPool[0];

$centers = [
    ['name'=>'Center for Advanced Agricultural Research (CAAR)', 'focus'=>'Crop improvement, sustainable agriculture, precision farming', 'director'=>'Prof. Dr. Aslam Khan', 'facilities'=>'Greenhouses, Field labs, Climate chambers', 'image'=>$centerImgPool[0], 'website'=>'', 'email'=>''],
    ['name'=>'Center for Biotechnology & Genomics',              'focus'=>'Molecular breeding, genetic engineering, bioinformatics',   'director'=>'Dr. Sarah Ahmad',         'facilities'=>'DNA sequencing, PCR labs, Tissue culture',        'image'=>$centerImgPool[1], 'website'=>'', 'email'=>''],
    ['name'=>'Center for Food Security & Nutrition',             'focus'=>'Food processing, nutrition studies, value chain analysis',  'director'=>'Dr. Fatima Zahra',         'facilities'=>'Food processing units, Nutrition labs',           'image'=>$centerImgPool[2], 'website'=>'', 'email'=>''],
    ['name'=>'Center for Water Resources Management',            'focus'=>'Irrigation efficiency, water conservation, hydrology',      'director'=>'Dr. Tariq Mehmood',        'facilities'=>'Hydrology lab, Irrigation test beds',             'image'=>$centerImgPool[3], 'website'=>'', 'email'=>''],
    ['name'=>'Center for Livestock Development',                 'focus'=>'Animal health, breeding, nutrition, dairy technology',      'director'=>'Dr. Saima Akram',          'facilities'=>'Animal houses, Veterinary clinic, Dairy unit',    'image'=>$centerImgPool[4], 'website'=>'', 'email'=>''],
    ['name'=>'Center for Climate Change Studies',                'focus'=>'Climate modeling, adaptation strategies, carbon sequestration','director'=>'Dr. Imran Qureshi',     'facilities'=>'Climate data center, Weather stations',           'image'=>$centerImgPool[5], 'website'=>'', 'email'=>''],
];

try {
    $rows = fetchAll(
        "SELECT name, short_name, director, faculty, description, focus_areas,
                established_year, website, email, phone, image
         FROM research_centers WHERE is_active = 1
         ORDER BY sort_order ASC, name ASC"
    );
    if (!empty($rows)) {
        $centerIdx = 0;
        $centers = array_map(function ($r) use ($centerImgPool, &$centerIdx) {
            $img = !empty($r['image'])
                ? (strpos($r['image'], 'http') === 0 ? $r['image'] : '../admin/public/storage/' . $r['image'])
                : $centerImgPool[$centerIdx % count($centerImgPool)];
            $centerIdx++;
            return [
                'name'       => $r['name'],
                'focus'      => $r['focus_areas'] ?: ($r['description'] ? substr($r['description'], 0, 100) : ''),
                'director'   => $r['director'] ?? '',
                'facilities' => $r['description'] ?? '',
                'image'      => $img,
                'website'    => $r['website'] ?? '',
                'email'      => $r['email'] ?? '',
                'faculty'    => $r['faculty'] ?? '',
                'established'=> $r['established_year'] ?? '',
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
                        <li class="breadcrumb-item active" aria-current="page">Research Centers</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Research Centers</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    State-of-the-art research facilities at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Centers Grid -->
    <section class="content-section bg-gray-50" aria-label="Research Centers">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach ($centers as $index => $center): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                    <div class="h-48 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($center['image']); ?>" alt="<?php echo htmlspecialchars($center['name']); ?>" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-1 font-poppins"><?php echo htmlspecialchars($center['name']); ?></h3>
                        <?php if (!empty($center['faculty'])): ?>
                        <p class="text-xs text-green-700 font-medium mb-2"><?php echo htmlspecialchars($center['faculty']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($center['focus'])): ?>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($center['focus']); ?></p>
                        <?php endif; ?>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <?php if (!empty($center['director'])): ?>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Director</p>
                                <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($center['director']); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($center['established'])): ?>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-xs text-gray-500">Established</p>
                                <p class="text-sm font-medium text-gray-800"><?php echo htmlspecialchars($center['established']); ?></p>
                            </div>
                            <?php elseif (!empty($center['facilities'])): ?>
                            <div class="bg-gray-50 p-3 rounded-lg col-span-2">
                                <p class="text-xs text-gray-500 mb-1">Facilities</p>
                                <p class="text-sm text-gray-700"><i class="fas fa-flask mr-1 text-green-600"></i><?php echo htmlspecialchars($center['facilities']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center gap-3 mt-2">
                            <?php if (!empty($center['website'])): ?>
                            <a href="<?php echo htmlspecialchars($center['website']); ?>" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 text-blue-600 hover:underline text-sm">
                                <i class="fas fa-external-link-alt text-xs"></i>Website
                            </a>
                            <?php endif; ?>
                            <a href="../contact.php?subject=<?php echo urlencode('Research Center Inquiry: ' . $center['name']); ?>"
                               class="inline-flex items-center text-green-700 font-medium hover:text-green-800 text-sm">
                                Inquire <i class="fas fa-arrow-right ml-1 text-xs"></i>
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
