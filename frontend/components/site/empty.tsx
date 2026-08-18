import { AlertCircle } from "lucide-react";
import Link from "next/link";

import { Button } from "@/components/ui/button";

export function EmptyState({
  title = "Nothing here yet",
  description = "We haven't published any content in this section yet. Check back soon.",
  ctaHref,
  ctaLabel,
}: {
  title?: string;
  description?: string;
  ctaHref?: string;
  ctaLabel?: string;
}) {
  return (
    <div className="flex flex-col items-center gap-4 rounded-2xl border border-dashed border-border bg-card px-6 py-16 text-center">
      <span className="grid size-12 place-items-center rounded-full bg-muted">
        <AlertCircle className="size-6 text-muted-foreground" aria-hidden />
      </span>
      <div>
        <h3 className="font-heading text-lg font-semibold">{title}</h3>
        <p className="mt-1 max-w-md text-sm text-muted-foreground">{description}</p>
      </div>
      {ctaHref && ctaLabel && (
        <Button variant="outline" render={<Link href={ctaHref} />}>
          {ctaLabel}
        </Button>
      )}
    </div>
  );
}
