<?php
http_response_code(500);
$page_title = 'Server Error';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main id="main-content">
    <section class="min-h-screen flex items-center bg-gray-50 py-20" aria-label="500 Server Error">
        <div class="container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <div class="text-9xl font-bold text-red-200 font-poppins select-none mb-4">500</div>
                <div class="w-24 h-1 bg-red-500 mx-auto mb-8 rounded"></div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-poppins">Internal Server Error</h1>
                <p class="text-gray-600 text-lg max-w-md mx-auto mb-10">
                    Something went wrong on our end. Our team has been notified and we're working to fix it.
                    Please try again in a few minutes.
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-2xl mx-auto mb-10" data-aos="fade-up" data-aos-delay="100">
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

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="javascript:location.reload()" class="inline-flex items-center bg-green-700 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-600 transition">
                        <i class="fas fa-redo mr-2"></i>Try Again
                    </a>
                    <a href="javascript:history.back()" class="inline-flex items-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-medium hover:bg-gray-50 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Go Back
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>