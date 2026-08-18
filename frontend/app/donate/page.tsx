import { Heart, ShieldCheck, Sparkles, Wallet } from "lucide-react";

import { DonateForm } from "@/components/site/donate-form";
import { PageHero } from "@/components/site/page-hero";
import { fetchPublic } from "@/lib/api";
import { siteConfig } from "@/lib/site";
import type { Paginated, Program } from "@/lib/types";

export const metadata = {
  title: "Donate",
  description:
    "Support elderly persons in Uganda. Donate to Legacy Elderly Homes Foundation for healthcare, meals, residential care and community outreach.",
};

export default async function DonatePage() {
  const programs = await fetchPublic<Paginated<Program>>("/programs?per_page=100");
  const programList = programs?.data ?? [];

  return (
    <>
      <PageHero
        eyebrow="Donate"
        title="Your generosity writes their story"
        description="A donation to Legacy means medicine for ailing joints, a warm meal, a safe bed and a listening ear. Give today and change an elder's tomorrow."
        breadcrumb="Home / Donate"
      >
        <div className="mt-8 flex flex-wrap gap-x-8 gap-y-4">
          {[
            { Icon: ShieldCheck, text: "Secure payments" },
            { Icon: Wallet, text: "Transparent stewardship" },
            { Icon: Heart, text: "Direct impact" },
          ].map(({ Icon, text }) => (
            <span key={text} className="inline-flex items-center gap-2 text-sm text-primary-foreground/85">
              <Icon className="size-4 text-accent" aria-hidden />
              {text}
            </span>
          ))}
        </div>
      </PageHero>

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid w-full max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[1.6fr_1fr] lg:items-start">
          <div className="rounded-2xl bg-card p-6 ring-1 ring-foreground/10 sm:p-8">
            <DonateForm programs={programList} />
          </div>

          <aside className="flex flex-col gap-6">
            <div className="rounded-2xl bg-secondary/60 p-7">
              <Sparkles className="size-7 text-primary" aria-hidden />
              <h2 className="font-heading mt-3 text-xl font-semibold">
                Where your gift goes
              </h2>
              <ul className="mt-4 flex flex-col gap-3 text-sm text-muted-foreground">
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Nutritious meals and daily care for residential elders
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Medicines, check-ups and hospital visits
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Home visits to isolated elders in the community
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Counselling and companionship programmes
                </li>
              </ul>
            </div>

            <div className="rounded-2xl bg-primary p-7 text-primary-foreground">
              <h2 className="font-heading text-xl font-semibold">Prefer to give offline?</h2>
              <p className="mt-2 text-sm leading-relaxed text-primary-foreground/80">
                Call our team to arrange a bank transfer, mobile money transfer
                or to visit one of our homes.
              </p>
              <p className="mt-4 flex flex-col gap-1">
                {siteConfig.phones.map((phone) => (
                  <a
                    key={phone}
                    href={`tel:${phone.replace(/\s/g, "")}`}
                    className="font-heading text-lg font-semibold transition-colors hover:text-accent"
                  >
                    {phone}
                  </a>
                ))}
              </p>
            </div>
          </aside>
        </div>
      </section>
    </>
  );
}
