<?php
$page_title = 'Contact Us';
$no_cache = true; // page contains CSRF-protected forms
include 'includes/header.php';
include 'includes/navbar.php';

$contactAddress      = getSetting('contact_address',       'ORIC Building, University of Agriculture, Faisalabad, Punjab 38000, Pakistan');
$contactPhone        = getSetting('contact_phone',         '+92-41-9200161');
$contactEmail        = getSetting('contact_email',         'oric@uaf.edu.pk');
$directorEmail       = getSetting('contact_director_email','director.oric@uaf.edu.pk');
$directorName        = getSetting('contact_director_name', '');
$socialFacebook      = getSetting('social_facebook',       'https://facebook.com/uaf.official');
$socialTwitter       = getSetting('social_twitter',        'https://twitter.com/uaf_official');
$socialLinkedin      = getSetting('social_linkedin',       'https://linkedin.com/school/uaf');
$socialYoutube       = getSetting('social_youtube',        'https://youtube.com/uaf');
?>

<main id="main-content">
    <!-- Page Header -->
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav aria-label="Breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="hover:text-white transition">Home</a></li>
                        <li class="breadcrumb-separator">/</li>
                        <li class="breadcrumb-item active" aria-current="page">Contact</li>
                    </ol>
                </nav>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">Contact Us</h1>
                <p class="text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                    Get in touch with the ORIC team
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="content-section bg-gray-50" aria-label="Contact">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div data-aos="fade-right">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 font-poppins">Contact Information</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-green-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-map-marker-alt text-green-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">Address</h3>
                                <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($contactAddress)); ?></p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-blue-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-phone text-blue-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">Phone</h3>
                                <p class="text-gray-600"><?php echo htmlspecialchars($contactPhone); ?></p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-purple-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-envelope text-purple-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">Email</h3>
                                <p class="text-gray-600">
                                    <a href="mailto:<?php echo htmlspecialchars($contactEmail); ?>" class="hover:text-green-700 transition"><?php echo htmlspecialchars($contactEmail); ?></a><br>
                                    <a href="mailto:<?php echo htmlspecialchars($directorEmail); ?>" class="hover:text-green-700 transition"><?php echo htmlspecialchars($directorEmail); ?></a>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-amber-100 p-4 rounded-lg mr-4">
                                <i class="fas fa-clock text-amber-700 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">Office Hours</h3>
                                <p class="text-gray-600">Monday - Friday: 8:00 AM - 4:00 PM<br>
                                Saturday - Sunday: Closed</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="mt-8">
                        <h3 class="font-bold text-gray-800 mb-4">Follow Us</h3>
                        <div class="flex space-x-4">
                            <?php if ($socialFacebook): ?>
                            <a href="<?php echo htmlspecialchars($socialFacebook); ?>" target="_blank" rel="noopener" aria-label="UAF on Facebook"
                               class="w-10 h-10 bg-green-700 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($socialTwitter): ?>
                            <a href="<?php echo htmlspecialchars($socialTwitter); ?>" target="_blank" rel="noopener" aria-label="UAF on Twitter"
                               class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-400 transition">
                                <i class="fab fa-twitter" aria-hidden="true"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($socialLinkedin): ?>
                            <a href="<?php echo htmlspecialchars($socialLinkedin); ?>" target="_blank" rel="noopener" aria-label="UAF on LinkedIn"
                               class="w-10 h-10 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($socialYoutube): ?>
                            <a href="<?php echo htmlspecialchars($socialYoutube); ?>" target="_blank" rel="noopener" aria-label="UAF on YouTube"
                               class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-500 transition">
                                <i class="fab fa-youtube" aria-hidden="true"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div data-aos="fade-left">
                    <div class="bg-white p-8 rounded-xl shadow-md">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 font-poppins">Send us a Message</h2>
                        
                        <form id="contact-form" action="contact-submit.php" method="POST" data-validate>
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <div style="display:none !important; position:absolute; left:-9999px;" aria-hidden="true">
                                <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium" for="first_name">First Name</label>
                                    <input type="text" id="first_name" name="first_name" required
                                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium" for="last_name">Last Name</label>
                                    <input type="text" id="last_name" name="last_name" required
                                        class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2 font-medium" for="email">Email Address</label>
                                <input type="email" id="email" name="email" required
                                    class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2 font-medium" for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone"
                                    class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2 font-medium" for="subject">Subject</label>
                                <select id="subject" name="subject" class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Research Collaboration">Research Collaboration</option>
                                    <option value="Funding Opportunity">Funding Opportunity</option>
                                    <option value="Event Registration">Event Registration</option>
                                    <option value="Technical Support">Technical Support</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2 font-medium" for="message">Message</label>
                                <textarea id="message" name="message" rows="5" required
                                    class="form-input w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-green-700 text-white font-bold py-3 rounded-lg hover:bg-green-600 transition btn-hover">
                                <i class="fas fa-paper-plane mr-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Contacts -->
    <section class="content-section bg-white" aria-label="Team Contacts">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 font-poppins">Key Contacts</h2>
                <p class="text-gray-600">Reach out to specific team members</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-tie text-green-700 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Director ORIC</h3>
                    <?php if ($directorName): ?><p class="text-gray-600 text-sm mb-2"><?php echo htmlspecialchars($directorName); ?></p><?php endif; ?>
                    <a href="mailto:<?php echo htmlspecialchars($directorEmail); ?>" class="text-green-700 text-sm hover:underline"><?php echo htmlspecialchars($directorEmail); ?></a>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-flask text-blue-700 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Research Coordinator</h3>
                    <p class="text-gray-600 text-sm mb-2">Dr. Sarah Ahmad</p>
                    <a href="mailto:dd.research@uaf.edu.pk" class="text-blue-700 text-sm hover:underline">dd.research@uaf.edu.pk</a>
                </div>
                <div class="bg-gray-50 p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-purple-700 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Innovation Manager</h3>
                    <p class="text-gray-600 text-sm mb-2">Dr. Kamran Hussain</p>
                    <a href="mailto:manager.ic@uaf.edu.pk" class="text-purple-700 text-sm hover:underline">manager.ic@uaf.edu.pk</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
