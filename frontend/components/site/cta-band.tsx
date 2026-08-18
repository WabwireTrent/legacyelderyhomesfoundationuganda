import Link from "next/link";
import { ArrowRight, Heart } from "lucide-react";

import { Button } from "@/components/ui/button";
import { cn } from "@/lib/utils";

interface CtaBandProps {
  title?: string;
  description?: string;
  className?: string;
}

export function CtaBand({
  title = "Help an elder live with dignity",
  description = "Your donation provides healthcare, nutritious meals and a loving home to elderly persons across Uganda. Every contribution matters.",
  className,
}: CtaBandProps) {
  return (
    <section
      className={cn(
        "relative overflow-hidden bg-accent text-accent-foreground",
        className,
      )}
    >
      <div className="mx-auto flex w-full max-w-6xl flex-col items-center gap-8 px-4 py-16 text-center sm:px-6 sm:py-20">
        <span className="grid size-14 place-items-center rounded-full bg-accent-foreground/10">
          <Heart className="size-7" aria-hidden />
        </span>
        <div className="max-w-2xl">
          <h2 className="font-heading text-3xl leading-tight text-balance sm:text-4xl">
            {title}
          </h2>
          <p className="mt-4 text-base leading-relaxed text-accent-foreground/80 sm:text-lg">
            {description}
          </p>
        </div>
        <div className="flex flex-wrap items-center justify-center gap-3">
          <Button size="lg" className="bg-accent-foreground text-accent hover:bg-accent-foreground/90" render={<Link href="/donate" />}>
            Donate now
            <ArrowRight data-icon="inline-end" aria-hidden />
          </Button>
          <Button
            size="lg"
            variant="outline"
            className="border-accent-foreground/30 bg-transparent text-accent-foreground hover:bg-accent-foreground/10"
            render={<Link href="/volunteer/apply" />}
          >
            Volunteer with us
          </Button>
        </div>
      </div>
    </section>
  );
}
