"use client";

import Link from "next/link";

import { PageHero } from "@/components/site/page-hero";
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion";

const faqs = [
  {
    q: "How do I know my donation reaches the elders?",
    a: "We practise transparent stewardship. Every donation is recorded with a transaction reference and receipt, and our financial reports are shared with supporters. You can also earmark your gift to a specific programme and visit our homes to see the work first-hand.",
  },
  {
    q: "What payment methods do you accept?",
    a: "We accept MTN Mobile Money, Airtel Money, bank card, bank transfer and cash. When you donate online you can choose your preferred method and receive instructions immediately.",
  },
  {
    q: "Can I visit one of your homes?",
    a: "Absolutely — we love visitors. Please contact us in advance so we can arrange a guided visit that is comfortable for our elders and for you.",
  },
  {
    q: "How old must I be to volunteer?",
    a: "Volunteers must be at least 18 years old. Everyone completes a short orientation and safeguarding training before working with elders.",
  },
  {
    q: "Can I donate in kind — food, clothes or medicines?",
    a: "Yes! In-kind donations such as food, clothing, bedding, wheelchairs and medicines are a great help. Please contact us to coordinate delivery and check current needs.",
  },
  {
    q: "How can my company partner with Legacy?",
    a: "We welcome corporate partnerships including sponsorships, employee volunteering, gift-in-kind and cause marketing. Email us at info@legacyelderyhomesfoundationugandalimited.org to start a conversation.",
  },
  {
    q: "Is Legacy a registered organisation?",
    a: "Yes. Legacy Elderly Homes Foundation Uganda Limited is a registered Ugandan organisation. Our registration details are available on request from our office.",
  },
];

export default function FaqPage() {
  return (
    <>
      <PageHero
        eyebrow="FAQ"
        title="Frequently asked questions"
        description="Answers to the questions we hear most. Can't find yours? Just reach out — we're happy to help."
        breadcrumb="Home / FAQ"
      />

      <section className="bg-background py-16 sm:py-20">
        <div className="mx-auto grid w-full max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_1.5fr] lg:items-start">
          <div className="lg:sticky lg:top-24">
            <h2 className="font-heading text-2xl leading-tight text-balance">
              Everything you need to know about supporting our elders
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
              Still have questions? Our team responds within two working days.
            </p>
            <Link
              href="/contact"
              className="mt-4 inline-block text-sm font-medium text-primary underline-offset-4 hover:underline"
            >
              Contact us →
            </Link>
          </div>

          <Accordion className="flex flex-col gap-3">
            {faqs.map(({ q, a }, i) => (
              <AccordionItem key={q} value={`faq-${i}`} className="rounded-2xl bg-card ring-1 ring-foreground/10 not-last:border-0">
                <AccordionTrigger className="px-5 py-4 text-base font-heading font-semibold hover:no-underline">
                  {q}
                </AccordionTrigger>
                <AccordionContent className="px-5 text-muted-foreground">
                  {a}
                </AccordionContent>
              </AccordionItem>
            ))}
          </Accordion>
        </div>
      </section>
    </>
  );
}
