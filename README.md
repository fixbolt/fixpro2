# FixPro website

Static HTML pages, shared CSS/JavaScript, local SVG illustrations, sitemap, and robots file for the FixPro onsite repair services site.

## Deploy

Upload the project contents to the document root for `fixproonsiteservices.com`, keeping the `assets` directory structure intact. The contact page posts to `contact-submit.php`, so deploy on a PHP enabled host with PHP's `mail()` transport configured for `info@fixproonsiteservices.com`. The success page is shown only after `mail()` accepts the message; delivery still depends on the host's mail setup. Before launch, send a live test inquiry and configure SPF/DKIM/DMARC and any provider specific mail credentials as needed.

If the chosen host does not support PHP mail, replace the handler with the hosting provider's real secure form endpoint before publishing the form. Update the privacy policy to describe the actual hosting, analytics, data retention, and service provider sharing practices. Confirm the business address and map pin before encouraging in person visits.

The site contains no invented service guarantees, manufacturer partnerships, reviews, operating hours, or service area promises. Service availability and provider terms should be confirmed with the customer before coordination.
