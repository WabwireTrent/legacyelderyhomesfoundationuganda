import Link from "next/link";
import {
  ArrowRight,
  Heart,
  Newspaper,
} from "lucide-react";

import {
  PartnerLogo,
  ProgramCard,
  ServiceCard,
  TestimonialCard,
} from "@/components/site/cards";
import { CtaBand } from "@/components/site/cta-band";
import { EmptyState } from "@/components/site/empty";
import { NewsletterForm } from "@/components/site/newsletter-form";
import { Section } from "@/components/site/section";
import { Button } from "@/components/ui/button";
import { fetchPublic } from "@/lib/api";
import { formatMoney } from "@/lib/format";
import type { HomeData } from "@/lib/types";

export const metadata = {
  title: "Caring for Uganda's Elders with Dignity",
};

const fallbackServices: HomeData["services"]["data"] = [
  {
    id: 1,
    slug: "healthcare",
    icon_key: "stethoscope",
    is_active: true,
    sort_order: 0,
    title: "Healthcare & medical care",
    summary:
      "Regular check-ups, medication management, and access to doctors for every elder in our care.",
  },
  {
    id: 2,
    slug: "nutrition",
    icon_key: "utensils",
    is_active: true,
    sort_order: 0,
    title: "Nutrition & meals",
    summary:
      "Nutritious, balanced meals prepared with love — because good food is the foundation of dignity.",
  },
  {
    id: 3,
    slug: "residential",
    icon_key: "home",
    is_active: true,
    sort_order: 0,
    title: "Residential care",
    summary:
      "Safe, warm and supportive homes where elders are cherished as family, not patients.",
  },
  {
    id: 4,
    slug: "counselling",
    icon_key: "message",
    is_active: true,
    sort_order: 0,
    title: "Counselling & companionship",
    summary:
      "Trained counsellors and caring volunteers who listen, comfort and celebrate our elders.",
  },
  {
    id: 5,
    slug: "advocacy",
    icon_key: "megaphone",
    is_active: true,
    sort_order: 0,
    title: "Advocacy",
    summary:
      "Championing the rights of older persons and working for fairer policies in Uganda.",
  },
  {
    id: 6,
    slug: "outreach",
    icon_key: "users",
    is_active: true,
    sort_order: 0,
    title: "Community outreach",
    summary:
      "Home visits and community programmes that reach vulnerable elders where they live.",
  },
];

export default async function HomePage() {
  const home = await fetchPublic<HomeData>("/home");

  const stats =
    home?.settings?.data
      ?.filter((s) => s.key.startsWith("stats."))
      .reduce<Record<string, string>>((acc, s) => {
        acc[s.key.replace("stats.", "")] = String(s.value ?? "");
        return acc;
      }, {}) ?? {};

  const heroStats = [
    { label: "Elders supported", value: stats.elders_supported || "1,200+" },
    { label: "Volunteers", value: stats.volunteers || "350+" },
    { label: "Outreach sites", value: stats.outreach_sites || "12" },
    { label: "Donations raised", value: stats.raised ? formatMoney(stats.raised) : "500M+" },
  ];

  const programs = home?.programs?.data ?? [];
  const services = home?.services?.data ?? fallbackServices;
  const testimonials = home?.testimonials?.data ?? [];
  const partners = home?.partners?.data ?? [];

  return (
    <>
      {/* ===== Hero ===== */}
      <section className="relative overflow-hidden bg-primary text-primary-foreground">
        <div
          aria-hidden
          className="pointer-events-none absolute inset-0 opacity-10"
          style={{
            backgroundImage:
              "radial-gradient(circle at 15% 20%, #fff 0, transparent 45%), radial-gradient(circle at 85% 80%, #ffd9a0 0, transparent 40%)",
          }}
        />
        <div className="relative mx-auto grid w-full max-w-6xl gap-12 px-4 pt-16 pb-20 sm:px-6 sm:pt-24 sm:pb-28 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
          <div>
            <h1 className="font-heading text-4xl leading-[1.08] text-balance sm:text-5xl lg:text-6xl">
              Every elder deserves to age with <em className="text-accent not-italic">dignity.</em>
            </h1>
            <p className="mt-6 max-w-xl text-base leading-relaxed text-primary-foreground/80 sm:text-lg">
              Legacy Elderly Homes Foundation cares for Uganda&apos;s elderly
              persons through healthcare, nutrition, residential care, counselling
              and community outreach.
            </p>
            <div className="mt-8 flex flex-wrap items-center gap-3">
              <Button size="lg" className="bg-accent text-accent-foreground hover:bg-accent/90" render={<Link href="/donate" />}>
                <Heart aria-hidden />
                Donate today
              </Button>
              <Button
                size="lg"
                variant="outline"
                className="border-primary-foreground/30 bg-transparent text-primary-foreground hover:bg-primary-foreground/10 hover:text-primary-foreground"
                render={<Link href="/volunteer/apply" />}
              >
                Become a volunteer
              </Button>
            </div>
            <dl className="mt-12 grid grid-cols-2 gap-6 border-t border-primary-foreground/15 pt-8 sm:grid-cols-4">
              {heroStats.map((stat) => (
                <div key={stat.label}>
                  <dt className="text-xs tracking-wide text-primary-foreground/60 uppercase">
                    {stat.label}
                  </dt>
                  <dd className="font-heading mt-1 text-2xl font-semibold sm:text-3xl">
                    {stat.value}
                  </dd>
                </div>
              ))}
            </dl>
          </div>

          <div className="hidden lg:block">
            <div className="relative">
              <div className="rounded-3xl bg-accent/10 p-6 ring-1 ring-accent/30 backdrop-blur-sm">
                <div className="flex items-center gap-4">
                  <span className="grid size-12 shrink-0 place-items-center rounded-full bg-accent text-accent-foreground">
                    <Heart className="size-6" aria-hidden />
                  </span>
                  <div>
                    <p className="font-heading text-lg font-semibold">
                      &ldquo;They gave me a family again.&rdquo;
                    </p>
                    <p className="text-sm text-primary-foreground/70">
                      — Grace, 74, supported by Legacy
                    </p>
                  </div>
                </div>
                <div className="mt-6 grid grid-cols-3 gap-4">
                  {["Healthcare", "Meals", "Homes"].map((tag) => (
                    <div
                      key={tag}
                      className="rounded-xl bg-primary-foreground/10 px-3 py-4 text-center"
                    >
                      <p className="text-2xl">❤</p>
                      <p className="mt-1 text-xs font-medium">{tag}</p>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* ===== Mission strip ===== */}
      <section className="border-b border-border bg-background">
        <div className="mx-auto grid w-full max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1.2fr_1fr] lg:items-center">
          <div>
            <p className="text-xs font-semibold tracking-[0.2em] text-accent uppercase">
              Our mission
            </p>
            <h2 className="font-heading mt-3 text-2xl leading-tight text-balance sm:text-3xl">
              A society where no elder is forgotten, neglected or alone
            </h2>
          </div>
          <p className="text-base leading-relaxed text-muted-foreground">
            We believe aging is a privilege and a responsibility. Through
            compassionate care, strong community and faithful advocacy, we walk
            alongside Uganda&apos;s older generation — restoring hope, health and
            belonging.
          </p>
        </div>
      </section>

      {/* ===== Programs ===== */}
      <Section
        eyebrow="Our programs"
        title="Programmes that change lives"
        description="From healthcare to housing, each programme is designed around the real needs of elderly persons."
      >
        {programs.length > 0 ? (
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {programs.slice(0, 3).map((program) => (
              <ProgramCard key={program.id} program={program} />
            ))}
          </div>
        ) : (
          <EmptyState
            title="Programmes coming soon"
            description="Our programmes page will be live shortly."
            ctaHref="/contact"
            ctaLabel="Ask us a question"
          />
        )}
        <div className="mt-10 flex justify-center">
          <Button variant="outline" render={<Link href="/programs" />}>
            View all programmes
            <ArrowRight data-icon="inline-end" aria-hidden />
          </Button>
        </div>
      </Section>

      {/* ===== Services ===== */}
      <Section
        eyebrow="What we do"
        title="Care in every detail"
        description="Six pillars of support that give elders comfort, health and purpose."
        tone="cream"
      >
        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          {services.slice(0, 6).map((service) => (
            <ServiceCard key={service.id} service={service} />
          ))}
        </div>
      </Section>

      {/* ===== Testimonials ===== */}
      <Section
        eyebrow="Voices"
        title="In their own words"
        align="center"
      >
        {testimonials.length > 0 ? (
          <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {testimonials.slice(0, 6).map((t) => (
              <TestimonialCard key={t.id} testimonial={t} />
            ))}
          </div>
        ) : (
          <div className="mx-auto grid max-w-4xl gap-6 md:grid-cols-2">
            {[
              {
                author: "Sarah Namutebi",
                role: "Daughter of a resident",
                quote:
                  "When I could no longer care for mum alone, Legacy took over with such gentleness. She smiles again — that is everything.",
              },
              {
                author: "David Okello",
                role: "Volunteer, 4 years",
                quote:
                  "The elders have taught me more about life than any classroom. This place is pure love in action.",
              },
            ].map((t) => (
              <div
                key={t.author}
                className="flex flex-col gap-4 rounded-2xl bg-card p-6 ring-1 ring-foreground/10"
              >
                <span className="font-heading text-4xl leading-none text-accent">“</span>
                <p className="text-sm leading-relaxed text-muted-foreground">{t.quote}</p>
                <div>
                  <p className="text-sm font-semibold">{t.author}</p>
                  <p className="text-xs text-muted-foreground">{t.role}</p>
                </div>
              </div>
            ))}
          </div>
        )}
      </Section>

      {/* ===== Partners ===== */}
      {partners.length > 0 && (
        <Section
          eyebrow="Partners"
          title="Working together for our elders"
          align="center"
          className="pt-0"
        >
          <div className="flex flex-wrap items-center justify-center gap-4">
            {partners.slice(0, 12).map((partner) => (
              <PartnerLogo key={partner.id} partner={partner} />
            ))}
          </div>
        </Section>
      )}

      {/* ===== Newsletter strip ===== */}
      <section className="border-t border-border bg-background">
        <div className="mx-auto flex w-full max-w-6xl flex-col items-center gap-6 px-4 py-14 text-center sm:px-6">
          <Newspaper className="size-8 text-primary" aria-hidden />
          <h2 className="font-heading text-2xl text-balance sm:text-3xl">
            Follow our journey of care
          </h2>
          <p className="max-w-xl text-base text-muted-foreground">
            Stories, events and ways to help — in your inbox, a few times a month.
            No spam, ever.
          </p>
          <NewsletterForm className="w-full max-w-md" />
        </div>
      </section>

      <CtaBand />
    </>
  );
}
