import Link from "next/link";
import {
  Activity,
  ArrowRight,
  Brain,
  HeartHandshake,
  ShieldCheck,
  Stethoscope,
  Utensils,
  type LucideIcon,
} from "lucide-react";

import { PageHero } from "@/components/site/page-hero";
import { Button } from "@/components/ui/button";
import { services } from "@/lib/site";

export const metadata = {
  title: "Services",
  description:
    "On-site medical care, therapy, nutritious meals, daily living support, a safe and comfortable environment and dementia care for elderly persons in Uganda.",
};

const serviceIcons: Record<string, LucideIcon> = {
  "on-site-medical-care": Stethoscope,
  "therapy-services": Activity,
  "nutritious-meals": Utensils,
  "daily-living-support": HeartHandshake,
  "safe-and-comfortable-environment": ShieldCheck,
  "dementia-care": Brain,
};

export default function ServicesPage() {
  return (
    <>
      <PageHero
        eyebrow="Our services"
        title="Care in every detail"
        description="Six pillars of support that give elders comfort, health and purpose — delivered with professionalism and warmth."
        breadcrumb="Home / Services"
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto w-full max-w-6xl px-4 sm:px-6">
          <div className="mx-auto flex max-w-2xl flex-col items-center gap-4 text-center">
            <h2 className="font-heading text-3xl leading-tight text-balance sm:text-4xl">
              Compassionate Care Designed Around Every Resident
            </h2>
            <p className="text-base leading-relaxed text-muted-foreground sm:text-lg">
              At Legacy Elderly Homes Foundation Uganda Ltd, we provide
              personalised elderly care that promotes dignity, independence,
              comfort and overall well-being.
            </p>
          </div>

          <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {services.map((service) => {
              const Icon = serviceIcons[service.slug];
              return (
                <article
                  key={service.slug}
                  id={service.slug}
                  className="group flex h-full scroll-mt-24 flex-col gap-4 rounded-xl bg-card p-6 ring-1 ring-foreground/10 transition-shadow hover:shadow-lg"
                >
                  <span className="grid size-12 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary transition-colors group-hover:bg-accent group-hover:text-accent-foreground">
                    <Icon className="size-6" aria-hidden />
                  </span>
                  <h3 className="font-heading text-lg leading-snug font-semibold">
                    {service.title}
                  </h3>
                  <p className="text-sm leading-relaxed text-muted-foreground">
                    {service.description}
                  </p>
                  <Button
                    size="sm"
                    variant="outline"
                    className="mt-auto w-fit"
                    render={<Link href="/contact" />}
                  >
                    Contact Us
                    <ArrowRight data-icon="inline-end" aria-hidden />
                  </Button>
                </article>
              );
            })}
          </div>
        </div>
      </section>
    </>
  );
}
