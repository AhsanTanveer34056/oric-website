<?php
header('Location: downloads.php', true, 301);
exit;

$forms = [
    ['name' => 'Project Proposal Form', 'code' => 'ORIC-F-001'],
    ['name' => 'Invention Disclosure Form', 'code' => 'ORIC-F-002'],
    ['name' => 'Ethics Approval Application', 'code' => 'ORIC-F-003'],
    ['name' => 'Travel Request Form', 'code' => 'ORIC-F-004'],
    ['name' => 'Equipment Purchase Request', 'code' => 'ORIC-F-005'],
    ['name' => 'Project Completion Report', 'code' => 'ORIC-F-006'],
    ['name' => 'Fund Utilization Certificate', 'code' => 'ORIC-F-007'],
    ['name' => 'No Objection Certificate', 'code' => 'ORIC-F-008'],
];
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
                        <li class="breadcrumb-item active" aria-current="page">Forms & Templates</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Forms & Templates</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Download official ORIC forms
                </p>
            </div>
        </div>
    </section>

    <!-- Forms List -->
    <section class="content-section bg-gray-50" aria-label="Forms">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-xl shadow-md overflow-hidden max-w-4xl mx-auto" data-aos="fade-up">
                <table class="w-full">
                    <thead class="bg-green-700 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left">Form Name</th>
                            <th class="px-6 py-4 text-left">Form Code</th>
                            <th class="px-6 py-4 text-center">Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($forms as $index => $form): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800"><?php echo htmlspecialchars($form['name']); ?></td>
                            <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($form['code']); ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="downloads.php" class="text-green-700 hover:text-green-800" title="<?php echo htmlspecialchars($form['name']); ?>">
                                    <i class="fas fa-download text-xl"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
