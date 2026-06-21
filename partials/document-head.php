<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../cms/database/db.php';

if (!isset($content) || !is_array($content)) {
    $content = [];
    $rows = db_fetch_all("SELECT content_key, content_value FROM site_content");
    foreach ($rows as $row) {
        $content[$row['content_key']] = $row['content_value'];
    }
}

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$siteUrl = 'https://www.isotechph.com';
$pageTitle = $PageTitle ?? 'ISO Consultants Philippines | 100% Audit Success Rate';
$metaDescription = $MetaDescription ?? 'Premier ISO consulting firm in the Philippines. We specialize in ISO 9001, 14001, 45001, and Data Privacy compliance with a verified 100% first-pass rate.';
$ogImage = $OgImage ?? 'hero.webp';
$testimonialSchemaItems = [];
foreach (db_fetch_all("SELECT quote, author_name, author_role FROM testimonials ORDER BY display_order ASC, id DESC LIMIT 5") as $testimonial) {
    $testimonialSchemaItems[] = [
        '@type' => 'Review',
        'reviewBody' => $testimonial['quote'],
        'author' => [
            '@type' => 'Person',
            'name' => $testimonial['author_name'],
            'jobTitle' => $testimonial['author_role'],
        ],
        'itemReviewed' => [
            '@type' => 'ProfessionalService',
            'name' => 'ISOTECHPH',
        ],
    ];
}
?>
<!doctype html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($metaDescription); ?>" />
    <meta name="keywords" content="ISO Consultant Philippines, ISO 9001 certification, Data Privacy Act compliance, Safety Audit Philippines, ISO training" />
    <meta name="author" content="ISO Consultants PH" />

    <link rel="canonical" href="<?php echo e($siteUrl . $requestUri); ?>" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo e($siteUrl . $requestUri); ?>" />
    <meta property="og:title" content="<?php echo e($pageTitle); ?>" />
    <meta property="og:description" content="<?php echo e($metaDescription); ?>" />
    <meta property="og:image" content="<?php echo e($siteUrl . '/assets/img/' . $ogImage); ?>" />

    <link rel="icon" type="image/png" href="/assets/img/favicon.webp" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        if (localStorage.getItem("theme") === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        inter: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXXXX');
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ProfessionalService",
            "name": "ISOTECHPH",
            "image": "<?php echo e($siteUrl . '/assets/img/' . $ogImage); ?>",
            "url": "<?php echo e($siteUrl . '/'); ?>",
            "telephone": "<?php echo e(content_value($content, 'contact_phone', '+639171234567')); ?>",
            "email": "<?php echo e(content_value($content, 'contact_email', 'consult@iso-services.ph')); ?>",
            "priceRange": "$$",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "<?php echo e(content_value($content, 'contact_address', 'Unit 402, Business Tower, Makati City')); ?>",
                "addressCountry": "PH"
            },
            "description": "<?php echo e($metaDescription); ?>",
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "5.0",
                "reviewCount": "<?php echo e(content_value($content, 'stat_audits', '500')); ?>"
            },
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "ISO Consulting Services",
                "itemListElement": [{
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "ISO 9001 Quality Management Consulting"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Data Privacy Act (RA 10173) Compliance"
                        }
                    }
                ]
            }
        }
    </script>

    <?php if (!empty($testimonialSchemaItems)): ?>
        <script type="application/ld+json">
            <?php echo json_encode([
                '@context' => 'https://schema.org',
                '@graph' => $testimonialSchemaItems,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
        </script>
    <?php endif; ?>
</head>
