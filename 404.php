<?php
http_response_code(404);
$page_title = 'Page Not Found';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main id="main-content">
    <section class="min-h-screen flex items-center bg-gray-50 py-20" aria-label="404 Not Found">
        <div class="container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <div class="text-9xl font-bold text-green-200 font-poppins select-none mb-4">404</div>
                <div class="w-24 h-1 bg-green-600 mx-auto mb-8 rounded"></div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-poppins">Page Not Found</h1>
                <p class="text-gray-600 text-lg max-w-md mx-auto mb-10">
                    The page you're looking for doesn't exist or has been moved.
                    Try searching, or use one of the links below.
                </p>

                <!-- Search box -->
                <form action="search.php" method="GET" class="max-w-md mx-auto mb-10">
                    <div class="flex shadow-md rounded-lg overflow-hidden">
                        <input type="text" name="q" placeholder="Search ORIC..."
                            class="flex-1 px-5 py-3 border-0 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800">
                        <button type="submit" class="bg-green-700 text-white px-6 py-3 hover:bg-green-600 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Quick links -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    <a href="index.php" class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition border border-gray-100 flex flex-col items-center gap-2 text-gray-700 hover:text-green-700">
                        <i class="fas fa-home text-green-600 text-xl"></i>
                        <span class="text-sm font-medium">Home</span>
                    </a>
                    <a href="research/publications.php" class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition border border-gray-100 flex flex-col items-center gap-2 text-gray-700 hover:text-green-700">
                        <i class="fas fa-book text-green-600 text-xl"></i>
                        <span class="text-sm font-medium">Publications</span>
                    </a>
                    <a href="funding/hec-grants.php" class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition border border-gray-100 flex flex-col items-center gap-2 text-gray-700 hover:text-green-700">
                        <i class="fas fa-search-dollar text-green-600 text-xl"></i>
                        <span class="text-sm font-medium">Funding</span>
                    </a>
                    <a href="contact.php" class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition border border-gray-100 flex flex-col items-center gap-2 text-gray-700 hover:text-green-700">
                        <i class="fas fa-envelope text-green-600 text-xl"></i>
                        <span class="text-sm font-medium">Contact</span>
                    </a>
                </div>

                <div class="mt-10">
                    <a href="javascript:history.back()" class="text-green-700 hover:text-green-600 font-medium transition">
                        <i class="fas fa-arrow-left mr-2"></i>Go Back
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
