import Image from "next/image";
import Link from "next/link";
import {
  ArrowRight,
  HandHeart,
  HeartHandshake,
  Leaf,
  ShieldCheck,
  Sparkles,
} from "lucide-react";

import { CtaBand } from "@/components/site/cta-band";
import { PageHero } from "@/components/site/page-hero";
import { Section } from "@/components/site/section";
import { Button } from "@/components/ui/button";

const team = [
  {
    name: "Mrs. Annabel Nalwooga Ganya Mudangi",
    role: "Director",
    photo: "/Annabel.jpeg",
  },
  {
    name: "Misa",
    role: "Care Team Member",
    photo: "/Misa.jpeg",
  },
  {
    name: "Mr. Kimbugwe Conrad Jeremy",
    role: "Director",
    qualifications: "LLB, PGDLP, LLM",
    photo: "/Conrad.jpeg",
  },
  {
    name: "Doctor",
    role: "Medical Officer",
    photo: "/Doctor.jpeg",
  },
];

const values = [
  {
    title: "Dignity",
    description:
      "Every elder is treated with respect, warmth and honour — as the treasured people they are.",
    Icon: Sparkles,
  },
  {
    title: "Compassion",
    description:
      "Care that starts with the heart. We listen first, then serve with empathy and patience.",
    Icon: HandHeart,
  },
  {
    title: "Integrity",
    description:
      "Transparent stewardship of every shilling donated, and honest reporting of our impact.",
    Icon: ShieldCheck,
  },
  {
    title: "Community",
    description:
      "Elders are not problems to fix but family to love. We work with, not just for, the community.",
    Icon: HeartHandshake,
  },
];

export default function AboutPage() {
  return (
    <>
      <PageHero
        eyebrow="About us"
        title="Honouring Uganda's elders — one life at a time"
        description="Legacy Elderly Homes Foundation Uganda Limited is on a mission to ensure every elderly person in Uganda ages with dignity, health and belonging."
        breadcrumb="Home / About"
      />

      {/* Story */}
      <Section eyebrow="Our story" title="How Legacy began">
        <div className="grid gap-10 lg:grid-cols-[1fr_1.2fr] lg:items-start">
          <div className="overflow-hidden rounded-2xl bg-secondary/60">
            <div className="flex h-full min-h-64 flex-col justify-end bg-gradient-to-br from-primary/15 via-secondary to-accent/25 p-8">
              <Leaf className="size-10 text-primary" aria-hidden />
              <p className="font-heading mt-4 text-xl leading-snug text-balance">
                Founded in 2018 by a small circle of Ugandan health workers and
                community leaders who saw too many elders left behind.
              </p>
            </div>
          </div>
          <div className="flex flex-col gap-5 text-base leading-relaxed text-muted-foreground">
            <p>
              Legacy began with a simple observation: across Uganda, many elderly
              persons face poverty, isolation and neglect — often after a
              lifetime of caring for their families and communities. We started
              by delivering meals to a handful of elders in Kampala. Today, our
              work spans healthcare, nutrition, residential care, counselling,
              advocacy and community outreach.
            </p>
            <p>
              We are guided by the conviction that aging is not a burden but a
              blessing, and that society is measured by how it treats its
              oldest members. Our name — <em>Legacy</em> — is our promise: to
              ensure no elder&apos;s legacy is one of being forgotten.
            </p>
            <p>
              From a single home on Kampala Road, we have grown into a family of
              staff, volunteers, partners and donors who share one belief — every
              elder deserves to age in the embrace of their community.
            </p>
          </div>
        </div>
      </Section>

      {/* Mission & vision */}
      <Section tone="forest" className="text-primary-foreground">
        <div className="grid gap-10 md:grid-cols-2">
          <div className="rounded-2xl bg-primary-foreground/10 p-8 ring-1 ring-primary-foreground/15">
            <p className="text-xs font-semibold tracking-[0.2em] text-accent uppercase">
              Our mission
            </p>
            <h2 className="font-heading mt-3 text-2xl leading-tight text-balance">
              To provide dignified, compassionate care and support to elderly
              persons in Uganda.
            </h2>
          </div>
          <div className="rounded-2xl bg-primary-foreground/10 p-8 ring-1 ring-primary-foreground/15">
            <p className="text-xs font-semibold tracking-[0.2em] text-accent uppercase">
              Our vision
            </p>
            <h2 className="font-heading mt-3 text-2xl leading-tight text-balance">
              A Uganda where no elder is forgotten, neglected or alone — and
              every older person lives with purpose and peace.
            </h2>
          </div>
        </div>
      </Section>

      {/* Values */}
      <Section
        eyebrow="What we stand for"
        title="Values that shape every visit, meal and hug"
        align="center"
      >
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {values.map(({ title, description, Icon }) => (
            <div
              key={title}
              className="flex flex-col gap-4 rounded-2xl bg-card p-6 ring-1 ring-foreground/10"
            >
              <span className="grid size-11 place-items-center rounded-full bg-primary/10 text-primary">
                <Icon className="size-5" aria-hidden />
              </span>
              <h3 className="font-heading text-lg font-semibold">{title}</h3>
              <p className="text-sm leading-relaxed text-muted-foreground">
                {description}
              </p>
            </div>
          ))}
        </div>
      </Section>

      {/* How we work */}
      <Section eyebrow="How we work" title="Rooted in Uganda, driven by love" tone="cream">
        <div className="grid gap-6 md:grid-cols-3">
          {[
            {
              step: "01",
              title: "We listen",
              description:
                "We start every relationship by understanding each elder's story, needs and dreams — because no two people age alike.",
            },
            {
              step: "02",
              title: "We care holistically",
              description:
                "Healthcare, meals, shelter, companionship and spiritual support work together to restore body, mind and spirit.",
            },
            {
              step: "03",
              title: "We build community",
              description:
                "Volunteers, families, schools and partners wrap around our elders, so support endures long after any single visit.",
            },
          ].map(({ step, title, description }) => (
            <div key={step} className="rounded-2xl bg-card p-7 ring-1 ring-foreground/10">
              <p className="font-heading text-4xl font-semibold text-accent">{step}</p>
              <h3 className="font-heading mt-4 text-xl font-semibold">{title}</h3>
              <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                {description}
              </p>
            </div>
          ))}
        </div>
      </Section>

      {/* Team */}
      <Section
        eyebrow="Our team"
        title="The people behind Legacy"
        description="A small, dedicated family of staff who show up every day to serve Uganda's elders."
        align="center"
      >
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          {team.map(({ name, role, qualifications, photo }) => (
            <div
              key={name}
              className="flex flex-col items-center gap-3 rounded-2xl bg-card p-7 text-center ring-1 ring-foreground/10"
            >
              <div className="relative size-24 overflow-hidden rounded-full ring-2 ring-accent/40">
                <Image src={photo} alt={name} fill sizes="96px" className="object-cover" />
              </div>
              <div>
                <h3 className="font-heading text-lg font-semibold">{name}</h3>
                <p className="mt-1 text-xs font-semibold tracking-wider text-accent uppercase">
                  {role}
                </p>
              </div>
              {qualifications && (
                <p className="text-sm font-medium text-muted-foreground">{qualifications}</p>
              )}
            </div>
          ))}
        </div>
      </Section>

      {/* CTA */}
      <Section align="center">
        <h2 className="font-heading text-3xl text-balance sm:text-4xl">
          Want to be part of our story?
        </h2>
        <p className="mx-auto mt-4 max-w-xl text-base text-muted-foreground">
          Whether you can give your time, your skills or your support, there is
          a place for you at Legacy.
        </p>
        <div className="mt-8 flex flex-wrap justify-center gap-3">
          <Button size="lg" render={<Link href="/donate" />}>
            Donate
            <ArrowRight data-icon="inline-end" aria-hidden />
          </Button>
          <Button size="lg" variant="outline" render={<Link href="/volunteer/apply" />}>
            Volunteer with us
          </Button>
        </div>
      </Section>

      <CtaBand />
    </>
  );
}
