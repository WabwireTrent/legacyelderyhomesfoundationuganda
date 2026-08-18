import { Clock, GraduationCap, HandHeart, ShieldCheck, Sparkles, Utensils } from "lucide-react";

import { PageHero } from "@/components/site/page-hero";
import { VolunteerForm } from "@/components/site/volunteer-form";

export const metadata = {
  title: "Volunteer",
  description:
    "Volunteer with Legacy Elderly Homes Foundation Uganda. Share your time, skills and heart with elderly persons who need you.",
};

const ways = [
  {
    Icon: Utensils,
    title: "Share a meal",
    description: "Help prepare, serve or deliver meals to elders at our homes.",
  },
  {
    Icon: GraduationCap,
    title: "Teach a skill",
    description: "Lead classes in crafts, music, literacy or technology.",
  },
  {
    Icon: HandHeart,
    title: "Offer companionship",
    description: "Visit, talk, sing and simply be present with our elders.",
  },
  {
    Icon: Clock,
    title: "Lend professional time",
    description: "Healthcare, legal, IT, marketing or fundraising expertise.",
  },
];

export default function VolunteerPage() {
  return (
    <>
      <PageHero
        eyebrow="Volunteer"
        title="Your time is the greatest gift"
        description="Elders thrive on connection. Join a growing family of volunteers who bring warmth, laughter and care to Uganda's older generation."
        breadcrumb="Home / Volunteer"
      >
        <div className="mt-8 flex items-center gap-3 text-sm text-primary-foreground/85">
          <ShieldCheck className="size-4 text-accent" aria-hidden />
          Volunteers must be 18+. Safeguarding training is provided.
        </div>
      </PageHero>

      {/* Ways to help */}
      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto w-full max-w-6xl px-4 sm:px-6">
          <div className="mb-12 max-w-2xl">
            <p className="text-xs font-semibold tracking-[0.2em] text-accent uppercase">
              Ways to help
            </p>
            <h2 className="font-heading mt-3 text-3xl leading-tight text-balance sm:text-4xl">
              Find the role that fits you
            </h2>
          </div>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {ways.map(({ Icon, title, description }) => (
              <div key={title} className="flex flex-col gap-4 rounded-2xl bg-card p-6 ring-1 ring-foreground/10">
                <span className="grid size-11 place-items-center rounded-full bg-primary/10 text-primary">
                  <Icon className="size-5" aria-hidden />
                </span>
                <h3 className="font-heading text-lg font-semibold">{title}</h3>
                <p className="text-sm leading-relaxed text-muted-foreground">{description}</p>
              </div>
            ))}
          </div>

          <div className="mt-12 grid gap-6 lg:grid-cols-[1fr_1.5fr] lg:items-start">
            <div className="rounded-2xl bg-secondary/60 p-7 lg:sticky lg:top-24">
              <Sparkles className="size-7 text-primary" aria-hidden />
              <h2 className="font-heading mt-3 text-xl font-semibold">
                Why volunteer with Legacy?
              </h2>
              <ul className="mt-4 flex flex-col gap-3 text-sm leading-relaxed text-muted-foreground">
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Flexible schedules that fit your life
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  Orientation and safeguarding training included
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  A warm community of fellow volunteers
                </li>
                <li className="flex gap-3">
                  <span className="mt-1 size-2 shrink-0 rounded-full bg-primary" aria-hidden />
                  The joy of being someone&apos;s favourite visitor
                </li>
              </ul>
            </div>

            <div className="rounded-2xl bg-card p-6 ring-1 ring-foreground/10 sm:p-8">
              <h2 className="font-heading mb-6 text-2xl font-semibold">
                Apply to volunteer
              </h2>
              <VolunteerForm />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
