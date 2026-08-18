import { Clock3, Globe, Mail, MapPin, MessageCircle, Phone } from "lucide-react";

import { ContactForm } from "@/components/site/contact-form";
import { PageHero } from "@/components/site/page-hero";
import { siteConfig } from "@/lib/site";

export const metadata = {
  title: "Contact",
  description:
    "Get in touch with Legacy Elderly Homes Foundation Uganda Limited — we'd love to hear from you.",
};

const channels = [
  {
    Icon: Phone,
    label: "Call us",
    lines: siteConfig.phones.map((phone) => ({
      value: phone,
      href: `tel:${phone.replace(/\s/g, "")}`,
    })),
  },
  {
    Icon: MessageCircle,
    label: "WhatsApp",
    value: siteConfig.phones[0],
    href: `https://wa.me/${siteConfig.whatsapp}`,
  },
  {
    Icon: Mail,
    label: "Email",
    value: siteConfig.email,
    href: `mailto:${siteConfig.email}`,
  },
  {
    Icon: MapPin,
    label: "Visit us",
    value: siteConfig.address,
  },
  {
    Icon: Globe,
    label: "Website",
    value: siteConfig.website,
    href: siteConfig.websiteUrl,
  },
  {
    Icon: Clock3,
    label: "Office hours",
    value: "Mon – Fri, 8:00am – 5:00pm",
  },
];

export default function ContactPage() {
  return (
    <>
      <PageHero
        eyebrow="Contact"
        title="We'd love to hear from you"
        description="Whether you need support, want to partner with us, or simply have a question — our team is ready to help."
        breadcrumb="Home / Contact"
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid w-full max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[1.5fr_1fr] lg:items-start">
          <div className="rounded-2xl bg-card p-6 ring-1 ring-foreground/10 sm:p-8">
            <h2 className="font-heading mb-6 text-2xl font-semibold">Send us a message</h2>
            <ContactForm />
          </div>

          <aside className="flex flex-col gap-6">
            <div className="rounded-2xl bg-secondary/60 p-7">
              <h2 className="font-heading text-xl font-semibold">Other ways to reach us</h2>
              <ul className="mt-5 flex flex-col gap-5">
                {channels.map(({ Icon, label, value, href, lines }) => (
                  <li key={label} className="flex items-start gap-4">
                    <span className="grid size-10 shrink-0 place-items-center rounded-full bg-primary/10 text-primary">
                      <Icon className="size-4" aria-hidden />
                    </span>
                    <div className="min-w-0">
                      <p className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                        {label}
                      </p>
                      {lines ? (
                        <div className="mt-0.5 flex flex-col gap-1">
                          {lines.map((line) => (
                            <a
                              key={line.value}
                              href={line.href}
                              className="w-fit text-sm font-medium hover:text-primary"
                            >
                              {line.value}
                            </a>
                          ))}
                        </div>
                      ) : href ? (
                        <a
                          href={href}
                          target={href.startsWith("http") ? "_blank" : undefined}
                          rel={href.startsWith("http") ? "noopener noreferrer" : undefined}
                          className="mt-0.5 block break-all text-sm font-medium hover:text-primary"
                        >
                          {value}
                        </a>
                      ) : (
                        <p className="mt-0.5 text-sm font-medium whitespace-pre-line">{value}</p>
                      )}
                    </div>
                  </li>
                ))}
              </ul>
            </div>

            <div className="overflow-hidden rounded-2xl bg-primary text-primary-foreground">
              <div className="flex h-40 items-center justify-center bg-[radial-gradient(circle_at_30%_30%,#ffffff22_0,transparent_50%),radial-gradient(circle_at_70%_70%,#ffd9a033_0,transparent_50%)]">
                <span className="font-heading text-3xl font-semibold">Wakiso District, Uganda</span>
              </div>
              <div className="p-6">
                <p className="text-sm leading-relaxed text-primary-foreground/80">
                  {siteConfig.address}. Visitors and partners are welcome during
                  office hours.
                </p>
              </div>
            </div>
          </aside>
        </div>
      </section>
    </>
  );
}
