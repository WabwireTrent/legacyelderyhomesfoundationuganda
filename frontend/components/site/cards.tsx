import Link from "next/link";
import { ArrowRight, Quote, Star } from "lucide-react";

import { CoverImage } from "@/components/site/image";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import type { Partner, Program, Service, Testimonial } from "@/lib/types";

export function ProgramCard({ program }: { program: Program }) {
  return (
    <Card className="group h-full overflow-hidden transition-shadow hover:shadow-lg">
      <Link href={`/programs/${program.slug}`} className="flex h-full flex-col">
        <div className="relative aspect-[16/10]">
          <CoverImage
            media={program.cover ?? program.media?.[0]}
            alt={program.title}
            fill
            sizes="(min-width: 768px) 33vw, 100vw"
          />
        </div>
        <CardHeader className="gap-2">
          <CardTitle className="text-lg leading-snug transition-colors group-hover:text-primary">
            {program.title}
          </CardTitle>
        </CardHeader>
        <CardContent className="flex flex-1 flex-col gap-4">
          <p className="line-clamp-3 text-sm leading-relaxed text-muted-foreground">
            {program.excerpt ?? program.description}
          </p>
          <span className="mt-auto inline-flex items-center gap-1.5 text-sm font-medium text-primary">
            Learn more
            <ArrowRight className="size-4 transition-transform group-hover:translate-x-0.5" aria-hidden />
          </span>
        </CardContent>
      </Link>
    </Card>
  );
}

export function ServiceCard({ service }: { service: Service }) {
  return (
    <Card className="group h-full transition-shadow hover:shadow-lg">
      <Link href={`/services/${service.slug}`} className="flex h-full flex-col">
        <CardHeader className="gap-3">
          <span className="grid size-12 place-items-center rounded-xl bg-primary/10 font-heading text-xl text-primary">
            {service.icon_key?.[0]?.toUpperCase() ?? service.title[0]?.toUpperCase() ?? "•"}
          </span>
          <CardTitle className="text-lg leading-snug">{service.title}</CardTitle>
        </CardHeader>
        <CardContent className="flex flex-1 flex-col gap-4">
          <p className="line-clamp-3 text-sm leading-relaxed text-muted-foreground">
            {service.summary ?? service.description}
          </p>
          <span className="mt-auto inline-flex items-center gap-1.5 text-sm font-medium text-primary">
            Explore
            <ArrowRight className="size-4 transition-transform group-hover:translate-x-0.5" aria-hidden />
          </span>
        </CardContent>
      </Link>
    </Card>
  );
}

export function TestimonialCard({ testimonial }: { testimonial: Testimonial }) {
  return (
    <Card className="flex h-full flex-col gap-5">
      <CardContent className="flex flex-1 flex-col gap-4">
        <Quote className="size-8 text-accent" aria-hidden />
        <p className="flex-1 text-sm leading-relaxed text-foreground/85 sm:text-base">
          &ldquo;{testimonial.quote}&rdquo;
        </p>
        {testimonial.rating ? (
          <div className="flex gap-0.5 text-accent" aria-label={`${testimonial.rating} out of 5`}>
            {Array.from({ length: 5 }).map((_, i) => (
              <Star
                key={i}
                className={i < testimonial.rating! ? "fill-accent" : "fill-muted text-muted"}
                aria-hidden
              />
            ))}
          </div>
        ) : null}
        <div className="flex items-center gap-3 border-t border-border pt-4">
          <span className="grid size-10 shrink-0 place-items-center rounded-full bg-primary/10 font-heading text-sm font-semibold text-primary">
            {testimonial.author_name
              .split(/\s+/)
              .slice(0, 2)
              .map((p) => p[0]?.toUpperCase())
              .join("")}
          </span>
          <div>
            <p className="text-sm font-semibold">{testimonial.author_name}</p>
            {(testimonial.role || testimonial.organization) && (
              <p className="text-xs text-muted-foreground">
                {[testimonial.role, testimonial.organization].filter(Boolean).join(", ")}
              </p>
            )}
          </div>
        </div>
      </CardContent>
    </Card>
  );
}

export function PartnerLogo({ partner }: { partner: Partner }) {
  const content = (
    <>
      {partner.logo ? (
        <CoverImage
          media={partner.logo}
          alt={partner.name}
          width={120}
          height={48}
          className="max-h-12 w-auto opacity-70 grayscale transition-all group-hover:opacity-100 group-hover:grayscale-0"
        />
      ) : (
        <span className="font-heading text-lg font-semibold text-muted-foreground transition-colors group-hover:text-foreground">
          {partner.name}
        </span>
      )}
    </>
  );
  return (
    <div className="group flex h-20 items-center justify-center rounded-xl bg-card px-6 ring-1 ring-foreground/10">
      {partner.website ? (
        <a
          href={partner.website}
          target="_blank"
          rel="noopener noreferrer"
          className="contents"
          aria-label={partner.name}
        >
          {content}
        </a>
      ) : (
        content
      )}
    </div>
  );
}

