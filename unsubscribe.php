<?php
/**
 * Newsletter Unsubscribe Handler
 * Accepts ?token=<hex64> — validates via hash_equals(), never redirects on bad token
 * to avoid user-enumeration via timing or redirect destination.
 */

require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$token   = trim($_GET['token'] ?? '');
$success = false;
$error   = '';

if ($token === '' || strlen($token) !== 64 || !ctype_xdigit($token)) {
    $error = 'Invalid or missing unsubscribe link. Please check your email and try again.';
} else {
    try {
        $row = fetchOne(
            "SELECT id, status, unsubscribe_token FROM newsletter_subscribers WHERE unsubscribe_token = :token",
            [':token' => $token]
        );

        // hash_equals prevents timing attacks even though we already filtered by token in the query
        if ($row && hash_equals((string) $row['unsubscribe_token'], $token)) {
            if ($row['status'] === 'unsubscribed') {
                $success = true; // idempotent
            } else {
                update(
                    'newsletter_subscribers',
                    ['status' => 'unsubscribed', 'unsubscribe_token' => null],
                    'id = :id',
                    [':id' => $row['id']]
                );
                $success = true;
            }
        } else {
            $error = 'This unsubscribe link is invalid or has already been used.';
        }
    } catch (Exception $e) {
        error_log('Unsubscribe error: ' . $e->getMessage());
        $error = 'Something went wrong. Please try again later or contact us directly.';
    }
}

$page_title = 'Unsubscribe';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main id="main-content">
    <section class="page-header text-white" aria-label="Page Header">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-poppins" data-aos="fade-up">
                    Newsletter Unsubscribe
                </h1>
            </div>
        </div>
    </section>

    <section class="content-section bg-gray-50" aria-label="Unsubscribe Result">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto bg-white rounded-xl shadow-md p-10 text-center" data-aos="fade-up">
                <?php if ($success): ?>
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3 font-poppins">Successfully Unsubscribed</h2>
                    <p class="text-gray-600 mb-6">
                        You have been removed from our mailing list. You will no longer receive newsletter emails from ORIC UAF.
                    </p>
                    <p class="text-gray-500 text-sm mb-8">
                        Changed your mind? You can re-subscribe at any time from our homepage.
                    </p>
                    <a href="index.php" class="inline-block bg-green-700 hover:bg-green-600 text-white px-8 py-3 rounded-lg font-medium transition">
                        Return to Homepage
                    </a>
                <?php else: ?>
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-exclamation-circle text-red-500 text-3xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3 font-poppins">Unsubscribe Failed</h2>
                    <p class="text-gray-600 mb-8">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                    <a href="contact.php" class="inline-block bg-green-700 hover:bg-green-600 text-white px-8 py-3 rounded-lg font-medium transition">
                        Contact Us
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>