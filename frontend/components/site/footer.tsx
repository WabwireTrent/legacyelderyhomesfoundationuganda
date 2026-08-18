import Image from "next/image";
import Link from "next/link";
import { Globe, Mail, MapPin, Phone } from "lucide-react";

import { NewsletterForm } from "@/components/site/newsletter-form";
import { footerNav, services, siteConfig } from "@/lib/site";

function FacebookIcon(props: React.SVGProps<SVGSVGElement>) {
  return (
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden {...props}>
      <path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5Z" />
    </svg>
  );
}

function InstagramIcon(props: React.SVGProps<SVGSVGElement>) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden {...props}>
      <rect width="18" height="18" x="3" y="3" rx="5" />
      <circle cx="12" cy="12" r="4" />
      <circle cx="17.2" cy="6.8" r="0.5" fill="currentColor" />
    </svg>
  );
}

function TikTokIcon(props: React.SVGProps<SVGSVGElement>) {
  return (
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden {...props}>
      <path d="M16.6 3c.3 1.8 1.4 3 3.4 3.2v2.7c-1.3.1-2.5-.3-3.5-1v5.6c0 3.4-2.3 5.6-5.4 5.6A5.1 5.1 0 0 1 6 14.1c0-3 2.4-5.1 5.5-4.9v2.8c-1.5-.3-2.7.7-2.7 2.1 0 1.2.9 2.1 2.2 2.1 1.4 0 2.4-1.1 2.4-2.6V3h3.2Z" />
    </svg>
  );
}

const socials = [
  { href: "https://facebook.com/legacyelderlyhomes", label: "Facebook", Icon: FacebookIcon },
  { href: "https://instagram.com/legacyelderlyhomes", label: "Instagram", Icon: InstagramIcon },
  { href: "https://tiktok.com/@legacyelderlyhomes", label: "TikTok", Icon: TikTokIcon },
];

const quickLinks = [...footerNav.about, ...footerNav.programs];

export function SiteFooter() {
  const year = new Date().getFullYear();

  return (
    <footer className="bg-primary text-primary-foreground">
      <div className="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
        <div className="grid gap-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.4fr]">
          <div className="flex min-w-0 flex-col gap-4 sm:col-span-2 lg:col-span-1">
            <div className="flex items-center">
              <Image
                src="/legacy-logo.png"
                alt="Legacy Elderly Homes Foundation"
                width={408}
                height={612}
                className="h-[150px] w-auto"
              />
            </div>
            <p className="max-w-xs text-sm leading-relaxed text-primary-foreground/80">
              Caring for Uganda&apos;s elderly persons with dignity — healthcare,
              nutrition, residential care, counselling and community outreach.
            </p>
            <div className="flex gap-2">
              {socials.map(({ href, label, Icon }) => (
                <a
                  key={label}
                  href={href}
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label={label}
                  className="grid size-9 place-items-center rounded-full bg-primary-foreground/10 text-primary-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                >
                  <Icon className="size-4" aria-hidden />
                </a>
              ))}
            </div>
            <div className="mt-4 flex max-w-xs flex-col gap-3">
              <h3 className="font-heading text-sm font-semibold tracking-wide uppercase">
                Stay in touch
              </h3>
              <NewsletterForm compact />
            </div>
          </div>

          <FooterCol title="Quick Links" items={quickLinks} />

          <div className="flex min-w-0 flex-col gap-4">
            <h3 className="font-heading text-sm font-semibold tracking-wide uppercase">
              Our Services
            </h3>
            <ul className="flex flex-col gap-2.5 text-sm">
              {services.map((service) => (
                <li key={service.slug}>
                  <Link
                    href={`/services#${service.slug}`}
                    className="text-primary-foreground/80 transition-colors hover:text-accent"
                  >
                    {service.title}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="flex min-w-0 flex-col gap-4 sm:col-span-2 lg:col-span-1">
            <h3 className="font-heading text-sm font-semibold tracking-wide uppercase">
              Contact Information
            </h3>
            <ul className="flex flex-col gap-2.5 text-sm text-primary-foreground/85">
              <li className="flex items-start gap-2.5">
                <Phone className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden />
                <span className="flex min-w-0 flex-col gap-1">
                  {siteConfig.phones.map((phone) => (
                    <a
                      key={phone}
                      href={`tel:${phone.replace(/\s/g, "")}`}
                      className="transition-colors hover:text-accent"
                    >
                      {phone}
                    </a>
                  ))}
                </span>
              </li>
              <li className="flex items-start gap-2.5">
                <Mail className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden />
                <a
                  href={`mailto:${siteConfig.email}`}
                  className="min-w-0 break-all transition-colors hover:text-accent"
                >
                  {siteConfig.email}
                </a>
              </li>
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden />
                <span className="min-w-0 whitespace-pre-line leading-relaxed">
                  {siteConfig.address}
                </span>
              </li>
              <li className="flex items-start gap-2.5">
                <Globe className="mt-0.5 size-4 shrink-0 text-accent" aria-hidden />
                <a
                  href={siteConfig.websiteUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="min-w-0 break-all transition-colors hover:text-accent"
                >
                  {siteConfig.website}
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-14 flex flex-col items-center justify-between gap-4 border-t border-primary-foreground/15 pt-8 text-xs text-primary-foreground/70 sm:flex-row">
          <p>
            © {year} {siteConfig.legalName}. All rights reserved.
          </p>
          <ul className="flex flex-wrap items-center gap-x-6 gap-y-2">
            {footerNav.legal.map((item) => (
              <li key={item.href}>
                <Link href={item.href} className="transition-colors hover:text-primary-foreground">
                  {item.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </footer>
  );
}

function FooterCol({ title, items }: { title: string; items: readonly { href: string; label: string }[] }) {
  return (
    <div className="flex min-w-0 flex-col gap-4">
      <h3 className="font-heading text-sm font-semibold tracking-wide uppercase">
        {title}
      </h3>
      <ul className="flex flex-col gap-2.5 text-sm">
        {items.map((item) => (
          <li key={item.href}>
            <Link
              href={item.href}
              className="text-primary-foreground/80 transition-colors hover:text-accent"
            >
              {item.label}
            </Link>
          </li>
        ))}
      </ul>
    </div>
  );
}
