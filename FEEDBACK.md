# ISOTECHPH Capstone Project: Recommendations & Enhancements Checklist

This document tracks the implementation status of the "Recommendations for Enhancement" outlined for Group 4.

## Trust & Credibility
- [x] **Add case study pages with downloadable PDF summaries.** (Implemented using FPDF in the CMS portfolio module).
- [x] **Include video testimonials alongside text quotes.** (Added `video_url` column to the `testimonials` database table and integrated it into the CMS).
- [x] **Implement trust badges (e.g., ISO, NPC, SEC certifications visibly displayed).** (Managed dynamically via the `about_logos` table and the CMS).

## User Engagement
- [x] **Add a chatbot for instant Q&A about ISO processes.** (Integrated Crisp Chat widget Note: Manage the Trial Period),
- [x] **Include a FAQ accordion on each service page.** (Added `services.php` with a Service FAQs section managed dynamically via the `faqs` table; Home still includes the same FAQ module.)
- [x] **Implement interactive checklists for audit readiness.** (Built the 'Interactive Audit Checklists' feature, managed via the `audit_checklist` table).

## Lead Conversion
- [x] **Add CTA buttons linked to schedule a free consultation.** (Implemented throughout the UI).
- [x] **Include a live chat option during business hours.** (Covered by the Crisp Chat integration).
- [x] **Implement email automation for follow-ups after form submission.** (Successfully integrated PHPMailer and Mailtrap via `process_contact.php`).

## Performance & SEO
- [x] **Ensure all images are WebP format for faster loading.** (Bundled images are WebP, and CMS uploads now accept only verified WebP files.)
- [x] **Implement schema markup for services and testimonials.** (ProfessionalService/service offer schema and testimonial Review JSON-LD are emitted from `partials/document-head.php`.)
- [x] **Add a blog section for ISO updates, tips, and industry news.** (Added `blog_posts` table, public `blog.php`, CMS Blog module, and seeded starter posts.)

## Accessibility
- [x] **Ensure WCAG 2.1 AA compliance (keyboard navigation, alt text, contrast ratios).** (Improved semantic labels, focus states, alt text, keyboard-friendly controls, and visible read-aloud support; final certification still requires a formal audit.)
- [x] **Provide text-to-speech option for key content.** (Added a site-wide Read Page control powered by the browser SpeechSynthesis API.)

## Analytics & Feedback
- [x] **Integrate Google Analytics 4 with event tracking for form submissions and clicks.** (GA4 base script is present and `assets/app.js` now sends events for form submits, CTA clicks, case-study downloads, gallery filters, theme toggles, and text-to-speech usage.)
- [x] **Add a post-service feedback form to collect client satisfaction data.** (Implemented `satisfaction.php` and the CMS Feedback Dashboard, fulfilling ISO 9001 Clause 9.1.2).

## Content Management System (CMS)
- [x] **Add this feature for your content update, and management.** (Fully operational, secure, custom-built CMS).

---
Legend: `[x]` addressed, `[~]` partially addressed, `[ ]` open.

*Last Updated: 2026-06-07*
