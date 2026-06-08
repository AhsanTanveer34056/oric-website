<?php
$page_title = 'IP Management';
include '../includes/header.php';
include '../includes/navbar.php';

$ipStats = ['filed' => '50+', 'granted' => '20', 'licensed' => '12', 'copyrights' => '200+'];
try {
    $row = fetchOne(
        "SELECT
            COUNT(*) AS filed,
            SUM(patent_status = 'Granted') AS granted,
            SUM(patent_status = 'Commercialized') AS licensed
         FROM patents"
    );
    if ($row) {
        $ipStats['filed']    = $row['filed']   ?: '0';
        $ipStats['granted']  = $row['granted'] ?: '0';
        $ipStats['licensed'] = $row['licensed'] ?: '0';
    }
} catch (Exception $e) { /* use hardcoded fallback */ }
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
                        <li class="breadcrumb-item active" aria-current="page">IP Management</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Intellectual Property Management</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Protecting and managing your innovations
                </p>
            </div>
        </div>
    </section>

    <!-- IP Statistics -->
    <section class="py-8 bg-white border-b" aria-label="IP Statistics">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl font-bold text-green-700"><?php echo htmlspecialchars($ipStats['filed']); ?></div>
                    <p class="text-gray-600 text-sm">Patents Filed</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl font-bold text-blue-700"><?php echo htmlspecialchars($ipStats['granted']); ?></div>
                    <p class="text-gray-600 text-sm">Patents Granted</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl font-bold text-purple-700"><?php echo htmlspecialchars($ipStats['licensed']); ?></div>
                    <p class="text-gray-600 text-sm">Active Licenses</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl font-bold text-amber-700"><?php echo htmlspecialchars($ipStats['copyrights']); ?></div>
                    <p class="text-gray-600 text-sm">Copyrights Registered</p>
                </div>
            </div>
        </div>
    </section>

    <!-- IP Services -->
    <section class="content-section bg-white" aria-label="IP Services">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our IP Services</h2>
                <p class="text-gray-600">Comprehensive support for intellectual property protection</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-green-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Patent Filing</h3>
                    <p class="text-gray-600 text-sm">Complete support for patent application preparation and filing</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-blue-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Prior Art Search</h3>
                    <p class="text-gray-600 text-sm">Comprehensive patentability and freedom-to-operate searches</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-contract text-purple-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Licensing</h3>
                    <p class="text-gray-600 text-sm">Drafting and negotiation of licensing agreements</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gavel text-amber-700 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">IP Enforcement</h3>
                    <p class="text-gray-600 text-sm">Support for protecting your IP rights against infringement</p>
                </div>
            </div>
        </div>
    </section>

    <!-- IP Types -->
    <section class="content-section bg-gray-50" aria-label="IP Types">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center font-poppins" data-aos="fade-up">Types of Intellectual Property</h2>
                
                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-start">
                            <div class="bg-green-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-certificate text-green-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Patents</h3>
                                <p class="text-gray-600">Protect inventions, processes, and new technologies. Valid for 20 years from filing date.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-copyright text-blue-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Copyrights</h3>
                                <p class="text-gray-600">Protect original works of authorship including software, publications, and artistic works.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="300">
                        <div class="flex items-start">
                            <div class="bg-purple-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-trademark text-purple-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Trademarks</h3>
                                <p class="text-gray-600">Protect brand names, logos, and symbols that distinguish products or services.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-start">
                            <div class="bg-amber-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-lock text-amber-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2 font-poppins">Trade Secrets</h3>
                                <p class="text-gray-600">Protect confidential business information, formulas, and processes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- IP Process Timeline -->
    <section class="content-section bg-white" aria-label="IP Filing Process">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center font-poppins" data-aos="fade-up">Patent Filing Process</h2>
                <div class="space-y-0">
                    <?php
                    $steps = [
                        ['icon' => 'fa-lightbulb',      'color' => 'green',  'title' => 'Invention Disclosure',    'desc' => 'Complete and submit the Invention Disclosure Form (IDF) to ORIC with full technical details.'],
                        ['icon' => 'fa-search',         'color' => 'blue',   'title' => 'Prior Art Search',         'desc' => 'ORIC conducts a prior art search to determine patentability and novelty of the invention.'],
                        ['icon' => 'fa-file-alt',       'color' => 'purple', 'title' => 'Application Preparation',  'desc' => 'Our IP team prepares and reviews the patent application in collaboration with inventors.'],
                        ['icon' => 'fa-paper-plane',    'color' => 'amber',  'title' => 'Filing',                   'desc' => 'Application is filed with the Intellectual Property Organization of Pakistan (IPO-Pakistan).'],
                        ['icon' => 'fa-certificate',   'color' => 'green',  'title' => 'Grant',                    'desc' => 'Upon successful examination, the patent is granted and published. Protection lasts 20 years.'],
                    ];
                    foreach ($steps as $i => $step):
                    $delay = ($i + 1) * 100;
                    ?>
                    <div class="flex gap-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 bg-<?php echo $step['color']; ?>-100 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <i class="fas <?php echo $step['icon']; ?> text-<?php echo $step['color']; ?>-700 text-sm"></i>
                            </div>
                            <?php if ($i < count($steps) - 1): ?>
                            <div class="w-0.5 bg-gray-200 flex-1 my-1"></div>
                            <?php endif; ?>
                        </div>
                        <div class="pb-8">
                            <h4 class="font-bold text-gray-800 mb-1 font-poppins">Step <?php echo $i + 1; ?>: <?php echo $step['title']; ?></h4>
                            <p class="text-gray-600 text-sm"><?php echo $step['desc']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="content-section bg-green-700 text-white" aria-label="Get Started">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-4 font-poppins" data-aos="fade-up">Ready to Protect Your Innovation?</h2>
                <p class="text-green-100 mb-8 max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Our IP team will guide you through every step — from disclosure to grant. Submit your invention today.
                </p>
                <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="../contact.php?subject=Invention+Disclosure"
                       class="inline-flex items-center bg-white text-green-700 px-6 py-3 rounded-lg font-bold hover:bg-green-50 transition btn-hover">
                        <i class="fas fa-file-alt mr-2"></i>Submit Invention Disclosure
                    </a>
                    <a href="../research/patents.php"
                       class="inline-flex items-center border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-green-600 transition btn-hover">
                        <i class="fas fa-certificate mr-2"></i>View Patent Portfolio
                    </a>
                </div>
                <p class="text-green-200 text-sm mt-6" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-phone mr-2"></i>For urgent queries contact our IPR Officer:
                    <a href="mailto:ipr@uaf.edu.pk" class="underline hover:text-white ml-1">ipr@uaf.edu.pk</a>
                </p>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>

