import Link from "next/link";
import { notFound } from "next/navigation";
import { ArrowLeft, ArrowRight, Heart } from "lucide-react";

import { CoverImage } from "@/components/site/image";
import { PageHero } from "@/components/site/page-hero";
import { Button } from "@/components/ui/button";
import { fetchPublic } from "@/lib/api";
import type { Service } from "@/lib/types";

interface Props {
  params: Promise<{ slug: string }>;
}

export default async function ServiceDetailPage({ params }: Props) {
  const { slug } = await params;
  const data = await fetchPublic<{ data: Service }>(`/services/${slug}`);

  if (!data) notFound();

  const service = data.data;

  return (
    <>
      <PageHero
        eyebrow="Service"
        title={service.title}
        description={service.summary ?? undefined}
        breadcrumb={`Home / Services / ${service.title}`}
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid w-full max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.6fr_1fr] lg:items-start">
          <article className="flex flex-col gap-8">
            <div className="relative aspect-[16/9] overflow-hidden rounded-2xl ring-1 ring-foreground/10">
              <CoverImage
                media={service.media?.[0]}
                alt={service.title}
                fill
                sizes="(min-width: 1024px) 60vw, 100vw"
              />
            </div>
            <div className="flex flex-col gap-4">
              {(service.description ?? "").split(/\n\n+/).map((paragraph, i) => (
                <p key={i} className="text-base leading-relaxed text-muted-foreground">
                  {paragraph}
                </p>
              ))}
            </div>
          </article>

          <aside className="flex flex-col gap-6">
            <div className="rounded-2xl bg-primary p-7 text-primary-foreground">
              <Heart className="size-7 text-accent" aria-hidden />
              <h2 className="font-heading mt-3 text-xl font-semibold">
                Need this service?
              </h2>
              <p className="mt-2 text-sm leading-relaxed text-primary-foreground/80">
                Talk to our team about how we can help an elder you love access
                this care.
              </p>
              <Button size="lg" className="w-full bg-accent text-accent-foreground hover:bg-accent/90" render={<Link href="/contact" />}>
                Contact us
                <ArrowRight data-icon="inline-end" aria-hidden />
              </Button>
            </div>
            <Button variant="outline" render={<Link href="/services" />}>
              <ArrowLeft aria-hidden />
              All services
            </Button>
          </aside>
        </div>
      </section>
    </>
  );
}
