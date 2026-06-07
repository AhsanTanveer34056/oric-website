<?php
$page_title = 'Organogram';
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
                        <li class="breadcrumb-item active" aria-current="page">Organogram</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Organogram</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Organizational structure of ORIC at UAF
                </p>
            </div>
        </div>
    </section>

    <!-- Organogram Section -->
    <section class="content-section bg-white" aria-label="Organogram">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Organizational Structure</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Hierarchy and reporting structure of ORIC</p>
            </div>

            <!-- Organogram Visual -->
            <div class="max-w-5xl mx-auto">
                <!-- Level 1: Vice Chancellor -->
                <div class="flex justify-center mb-8" data-aos="fade-down">
                    <div class="bg-green-700 text-white p-6 rounded-xl shadow-lg text-center w-72">
                        <i class="fas fa-user-tie text-4xl mb-3"></i>
                        <h3 class="text-lg font-bold font-poppins">Vice Chancellor</h3>
                        <p class="text-green-200 text-sm">University of Agriculture, Faisalabad</p>
                    </div>
                </div>

                <!-- Connector -->
                <div class="flex justify-center mb-8">
                    <div class="w-0.5 h-8 bg-green-700"></div>
                </div>

                <!-- Level 2: Director ORIC -->
                <div class="flex justify-center mb-8" data-aos="fade-down" data-aos-delay="100">
                    <div class="bg-green-700 text-white p-6 rounded-xl shadow-lg text-center w-72">
                        <i class="fas fa-user-tie text-4xl mb-3"></i>
                        <h3 class="text-lg font-bold font-poppins">Director ORIC</h3>
                        <p class="text-green-200 text-sm">Office of Research, Innovation & Commercialization</p>
                    </div>
                </div>

                <!-- Connector -->
                <div class="flex justify-center mb-8">
                    <div class="w-0.5 h-8 bg-green-600"></div>
                </div>

                <!-- Level 3: Deputy Directors -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 max-w-3xl mx-auto">
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-blue-600 text-white p-5 rounded-xl shadow-lg text-center w-64">
                            <i class="fas fa-flask text-3xl mb-2"></i>
                            <h3 class="text-base font-bold font-poppins">Deputy Director (Research)</h3>
                            <p class="text-blue-200 text-xs mt-1">Research Coordination & Management</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-purple-600 text-white p-5 rounded-xl shadow-lg text-center w-64">
                            <i class="fas fa-lightbulb text-3xl mb-2"></i>
                            <h3 class="text-base font-bold font-poppins">Deputy Director (Innovation)</h3>
                            <p class="text-purple-200 text-xs mt-1">Innovation & Commercialization</p>
                        </div>
                    </div>
                </div>

                <!-- Connector Lines -->
                <div class="hidden md:flex justify-center mb-8 max-w-3xl mx-auto">
                    <div class="w-1/2 flex justify-center relative">
                        <div class="absolute w-0.5 h-8 bg-blue-600"></div>
                    </div>
                    <div class="w-1/2 flex justify-center relative">
                        <div class="absolute w-0.5 h-8 bg-purple-600"></div>
                    </div>
                </div>

                <!-- Level 4: Managers -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="400">
                        <div class="bg-blue-500 text-white p-4 rounded-lg shadow text-center w-full">
                            <i class="fas fa-project-diagram text-2xl mb-2"></i>
                            <h4 class="text-sm font-bold font-poppins">Manager</h4>
                            <p class="text-blue-200 text-xs">Research Projects</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="500">
                        <div class="bg-blue-500 text-white p-4 rounded-lg shadow text-center w-full">
                            <i class="fas fa-money-bill-wave text-2xl mb-2"></i>
                            <h4 class="text-sm font-bold font-poppins">Manager</h4>
                            <p class="text-blue-200 text-xs">Grants & Funding</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="600">
                        <div class="bg-purple-500 text-white p-4 rounded-lg shadow text-center w-full">
                            <i class="fas fa-cogs text-2xl mb-2"></i>
                            <h4 class="text-sm font-bold font-poppins">Manager</h4>
                            <p class="text-purple-200 text-xs">Technology Transfer</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="700">
                        <div class="bg-purple-500 text-white p-4 rounded-lg shadow text-center w-full">
                            <i class="fas fa-brain text-2xl mb-2"></i>
                            <h4 class="text-sm font-bold font-poppins">Manager</h4>
                            <p class="text-purple-200 text-xs">IP Management</p>
                        </div>
                    </div>
                </div>

                <!-- Level 5: Support Staff -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="800">
                        <div class="bg-gray-100 text-gray-700 p-3 rounded-lg shadow text-center w-full border border-gray-200">
                            <i class="fas fa-user text-xl mb-1 text-gray-500"></i>
                            <h4 class="text-xs font-bold font-poppins">Research Coordinators</h4>
                            <p class="text-gray-500 text-xs">Faculty-wise</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="900">
                        <div class="bg-gray-100 text-gray-700 p-3 rounded-lg shadow text-center w-full border border-gray-200">
                            <i class="fas fa-file-alt text-xl mb-1 text-gray-500"></i>
                            <h4 class="text-xs font-bold font-poppins">Grants Officers</h4>
                            <p class="text-gray-500 text-xs">Proposal Review</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="1000">
                        <div class="bg-gray-100 text-gray-700 p-3 rounded-lg shadow text-center w-full border border-gray-200">
                            <i class="fas fa-handshake text-xl mb-1 text-gray-500"></i>
                            <h4 class="text-xs font-bold font-poppins">Liaison Officers</h4>
                            <p class="text-gray-500 text-xs">Industry Linkages</p>
                        </div>
                    </div>
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="1100">
                        <div class="bg-gray-100 text-gray-700 p-3 rounded-lg shadow text-center w-full border border-gray-200">
                            <i class="fas fa-gavel text-xl mb-1 text-gray-500"></i>
                            <h4 class="text-xs font-bold font-poppins">IPR Officers</h4>
                            <p class="text-gray-500 text-xs">Patent Filing</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Functions Section -->
    <section class="content-section bg-gray-50" aria-label="Key Functions">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Key Functions by Department</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Responsibilities distributed across ORIC departments</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-flask text-blue-700 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 font-poppins">Research Division</h3>
                    </div>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
                            <span>Research project coordination</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
                            <span>Grant proposal development</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
                            <span>Funding opportunity identification</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
                            <span>Research ethics compliance</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
                            <span>Publication support</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-lightbulb text-purple-700 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 font-poppins">Innovation Division</h3>
                    </div>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Technology transfer</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Intellectual property management</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Startup incubation</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Industry partnerships</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-purple-500 mr-2 mt-1"></i>
                            <span>Commercialization support</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
