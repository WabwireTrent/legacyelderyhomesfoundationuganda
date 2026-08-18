import { ProgramCard } from "@/components/site/cards";
import { EmptyState } from "@/components/site/empty";
import { PageHero } from "@/components/site/page-hero";
import { Pager } from "@/components/site/pager";
import { CardGridSkeleton } from "@/components/site/skeleton";
import { fetchPublic } from "@/lib/api";
import type { Paginated, Program } from "@/lib/types";

export const metadata = {
  title: "Programmes",
  description:
    "Explore the healthcare, nutrition, residential, counselling, advocacy and outreach programmes of Legacy Elderly Homes Foundation.",
};

interface Props {
  searchParams: Promise<{ page?: string }>;
}

export default async function ProgramsPage({ searchParams }: Props) {
  const { page = "1" } = await searchParams;
  const data = await fetchPublic<Paginated<Program>>(`/programs?per_page=12&page=${page}`);

  return (
    <>
      <PageHero
        eyebrow="Our programmes"
        title="Programmes built around real needs"
        description="From healthcare and nutrition to residential care and community outreach — every programme is designed to help elders live with dignity and joy."
        breadcrumb="Home / Programmes"
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto w-full max-w-6xl px-4 sm:px-6">
          {!data ? (
            <CardGridSkeleton count={6} />
          ) : data.data.length === 0 ? (
            <EmptyState
              title="Programmes coming soon"
              description="Our programme catalogue is being prepared. Check back shortly."
            />
          ) : (
            <>
              <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {data.data.map((program) => (
                  <ProgramCard key={program.id} program={program} />
                ))}
              </div>
              <Pager page={data} />
            </>
          )}
        </div>
      </section>
    </>
  );
}
