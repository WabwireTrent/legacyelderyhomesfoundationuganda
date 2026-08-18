import Link from "next/link";
import { notFound } from "next/navigation";
import { ArrowLeft, ArrowRight, CheckCircle2, Heart } from "lucide-react";

import { CoverImage } from "@/components/site/image";
import { PageHero } from "@/components/site/page-hero";
import { CtaBand } from "@/components/site/cta-band";
import { Button } from "@/components/ui/button";
import { fetchPublic } from "@/lib/api";
import type { Program } from "@/lib/types";

interface Props {
  params: Promise<{ slug: string }>;
}

export default async function ProgramDetailPage({ params }: Props) {
  const { slug } = await params;
  const data = await fetchPublic<{ data: Program }>(`/programs/${slug}`);

  if (!data) notFound();

  const program = data.data;
  const objectives = program.objectives ?? [];
  const activities = program.activities ?? [];

  return (
    <>
      <PageHero
        eyebrow="Programme"
        title={program.title}
        description={program.excerpt ?? undefined}
        breadcrumb={`Home / Programmes / ${program.title}`}
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid w-full max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.6fr_1fr] lg:items-start">
          <article className="flex flex-col gap-8">
            <div className="relative aspect-[16/9] overflow-hidden rounded-2xl ring-1 ring-foreground/10">
              <CoverImage
                media={program.cover ?? program.media?.[0]}
                alt={program.title}
                fill
                sizes="(min-width: 1024px) 60vw, 100vw"
              />
            </div>

            <div className="prose prose-stone max-w-none">
              {(program.description ?? "").split(/\n\n+/).map((paragraph, i) => (
                <p
                  key={i}
                  className="mb-4 text-base leading-relaxed text-muted-foreground"
                >
                  {paragraph}
                </p>
              ))}
            </div>

            {objectives.length > 0 && (
              <section>
                <h2 className="font-heading text-2xl font-semibold">Programme objectives</h2>
                <ul className="mt-5 flex flex-col gap-3">
                  {objectives.map((objective, i) => (
                    <li
                      key={i}
                      className="flex items-start gap-3 rounded-xl bg-card p-4 ring-1 ring-foreground/10"
                    >
                      <CheckCircle2 className="mt-0.5 size-5 shrink-0 text-primary" aria-hidden />
                      <span className="text-sm leading-relaxed text-foreground/85">{objective}</span>
                    </li>
                  ))}
                </ul>
              </section>
            )}

            {activities.length > 0 && (
              <section>
                <h2 className="font-heading text-2xl font-semibold">Key activities</h2>
                <ul className="mt-5 flex flex-col gap-3">
                  {activities.map((activity, i) => (
                    <li
                      key={i}
                      className="flex items-start gap-3 rounded-xl bg-secondary/60 p-4"
                    >
                      <span className="mt-1 size-2 shrink-0 rounded-full bg-accent" aria-hidden />
                      <span className="text-sm leading-relaxed text-foreground/85">{activity}</span>
                    </li>
                  ))}
                </ul>
              </section>
            )}
          </article>

          <aside className="flex flex-col gap-6">
            <div className="rounded-2xl bg-primary p-7 text-primary-foreground">
              <Heart className="size-7 text-accent" aria-hidden />
              <h2 className="font-heading mt-3 text-xl font-semibold">
                Support this programme
              </h2>
              <p className="mt-2 text-sm leading-relaxed text-primary-foreground/80">
                Your gift directly funds this work — from meals and medicine to
                care and companionship.
              </p>
              <Button size="lg" className="w-full bg-accent text-accent-foreground hover:bg-accent/90" render={<Link href="/donate" />}>
                Donate to this work
                <ArrowRight data-icon="inline-end" aria-hidden />
              </Button>
            </div>

            <Button variant="outline" render={<Link href="/programs" />}>
              <ArrowLeft aria-hidden />
              All programmes
            </Button>
          </aside>
        </div>
      </section>

      <CtaBand />
    </>
  );
}
