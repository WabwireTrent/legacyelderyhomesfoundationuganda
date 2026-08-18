"use client";

import { useRouter, useSearchParams } from "next/navigation";
import { ChevronLeft, ChevronRight } from "lucide-react";

import { Button } from "@/components/ui/button";
import type { Paginated } from "@/lib/types";

export function Pager<T>({ page }: { page: Paginated<T> }) {
  const router = useRouter();
  const params = useSearchParams();
  const { current_page, last_page, total } = page.meta;

  if (last_page <= 1) return null;

  function go(p: number) {
    const next = new URLSearchParams(params);
    next.set("page", String(p));
    router.push(`?${next.toString()}`);
  }

  const pages: (number | "…")[] = [];
  for (let p = 1; p <= last_page; p++) {
    if (p === 1 || p === last_page || Math.abs(p - current_page) <= 1) {
      pages.push(p);
    } else if (pages[pages.length - 1] !== "…") {
      pages.push("…");
    }
  }

  return (
    <nav className="mt-12 flex flex-col items-center justify-between gap-4 sm:flex-row" aria-label="Pagination">
      <p className="text-sm text-muted-foreground">
        Page {current_page} of {last_page} · {total} items
      </p>
      <div className="flex items-center gap-1.5">
        <Button
          variant="outline"
          size="sm"
          disabled={current_page <= 1}
          onClick={() => go(current_page - 1)}
        >
          <ChevronLeft aria-hidden />
          Previous
        </Button>
        {pages.map((p, i) =>
          p === "…" ? (
            <span key={`gap-${i}`} className="px-1 text-sm text-muted-foreground">
              …
            </span>
          ) : (
            <Button
              key={p}
              variant={p === current_page ? "default" : "outline"}
              size="sm"
              className={p === current_page ? "pointer-events-none" : undefined}
              onClick={() => go(p)}
            >
              {p}
            </Button>
          ),
        )}
        <Button
          variant="outline"
          size="sm"
          disabled={current_page >= last_page}
          onClick={() => go(current_page + 1)}
        >
          Next
          <ChevronRight aria-hidden />
        </Button>
      </div>
    </nav>
  );
}
