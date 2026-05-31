<?php
$page_title = 'Vision & Mission';
include '../includes/header.php';
include '../includes/navbar.php';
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
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">About ORIC</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Vision & Mission</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Vision & Mission</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Our strategic direction and commitment to excellence
                </p>
            </div>
        </div>
    </section>

    <!-- Vision Section -->
    <section class="content-section bg-white" aria-label="Our Vision">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <div class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-eye mr-2"></i>Our Vision
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-6 font-poppins">Transforming Research at UAF</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed text-lg">
                        To establish the University of Agriculture, Faisalabad as a globally recognized center of excellence 
                        in agricultural research, innovation, and technology transfer, contributing significantly to national 
                        food security and sustainable development.
                    </p>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        We envision a future where UAF's research directly impacts the lives of farmers, drives agricultural 
                        innovation, and positions Pakistan as a leader in sustainable agricultural practices.
                    </p>
                    <div class="flex items-center text-green-700 font-medium">
                        <i class="fas fa-quote-left mr-2 text-2xl opacity-50"></i>
                        <span>Research for Impact, Innovation for Progress</span>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <div class="rounded-xl shadow-lg w-full overflow-hidden" style="background: linear-gradient(135deg, #14532d 0%, #16a34a 60%, #bbf7d0 100%); min-height: 320px; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:1rem; padding:2rem;">
                        <div style="width:80px;height:80px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-eye" style="font-size:2.5rem;color:rgba(255,255,255,0.8);"></i>
                        </div>
                        <p style="color:rgba(255,255,255,0.7);font-size:0.875rem;text-align:center;">Upload a vision image via the admin panel</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="content-section bg-gray-50" aria-label="Our Mission">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1" data-aos="fade-right">
                    <div class="rounded-xl shadow-lg w-full overflow-hidden" style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #bfdbfe 100%); min-height: 320px; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:1rem; padding:2rem;">
                        <div style="width:80px;height:80px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-bullseye" style="font-size:2.5rem;color:rgba(255,255,255,0.8);"></i>
                        </div>
                        <p style="color:rgba(255,255,255,0.7);font-size:0.875rem;text-align:center;">Upload a mission image via the admin panel</p>
                    </div>
                </div>
                <div class="order-1 lg:order-2" data-aos="fade-left">
                    <div class="inline-block bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-bullseye mr-2"></i>Our Mission
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-6 font-poppins">Our Commitment</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        To foster a vibrant research culture at UAF by providing comprehensive support to faculty and students, 
                        facilitating access to funding opportunities, protecting intellectual property, and promoting the 
                        commercialization of research outcomes.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-check text-green-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Enable Quality Research</h4>
                                <p class="text-gray-600 text-sm">Provide resources and support for high-impact research</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-check text-blue-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Build Partnerships</h4>
                                <p class="text-gray-600 text-sm">Connect academia with industry and government</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-purple-100 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-check text-purple-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Protect IP Rights</h4>
                                <p class="text-gray-600 text-sm">Safeguard intellectual property and innovations</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-amber-100 p-2 rounded-lg mr-4 flex-shrink-0">
                                <i class="fas fa-check text-amber-700"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Drive Commercialization</h4>
                                <p class="text-gray-600 text-sm">Translate research into marketable products</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="content-section bg-white" aria-label="Core Values">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Core Values</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">The principles that guide our work and define our culture</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-award text-green-700 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Excellence</h3>
                    <p class="text-gray-600 text-sm">Striving for the highest standards in everything we do</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-blue-700 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Integrity</h3>
                    <p class="text-gray-600 text-sm">Maintaining ethical standards and transparency</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-purple-700 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Collaboration</h3>
                    <p class="text-gray-600 text-sm">Working together to achieve common goals</p>
                </div>
                <div class="text-center p-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-amber-700 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Innovation</h3>
                    <p class="text-gray-600 text-sm">Embracing creativity and new ideas</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Strategic Goals -->
    <section class="content-section bg-gray-50" aria-label="Strategic Goals">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Strategic Goals 2025-2030</h2>
                    <p class="text-gray-600">Our roadmap for the next five years</p>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-start" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-green-700 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mr-6 flex-shrink-0">1</div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Increase Research Output</h3>
                            <p class="text-gray-600">Double the number of high-impact publications and research projects by 2030</p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-start" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-blue-700 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mr-6 flex-shrink-0">2</div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Expand Industry Partnerships</h3>
                            <p class="text-gray-600">Establish 50 new industry partnerships for collaborative research</p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-start" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-purple-700 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mr-6 flex-shrink-0">3</div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Enhance Innovation Ecosystem</h3>
                            <p class="text-gray-600">Support 100 startups and incubate 50 innovative technologies</p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-start" data-aos="fade-up" data-aos-delay="400">
                        <div class="bg-amber-700 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg mr-6 flex-shrink-0">4</div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins">Secure International Funding</h3>
                            <p class="text-gray-600">Attract PKR 5 billion in international research grants</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
