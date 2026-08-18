import { PageHero } from "@/components/site/page-hero";
import { siteConfig } from "@/lib/site";

interface LegalPageProps {
  title: string;
  eyebrow?: string;
  updated: string;
  sections: { heading: string; body: string[] }[];
}

export function LegalPage({ title, eyebrow = "Legal", updated, sections }: LegalPageProps) {
  return (
    <>
      <PageHero
        eyebrow={eyebrow}
        title={title}
        breadcrumb={`Home / ${title}`}
      >
        <p className="mt-4 text-sm text-primary-foreground/70">
          Last updated: {updated}
        </p>
      </PageHero>

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto w-full max-w-3xl px-4 sm:px-6">
          <div className="flex flex-col gap-10">
            {sections.map(({ heading, body }) => (
              <div key={heading}>
                <h2 className="font-heading text-xl font-semibold">{heading}</h2>
                {body.map((paragraph, i) => (
                  <p key={i} className="mt-3 text-sm leading-relaxed text-muted-foreground">
                    {paragraph}
                  </p>
                ))}
              </div>
            ))}
          </div>
          <div className="mt-12 rounded-2xl bg-secondary/60 p-6 text-sm leading-relaxed text-muted-foreground">
            Questions about this document? Contact us at
            {" "}
            <a href={`mailto:${siteConfig.email}`} className="font-medium break-all text-primary">
              {siteConfig.email}
            </a>
            .
          </div>
        </div>
      </section>
    </>
  );
}
