<?php
$page_title = 'Terms of Service';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main id="main-content">
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Terms of Service</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Terms of Service</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Terms and conditions for using the ORIC website
                </p>
            </div>
        </div>
    </section>

    <section class="content-section bg-white" aria-label="Terms Content">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-gray-50 p-6 rounded-xl mb-8" data-aos="fade-up">
                    <p class="text-gray-600 text-sm"><strong>Effective Date:</strong> <?php echo date('F j, Y'); ?></p>
                </div>

                <div class="space-y-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">1</span>
                            Acceptance of Terms
                        </h2>
                        <p class="text-gray-600 pl-11">By accessing and using the ORIC website (oric.uaf.edu.pk), you accept and agree to be bound by these terms and conditions. If you do not agree, please do not use this website.</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">2</span>
                            Use of Website
                        </h2>
                        <div class="pl-11">
                            <p class="text-gray-600 mb-3">This website is provided for informational and official purposes related to research, innovation, and commercialization activities at the University of Agriculture, Faisalabad. You agree to:</p>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start"><i class="fas fa-check text-green-600 mr-2 mt-1"></i><span>Use the website only for lawful purposes</span></li>
                                <li class="flex items-start"><i class="fas fa-check text-green-600 mr-2 mt-1"></i><span>Not attempt to gain unauthorized access to any system</span></li>
                                <li class="flex items-start"><i class="fas fa-check text-green-600 mr-2 mt-1"></i><span>Provide accurate information when submitting forms</span></li>
                                <li class="flex items-start"><i class="fas fa-check text-green-600 mr-2 mt-1"></i><span>Respect intellectual property rights of all content</span></li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">3</span>
                            Intellectual Property
                        </h2>
                        <p class="text-gray-600 pl-11">All content on this website, including text, graphics, logos, and data, is the property of the University of Agriculture, Faisalabad, and is protected by applicable intellectual property laws. Unauthorized reproduction or distribution is prohibited.</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">4</span>
                            Research Data & Submissions
                        </h2>
                        <p class="text-gray-600 pl-11">Research data, project proposals, and publications submitted through this website are handled in accordance with UAF's research policies. Researchers retain their intellectual property rights as specified in the UAF IPR Policy.</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">5</span>
                            Limitation of Liability
                        </h2>
                        <p class="text-gray-600 pl-11">ORIC and the University of Agriculture, Faisalabad, shall not be liable for any direct, indirect, or consequential damages arising from the use of this website. Information is provided "as is" without warranties of any kind.</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800 mb-3 font-poppins flex items-center">
                            <span class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-sm mr-3">6</span>
                            Contact
                        </h2>
                        <div class="pl-11">
                            <p class="text-gray-600 mb-3">For questions about these terms, contact us:</p>
                            <p class="text-gray-800 font-medium"><i class="fas fa-envelope text-green-600 mr-2"></i><a href="mailto:oric@uaf.edu.pk" class="text-green-700 hover:underline">oric@uaf.edu.pk</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
