<?php
$page_title = 'About ORIC';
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
                        <li class="breadcrumb-item active" aria-current="page">About ORIC</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">About ORIC</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Driving research excellence and innovation at the University of Agriculture, Faisalabad
                </p>
            </div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="content-section bg-white" aria-label="Introduction">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <h2 class="section-title text-3xl font-bold text-gray-800 font-poppins">Who We Are</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        The Office of Research, Innovation & Commercialization (ORIC) at the University of Agriculture, Faisalabad 
                        serves as the central hub for all research-related activities. Established with the vision of transforming 
                        UAF into a world-class research university, ORIC facilitates and promotes research excellence across all 
                        faculties and disciplines.
                    </p>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        We work closely with faculty members, students, industry partners, and government agencies to create an 
                        ecosystem that nurtures innovation, protects intellectual property, and translates research outcomes into 
                        commercial products and services that benefit society.
                    </p>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Our team of dedicated professionals provides comprehensive support throughout the research lifecycle, 
                        from proposal development and funding acquisition to project management, technology transfer, and 
                        commercialization.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="introduction.php" class="inline-flex items-center bg-green-700 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition btn-hover">
                            <i class="fas fa-info-circle mr-2"></i>Learn More
                        </a>
                        <a href="oric-team.php" class="inline-flex items-center border-2 border-green-700 text-green-700 px-6 py-3 rounded-lg hover:bg-green-700 hover:text-white transition btn-hover">
                            <i class="fas fa-users mr-2"></i>Meet Our Team
                        </a>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <div class="relative">
                        <div class="rounded-xl shadow-lg w-full overflow-hidden" style="background: linear-gradient(135deg, #14532d 0%, #16a34a 60%, #bbf7d0 100%); min-height: 320px; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:1rem; padding:2rem;">
                            <div style="width:80px;height:80px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-university" style="font-size:2.5rem;color:rgba(255,255,255,0.8);"></i>
                            </div>
                            <p style="color:rgba(255,255,255,0.7);font-size:0.875rem;text-align:center;">UAF ORIC</p>
                        </div>
                        <div class="absolute -bottom-6 -left-6 bg-green-700 text-white p-6 rounded-xl shadow-lg">
                            <div class="text-3xl font-bold">15+</div>
                            <div class="text-sm text-green-100">Years of Excellence</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="content-section bg-gray-50" aria-label="Quick Links">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Explore About ORIC</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Learn more about our mission, team, and organizational structure</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Introduction -->
                <a href="introduction.php" class="policy-card group" data-aos="fade-up" data-aos-delay="100">
                    <div class="policy-icon bg-green-100 group-hover:bg-green-700 transition-colors">
                        <i class="fas fa-building text-green-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-green-700 transition-colors">Introduction</h3>
                    <p class="text-gray-600 text-sm">Learn about ORIC's establishment, history, and role in promoting research at UAF.</p>
                    <span class="inline-flex items-center text-green-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>

                <!-- Vision & Mission -->
                <a href="vision-mission.php" class="policy-card group" data-aos="fade-up" data-aos-delay="200">
                    <div class="policy-icon bg-blue-100 group-hover:bg-blue-700 transition-colors">
                        <i class="fas fa-bullseye text-blue-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-blue-700 transition-colors">Vision & Mission</h3>
                    <p class="text-gray-600 text-sm">Discover our strategic vision and mission to transform research at UAF.</p>
                    <span class="inline-flex items-center text-blue-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>

                <!-- ORIC Team -->
                <a href="oric-team.php" class="policy-card group" data-aos="fade-up" data-aos-delay="300">
                    <div class="policy-icon bg-purple-100 group-hover:bg-purple-700 transition-colors">
                        <i class="fas fa-users text-purple-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-purple-700 transition-colors">ORIC Team</h3>
                    <p class="text-gray-600 text-sm">Meet our dedicated team of professionals working to advance research.</p>
                    <span class="inline-flex items-center text-purple-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>

                <!-- Organogram -->
                <a href="organogram.php" class="policy-card group" data-aos="fade-up" data-aos-delay="400">
                    <div class="policy-icon bg-amber-100 group-hover:bg-amber-700 transition-colors">
                        <i class="fas fa-sitemap text-amber-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-amber-700 transition-colors">Organogram</h3>
                    <p class="text-gray-600 text-sm">View our organizational structure and reporting hierarchy.</p>
                    <span class="inline-flex items-center text-amber-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>

                <!-- Functions -->
                <a href="functions.php" class="policy-card group" data-aos="fade-up" data-aos-delay="500">
                    <div class="policy-icon bg-rose-100 group-hover:bg-rose-700 transition-colors">
                        <i class="fas fa-tasks text-rose-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-rose-700 transition-colors">Functions & Responsibilities</h3>
                    <p class="text-gray-600 text-sm">Explore the key functions and responsibilities of ORIC at UAF.</p>
                    <span class="inline-flex items-center text-rose-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>

                <!-- Contact -->
                <a href="../contact.php" class="policy-card group" data-aos="fade-up" data-aos-delay="600">
                    <div class="policy-icon bg-teal-100 group-hover:bg-teal-700 transition-colors">
                        <i class="fas fa-envelope text-teal-700 group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 font-poppins group-hover:text-teal-700 transition-colors">Contact Us</h3>
                    <p class="text-gray-600 text-sm">Get in touch with us for any inquiries or collaboration opportunities.</p>
                    <span class="inline-flex items-center text-teal-700 mt-4 font-medium">
                        Read More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Key Achievements -->
    <section class="content-section bg-white" aria-label="Key Achievements">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Our Achievements</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Milestones we've reached in our journey of research excellence</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-green-50 rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-award text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-green-700 mb-1">500+</div>
                    <p class="text-gray-600 text-sm">Research Projects</p>
                </div>
                <div class="text-center p-6 bg-blue-50 rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-certificate text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-blue-700 mb-1">50+</div>
                    <p class="text-gray-600 text-sm">Patents Filed</p>
                </div>
                <div class="text-center p-6 bg-purple-50 rounded-xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-purple-700 mb-1">100+</div>
                    <p class="text-gray-600 text-sm">Industry Partners</p>
                </div>
                <div class="text-center p-6 bg-amber-50 rounded-xl" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-amber-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-rupee-sign text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-amber-700 mb-1">2.5B+</div>
                    <p class="text-gray-600 text-sm">PKR Funding Raised</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
