<?php
$page_title = 'Privacy Policy';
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
                        <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Privacy Policy</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    How we collect, use, and protect your information
                </p>
            </div>
        </div>
    </section>

    <section class="content-section bg-white" aria-label="Privacy Policy Content">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto prose prose-lg">
                <div class="bg-gray-50 p-6 rounded-xl mb-8" data-aos="fade-up">
                    <p class="text-gray-600 text-sm"><strong>Last Updated:</strong> <?php echo date('F j, Y'); ?></p>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-poppins">1. Information We Collect</h2>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
                        <p class="text-gray-600 mb-4">The Office of Research, Innovation & Commercialization (ORIC) at the University of Agriculture, Faisalabad collects the following types of information:</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-check text-green-600 mr-3 mt-1"></i><span><strong>Contact Information:</strong> Name, email address, phone number when you submit forms</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-green-600 mr-3 mt-1"></i><span><strong>Newsletter Data:</strong> Email address when you subscribe to our newsletter</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-green-600 mr-3 mt-1"></i><span><strong>Usage Data:</strong> Pages visited, time spent, browser information for analytics</span></li>
                            <li class="flex items-start"><i class="fas fa-check text-green-600 mr-3 mt-1"></i><span><strong>Research Submissions:</strong> Project details, publications, and related academic data</span></li>
                        </ul>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-poppins">2. How We Use Your Information</h2>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-angle-right text-green-600 mr-3 mt-1"></i><span>To respond to your inquiries and provide research support</span></li>
                            <li class="flex items-start"><i class="fas fa-angle-right text-green-600 mr-3 mt-1"></i><span>To send newsletter updates about funding opportunities and events</span></li>
                            <li class="flex items-start"><i class="fas fa-angle-right text-green-600 mr-3 mt-1"></i><span>To process research project proposals and submissions</span></li>
                            <li class="flex items-start"><i class="fas fa-angle-right text-green-600 mr-3 mt-1"></i><span>To improve our website and services through analytics</span></li>
                        </ul>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-poppins">3. Data Protection</h2>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
                        <p class="text-gray-600 mb-4">We implement appropriate security measures to protect your personal information against unauthorized access, alteration, or destruction. This includes:</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>Secure server infrastructure</span></li>
                            <li class="flex items-start"><i class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>CSRF protection on all forms</span></li>
                            <li class="flex items-start"><i class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>Input sanitization and validation</span></li>
                            <li class="flex items-start"><i class="fas fa-shield-alt text-green-600 mr-3 mt-1"></i><span>Regular security reviews</span></li>
                        </ul>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-poppins">4. Your Rights</h2>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
                        <p class="text-gray-600 mb-4">You have the right to:</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span>Request access to your personal data</span></li>
                            <li class="flex items-start"><i class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span>Request correction of inaccurate data</span></li>
                            <li class="flex items-start"><i class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span>Request deletion of your data</span></li>
                            <li class="flex items-start"><i class="fas fa-user-shield text-green-600 mr-3 mt-1"></i><span>Unsubscribe from our newsletter at any time</span></li>
                        </ul>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-poppins">5. Contact Us</h2>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
                        <p class="text-gray-600">For any questions regarding this privacy policy, please contact us at:</p>
                        <p class="text-gray-800 font-medium mt-2"><i class="fas fa-envelope text-green-600 mr-2"></i><a href="mailto:oric@uaf.edu.pk" class="text-green-700 hover:underline">oric@uaf.edu.pk</a></p>
                        <p class="text-gray-800 font-medium mt-1"><i class="fas fa-phone text-green-600 mr-2"></i>+92 41 920 0161</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
