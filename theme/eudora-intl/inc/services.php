<?php
/**
 * Service content + pricing registry for the designed service templates.
 * Keyed by page slug. Each service defines: icon, label, tagline, intro,
 * capabilities, process/benefits, stats, and pricing packages.
 *
 * Pricing reflects 2026 international market ranges (USD) and is positioned
 * at the accessible-professional end. Figures are indicative "from" prices.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ordered list of service slugs (drives the overview grid and related links).
 *
 * @return string[]
 */
function eudora_service_order() {
	return array(
		'cloud-solutions',
		'cybersecurity',
		'web-development-hosting',
		'domain-registration',
		'network-configuration',
		'iot-smart-office',
		'digital-marketing',
		'ecommerce-services',
		'software-os-licensing',
		'branding-design-services',
	);
}

/**
 * Build a package tier array.
 */
function eudora_pkg( $name, $price, $period, $blurb, $features, $featured = false ) {
	return array(
		'name'     => $name,
		'price'    => $price,
		'period'   => $period,
		'blurb'    => $blurb,
		'features' => $features,
		'featured' => $featured,
	);
}

/**
 * Full service registry.
 *
 * @return array
 */
function eudora_services_data() {
	return array(
		'cloud-solutions' => array(
			'icon'     => 'cloud',
			'label'    => 'Cloud Solutions',
			'tagline'  => 'Design, migrate and run cloud that scales.',
			'intro'    => 'Move to the cloud with confidence. We design, migrate and manage secure, cost-efficient cloud environments across every major provider — AWS, Microsoft Azure, Google Cloud, Huawei, Oracle and Alibaba Cloud.',
			'caps'     => array(
				array( 'server', 'Cloud migration', 'Move apps, data and workloads with minimal downtime and a clear rollback plan.' ),
				array( 'code', 'Architecture &amp; design', 'Well-architected, resilient environments tailored to your workloads and budget.' ),
				array( 'headset', 'Managed cloud', 'Monitoring, patching, backups and optimisation so your platform stays healthy.' ),
				array( 'shield', 'Cloud security', 'Identity, encryption and network controls built into every deployment.' ),
				array( 'globe', 'Cost optimisation', 'Right-size resources, set budgets and alerts, and cut waste — not performance.' ),
				array( 'check', 'Backup &amp; recovery', 'Tested backups and disaster-recovery plans that keep your business running.' ),
			),
			'benefits' => array( 'Vendor-neutral advice — the right platform for your region and compliance', 'Predictable, transparent cloud spend', 'Security and resilience engineered in from day one' ),
			'stats'    => array( array( '6', 'Cloud platforms supported' ), array( '99.9%', 'Uptime focus' ), array( '24/7', 'Monitoring mindset' ) ),
			'packages' => array(
				eudora_pkg( 'Launch', '149', '/mo', 'For small teams starting their cloud journey.', array( 'Single workload managed', 'Monitoring &amp; alerts', 'Daily backups', 'Email support' ) ),
				eudora_pkg( 'Growth', '399', '/mo', 'For growing businesses running production workloads.', array( 'Multi-workload management', '24/7 monitoring', 'Cost optimisation reviews', 'Security hardening', 'Priority support' ), true ),
				eudora_pkg( 'Enterprise', 'Custom', '', 'Tailored architecture and managed operations at scale.', array( 'Dedicated cloud architect', 'Multi-region &amp; HA design', 'Compliance support', 'SLA-backed response' ) ),
			),
		),
		'cybersecurity' => array(
			'icon'     => 'shield',
			'label'    => 'Cybersecurity',
			'tagline'  => 'Protect your business, data and customers.',
			'intro'    => 'Practical cybersecurity for modern, distributed teams. We find the risks that matter, harden your systems and keep watch — so a breach never becomes a crisis.',
			'caps'     => array(
				array( 'shield', 'Security assessments', 'Find and prioritise risks across your systems, apps and cloud.' ),
				array( 'server', 'Hardening &amp; config', 'Lock down servers, endpoints and cloud services to best practice.' ),
				array( 'check', 'Identity &amp; access', 'MFA, single sign-on and least-privilege access control.' ),
				array( 'headset', 'Monitoring &amp; response', 'Detect suspicious activity early and respond before damage is done.' ),
				array( 'megaphone', 'Awareness training', 'Reduce phishing risk with short, practical staff training.' ),
				array( 'globe', 'Compliance guidance', 'Meet the security obligations of your industry and markets.' ),
			),
			'benefits' => array( 'Security built in, never bolted on', 'Clear, jargon-free risk reporting', 'Protection designed for remote and hybrid teams' ),
			'stats'    => array( array( 'MFA', 'Enforced everywhere' ), array( '360&deg;', 'People, devices, data' ), array( '1st', 'Priority on every build' ) ),
			'packages' => array(
				eudora_pkg( 'Assess', '299', 'one-off', 'A clear picture of where you stand.', array( 'Security assessment', 'Risk report &amp; roadmap', 'Quick-win recommendations' ) ),
				eudora_pkg( 'Protect', '249', '/mo', 'Ongoing protection for growing teams.', array( 'Endpoint &amp; email protection', 'MFA &amp; access management', 'Monthly hardening', 'Awareness training' ), true ),
				eudora_pkg( 'Defend', '599', '/mo', 'Continuous monitoring and response.', array( 'Everything in Protect', '24/7 monitoring', 'Incident response', 'Compliance support' ) ),
			),
		),
		'web-development-hosting' => array(
			'icon'     => 'code',
			'label'    => 'Web Development & Hosting',
			'tagline'  => 'Fast, secure, mobile-first websites.',
			'intro'    => 'Your website is your first impression. We design and build fast, secure, mobile-first websites and web applications — then keep them running on reliable, global hosting.',
			'caps'     => array(
				array( 'code', 'Website design &amp; build', 'Modern, responsive websites tailored to your brand and goals.' ),
				array( 'server', 'Web applications', 'Custom, database-driven portals and tools built around your workflow.' ),
				array( 'globe', 'Hosting &amp; performance', 'Fast, reliable hosting with caching and CDN for a worldwide audience.' ),
				array( 'headset', 'Domains &amp; email', 'Domain registration and professional business email, set up and managed.' ),
				array( 'shield', 'SSL &amp; security', 'Certificates and hardening so every visitor connects securely.' ),
				array( 'check', 'Maintenance &amp; support', 'Updates, backups and monitoring to keep your site healthy.' ),
			),
			'benefits' => array( 'Built mobile-first for the majority of your visitors', 'Optimised for speed and search visibility', 'One partner for build, hosting, domains and support' ),
			'stats'    => array( array( '90+', 'Performance target' ), array( 'Mobile', 'First by default' ), array( 'SSL', 'On every site' ) ),
			'packages' => array(
				eudora_pkg( 'Starter Site', '499', 'from', 'A polished presence for new businesses.', array( 'Up to 5 pages', 'Mobile-first design', 'Contact form', 'Basic SEO setup', '1 month support' ) ),
				eudora_pkg( 'Business Site', '1,499', 'from', 'A complete site built to generate leads.', array( 'Up to 12 pages', 'Custom design', 'Blog &amp; SEO', 'Speed optimisation', '3 months support' ), true ),
				eudora_pkg( 'Web App', '3,999', 'from', 'Custom applications and portals.', array( 'Bespoke functionality', 'Database &amp; integrations', 'User accounts', 'Ongoing support plan' ) ),
			),
		),
		'domain-registration' => array(
			'icon'     => 'globe',
			'label'    => 'Domain Registration',
			'tagline'  => 'Claim your name. Own your identity online.',
			'intro'    => 'Secure the perfect domain and professional email for your business. We register, transfer and manage domains worldwide — with DNS, security and email set up correctly the first time.',
			'caps'     => array(
				array( 'globe', 'Domain registration', 'Find and register the right domain across hundreds of extensions.' ),
				array( 'server', 'Domain transfer', 'Move existing domains to reliable management without downtime.' ),
				array( 'code', 'DNS management', 'Correct, fast DNS configuration for your website and services.' ),
				array( 'headset', 'Business email', 'Professional email on your own domain, set up and supported.' ),
				array( 'shield', 'Security &amp; privacy', 'DNSSEC, WHOIS privacy and protection against domain hijacking.' ),
				array( 'check', 'Renewals managed', 'Never lose a domain to a missed renewal again.' ),
			),
			'benefits' => array( 'One place to manage every domain and inbox', 'Privacy and security configured by default', 'Expert DNS setup — no more misrouted email or downtime' ),
			'stats'    => array( array( '500+', 'Domain extensions' ), array( 'Free', 'WHOIS privacy' ), array( 'Managed', 'Renewals' ) ),
			'packages' => array(
				eudora_pkg( 'Domain', '12', '/yr', 'Register or renew a single domain.', array( 'Domain registration', 'WHOIS privacy', 'DNS management', 'Renewal reminders' ) ),
				eudora_pkg( 'Domain + Email', '39', '/yr', 'Your domain plus professional email.', array( 'Everything in Domain', 'Business email mailbox', 'Spam &amp; virus filtering', 'Setup &amp; support' ), true ),
				eudora_pkg( 'Portfolio', 'Custom', '', 'Manage many domains under one roof.', array( 'Bulk domains managed', 'Central DNS control', 'Priority renewals', 'Dedicated support' ) ),
			),
		),
		'network-configuration' => array(
			'icon'     => 'server',
			'label'    => 'Network Configuration',
			'tagline'  => 'Networks that are fast, stable and secure.',
			'intro'    => 'Design and configure networks that just work. From secure remote access to cloud and office connectivity, we plan and set up reliable, protected networks — configured and supported remotely.',
			'caps'     => array(
				array( 'server', 'Network design', 'Plan reliable, scalable networks for offices, cloud and remote teams.' ),
				array( 'shield', 'Firewall &amp; security', 'Configure firewalls, segmentation and secure access policies.' ),
				array( 'globe', 'VPN &amp; remote access', 'Secure connectivity for staff working from anywhere.' ),
				array( 'code', 'Cloud connectivity', 'Connect offices and cloud environments securely and efficiently.' ),
				array( 'headset', 'Monitoring &amp; support', 'Ongoing monitoring so issues are caught before they bite.' ),
				array( 'check', 'Documentation', 'Clear network documentation your team can actually use.' ),
			),
			'benefits' => array( 'Configured and supported entirely remotely', 'Security and segmentation built into the design', 'Reliable connectivity for offices and remote teams' ),
			'stats'    => array( array( 'Secure', 'By design' ), array( 'Remote', 'Configuration' ), array( '24/7', 'Monitoring option' ) ),
			'packages' => array(
				eudora_pkg( 'Assessment', '199', 'one-off', 'Review and improve your current network.', array( 'Network review', 'Security check', 'Improvement roadmap' ) ),
				eudora_pkg( 'Setup', '499', 'from', 'Design and configure your network.', array( 'Network design', 'Firewall &amp; VPN setup', 'Secure remote access', 'Documentation' ), true ),
				eudora_pkg( 'Managed', '199', '/mo', 'Ongoing network management.', array( 'Monitoring &amp; alerts', 'Config changes', 'Priority support', 'Regular reviews' ) ),
			),
		),
		'iot-smart-office' => array(
			'icon'     => 'headset',
			'label'    => 'IoT & Smart Office',
			'tagline'  => 'Connected, intelligent workspaces.',
			'intro'    => 'Turn your office into a smart, connected workspace. We plan and configure IoT and smart-office solutions — from access and automation to monitoring — designed and supported remotely.',
			'caps'     => array(
				array( 'server', 'Smart office planning', 'Design connected workspaces around how your team actually works.' ),
				array( 'shield', 'Secure IoT', 'Connect devices safely with segmentation and access control.' ),
				array( 'code', 'Automation', 'Automate lighting, climate, access and routine tasks.' ),
				array( 'globe', 'Remote monitoring', 'Keep an eye on your workspace and devices from anywhere.' ),
				array( 'headset', 'Integration', 'Bring devices and platforms together into one system.' ),
				array( 'check', 'Support &amp; guidance', 'Practical advice and ongoing support for your smart setup.' ),
			),
			'benefits' => array( 'IoT designed with security first', 'Solutions planned around your workflow', 'Remote configuration, monitoring and support' ),
			'stats'    => array( array( 'Smart', 'Home &amp; office' ), array( 'IoT', 'Done securely' ), array( 'Remote', 'Monitoring' ) ),
			'packages' => array(
				eudora_pkg( 'Consult', '149', 'one-off', 'Plan your smart-office roadmap.', array( 'Needs assessment', 'Solution design', 'Device recommendations' ) ),
				eudora_pkg( 'Setup', '599', 'from', 'Configure and integrate your devices.', array( 'Secure IoT network', 'Device integration', 'Automation setup', 'Handover &amp; training' ), true ),
				eudora_pkg( 'Managed', '149', '/mo', 'Ongoing smart-office management.', array( 'Remote monitoring', 'Updates &amp; tuning', 'Priority support' ) ),
			),
		),
		'digital-marketing' => array(
			'icon'     => 'megaphone',
			'label'    => 'Digital Marketing',
			'tagline'  => 'Reach and convert a global audience.',
			'intro'    => 'Grow your reach and turn attention into customers. We craft data-driven digital marketing — SEO, content, social and campaigns — designed to perform across international markets.',
			'caps'     => array(
				array( 'globe', 'SEO', 'Improve visibility and organic traffic in the markets that matter to you.' ),
				array( 'megaphone', 'Paid campaigns', 'Targeted advertising that amplifies reach and drives measurable results.' ),
				array( 'palette', 'Content creation', 'Compelling copy and visuals that tell your brand story.' ),
				array( 'headset', 'Social media', 'Build and engage an audience across the platforms your customers use.' ),
				array( 'check', 'Analytics &amp; reporting', 'Clear insight into what is working and where to invest next.' ),
				array( 'cart', 'Email marketing', 'Nurture leads and drive conversions with targeted campaigns.' ),
			),
			'benefits' => array( 'Campaigns tuned for international audiences', 'Decisions driven by real analytics', 'Content and SEO that compound over time' ),
			'stats'    => array( array( 'Global', 'Audience reach' ), array( 'Data', 'Led decisions' ), array( 'ROI', 'Focused' ) ),
			'packages' => array(
				eudora_pkg( 'Local', '299', '/mo', 'Get found in your core markets.', array( 'On-page SEO', 'Google Business setup', 'Monthly report', '1 content piece' ) ),
				eudora_pkg( 'Growth', '699', '/mo', 'Build momentum across channels.', array( 'SEO &amp; content', 'Social management', '4 content pieces', 'Analytics &amp; reporting' ), true ),
				eudora_pkg( 'Scale', '1,499', '/mo', 'Full-funnel, multi-market marketing.', array( 'SEO + paid campaigns', 'Content &amp; email', 'Conversion optimisation', 'Strategy calls' ) ),
			),
		),
		'ecommerce-services' => array(
			'icon'     => 'cart',
			'label'    => 'eCommerce Solutions',
			'tagline'  => 'Stores built to sell across borders.',
			'intro'    => 'Launch and grow an online store that sells worldwide. We build fast, secure, conversion-focused eCommerce experiences ready for international currencies, payments and shipping.',
			'caps'     => array(
				array( 'cart', 'Store development', 'User-friendly, visually appealing stores tailored to your brand.' ),
				array( 'globe', 'Cross-border ready', 'Multi-currency, localisation and international payment methods.' ),
				array( 'code', 'Product &amp; checkout', 'Optimised product pages and a streamlined, secure checkout.' ),
				array( 'shield', 'Secure payments', 'Trusted payment gateways and PCI-aware configuration.' ),
				array( 'megaphone', 'Conversion optimisation', 'Reduce cart abandonment and turn more visitors into buyers.' ),
				array( 'headset', 'Support &amp; growth', 'Ongoing maintenance, updates and growth support after launch.' ),
			),
			'benefits' => array( 'Designed to convert international shoppers', 'Fast, mobile, and secure by default', 'Scales from first sale to high volume' ),
			'stats'    => array( array( 'Multi', 'Currency &amp; language' ), array( 'Secure', 'Checkout' ), array( 'Scale', 'Ready' ) ),
			'packages' => array(
				eudora_pkg( 'Starter Store', '899', 'from', 'Start selling online, fast.', array( 'Up to 25 products', 'Payment &amp; shipping setup', 'Mobile-first design', '1 month support' ) ),
				eudora_pkg( 'Growth Store', '2,499', 'from', 'A store built to scale internationally.', array( 'Unlimited products', 'Multi-currency &amp; localisation', 'Conversion optimisation', '3 months support' ), true ),
				eudora_pkg( 'Enterprise', 'Custom', '', 'High-volume and custom commerce.', array( 'Custom integrations', 'ERP / inventory sync', 'Performance at scale', 'Dedicated support' ) ),
			),
		),
		'software-os-licensing' => array(
			'icon'     => 'server',
			'label'    => 'Software & OS Licensing',
			'tagline'  => 'The right licences, sourced and managed.',
			'intro'    => 'Get the software your business needs — licensed correctly, deployed cleanly and kept compliant. We help you source and manage operating-system and application licences.',
			'caps'     => array(
				array( 'server', 'OS licensing', 'Genuine Windows, server and other operating-system licences.' ),
				array( 'code', 'Business software', 'Productivity, security and specialist software licensed to fit.' ),
				array( 'check', 'License management', 'Track what you own, avoid over-buying and stay compliant.' ),
				array( 'headset', 'Deployment support', 'Remote help installing, activating and configuring software.' ),
				array( 'globe', 'Renewals &amp; advice', 'Timely renewals and guidance on the most cost-effective options.' ),
			),
			'benefits' => array( 'Genuine, compliant licences only', 'No over-spending on unused seats', 'Remote deployment and activation support' ),
			'stats'    => array( array( '100%', 'Genuine licences' ), array( 'Managed', 'Renewals' ), array( 'Remote', 'Deployment' ) ),
			'packages' => array(
				eudora_pkg( 'Sourcing', 'Quote', '', 'The licences you need at a fair price.', array( 'Licence sourcing', 'Genuine software only', 'Guidance on options' ) ),
				eudora_pkg( 'Deploy', '99', 'from', 'Sourcing plus remote deployment.', array( 'Everything in Sourcing', 'Remote install &amp; activation', 'Configuration support' ), true ),
				eudora_pkg( 'Managed', 'Custom', '', 'Full licence management for teams.', array( 'Licence tracking', 'Renewal management', 'Compliance reporting' ) ),
			),
		),
		'branding-design-services' => array(
			'icon'     => 'palette',
			'label'    => 'Branding & Design',
			'tagline'  => 'Identities that resonate across markets.',
			'intro'    => 'Forge a distinctive brand and leave a lasting impression. Our team shapes your brand into a compelling visual story — from logo to full visual identity — that works across cultures.',
			'caps'     => array(
				array( 'palette', 'Logo design', 'A unique, memorable logo that captures your brand essence.' ),
				array( 'globe', 'Brand strategy', 'Positioning grounded in market and audience research.' ),
				array( 'code', 'Visual identity', 'Colour, typography and design systems for a consistent brand.' ),
				array( 'megaphone', 'Marketing collateral', 'On-brand assets for digital and print, ready to use.' ),
				array( 'check', 'Brand guidelines', 'Clear guidelines so your brand stays consistent everywhere.' ),
			),
			'benefits' => array( 'Brands designed to travel across cultures', 'Consistent identity across every touchpoint', 'Creative rooted in strategy, not guesswork' ),
			'stats'    => array( array( 'Unique', 'Every identity' ), array( 'Consistent', 'Across markets' ), array( 'Strategy', 'Led' ) ),
			'packages' => array(
				eudora_pkg( 'Logo', '199', 'from', 'A professional logo to get started.', array( 'Custom logo concepts', 'Revisions included', 'Files in all formats' ) ),
				eudora_pkg( 'Identity', '599', 'from', 'A cohesive visual identity.', array( 'Logo suite', 'Colour &amp; typography', 'Business collateral', 'Mini brand guide' ), true ),
				eudora_pkg( 'Full Brand', '1,499', 'from', 'A complete brand system.', array( 'Brand strategy', 'Full visual identity', 'Marketing collateral', 'Brand guidelines' ) ),
			),
		),
	);
}
