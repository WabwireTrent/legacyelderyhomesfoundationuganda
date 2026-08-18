import Link from "next/link";
import { ArrowLeft, Heart } from "lucide-react";

import { Button } from "@/components/ui/button";

export default function NotFound() {
  return (
    <section className="bg-background">
      <div className="mx-auto flex w-full max-w-2xl flex-col items-center gap-6 px-4 py-24 text-center sm:px-6 sm:py-32">
        <span className="grid size-16 place-items-center rounded-full bg-primary/10 text-primary">
          <Heart className="size-8" aria-hidden />
        </span>
        <h1 className="font-heading text-5xl font-semibold text-balance sm:text-6xl">
          404
        </h1>
        <p className="max-w-md text-base leading-relaxed text-muted-foreground">
          The page you&apos;re looking for has moved, or it may not exist yet.
          Let&apos;s get you back home.
        </p>
        <Button size="lg" render={<Link href="/" />}>
          <ArrowLeft aria-hidden />
          Back to home
        </Button>
      </div>
    </section>
  );
}
