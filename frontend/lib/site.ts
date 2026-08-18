export const siteConfig = {
  name: "Legacy Elderly Homes Foundation",
  shortName: "Legacy Elders",
  legalName: "Legacy Elderly Homes Foundation Uganda Limited",
  url: process.env.NEXT_PUBLIC_SITE_URL ?? "https://lecayelderyhomesfoundationuganda.org",
  apiUrl: process.env.NEXT_PUBLIC_API_URL ?? "https://lecayelderyhomesfoundationuganda.org/api/v1",
  description:
    "A Ugandan organisation caring for elderly persons with dignity — healthcare, nutrition, residential care, counselling and community outreach for dignified aging.",
  email: "info@legacyelderyhomesfoundationugandalimited.org",
  phone: "0772 424554",
  phones: ["0772 424554", "0782 972960"],
  whatsapp: "256772424554",
  address:
    "Bunamwaya Town, Makindye-Ssabagabo\nBunamwaya Division, Wakiso District\nP.O. Box 179530, Kampala, Uganda",
  website: "lecayelderyhomesfoundationuganda.org",
  websiteUrl: "https://lecayelderyhomesfoundationuganda.org",
  currency: "UGX",
  defaultLocale: "en",
} as const;

export const services = [
  {
    slug: "on-site-medical-care",
    title: "On-Site Medical Care",
    description:
      "Regular health check-ups, medication management and ongoing medical monitoring to support the health and well-being of residents.",
  },
  {
    slug: "therapy-services",
    title: "Therapy Services",
    description:
      "Physiotherapy, occupational therapy and rehabilitation services designed to improve mobility, independence and quality of life.",
  },
  {
    slug: "nutritious-meals",
    title: "Nutritious Meals",
    description:
      "Balanced and personalised meals prepared to meet each resident\u2019s nutritional and dietary needs.",
  },
  {
    slug: "daily-living-support",
    title: "Daily Living Support",
    description:
      "Respectful assistance with bathing, dressing, grooming, mobility and other essential daily activities.",
  },
  {
    slug: "safe-and-comfortable-environment",
    title: "Safe and Comfortable Environment",
    description:
      "A secure, clean, peaceful and homely environment where elderly residents can live with dignity, safety and comfort.",
  },
  {
    slug: "dementia-care",
    title: "Dementia Care",
    description:
      "Specialised care and compassionate support for elderly people experiencing dementia, memory loss and related challenges.",
  },
] as const;

export const mainNav = [
  { href: "/", label: "Home" },
  { href: "/about", label: "About Us" },
  { href: "/programs", label: "Programs" },
  { href: "/services", label: "Services" },
  { href: "/contact", label: "Contact" },
] as const;

export const footerNav = {
  about: [
    { href: "/about", label: "Our Story" },
    { href: "/faq", label: "FAQ" },
  ],
  programs: [
    { href: "/programs", label: "All Programs" },
    { href: "/volunteer/apply", label: "Volunteer" },
    { href: "/donate", label: "Donate" },
  ],
  legal: [
    { href: "/privacy-policy", label: "Privacy Policy" },
    { href: "/terms-of-service", label: "Terms of Service" },
    { href: "/contact", label: "Contact Us" },
  ],
} as const;
