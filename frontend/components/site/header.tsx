"use client";

import Image from "next/image";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { useEffect, useState } from "react";
import { Heart, Menu, X } from "lucide-react";

import { Button } from "@/components/ui/button";
import { mainNav } from "@/lib/site";
import { cn } from "@/lib/utils";

function Logo() {
  return (
    <Link
      href="/"
      aria-label="Legacy Elderly Homes Foundation — home"
      className="flex shrink-0 items-center"
    >
      <Image
        src="/legacy-logo.png"
        alt="Legacy Elderly Homes Foundation"
        width={408}
        height={612}
        priority
        className="h-12 w-auto object-contain sm:h-14 lg:h-16"
      />
    </Link>
  );
}

export function SiteHeader() {
  const pathname = usePathname();
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  useEffect(() => {
    setOpen(false);
  }, [pathname]);

  const isHome = pathname === "/";

  return (
    <header
      className={cn(
        "sticky top-0 z-50 w-full border-b transition-colors",
        scrolled || !isHome
          ? "border-border bg-background/90 backdrop-blur-md"
          : "border-transparent bg-background",
      )}
    >
      <div className="mx-auto grid min-h-[4.5rem] w-full max-w-6xl grid-cols-[auto_1fr_auto] items-center gap-4 px-4 py-2 sm:px-6 lg:min-h-20 lg:py-2">
        <Logo />

        <nav className="font-sans hidden items-center gap-1 justify-self-center lg:flex" aria-label="Main">
          {mainNav.map((item) => (
            <Link
              key={item.href}
              href={item.href}
              className={cn(
                "rounded-md px-3 py-2 text-sm font-medium text-foreground/80 transition-colors hover:bg-muted hover:text-foreground",
                pathname === item.href && "text-primary",
              )}
            >
              {item.label}
            </Link>
          ))}
        </nav>

        <div className="flex items-center gap-2 justify-self-end">
          <Button size="lg" className="hidden sm:inline-flex" render={<Link href="/donate" />}>
            <Heart aria-hidden />
            Donate
          </Button>
          <Button
            variant="ghost"
            size="icon-lg"
            className="lg:hidden"
            aria-label={open ? "Close menu" : "Open menu"}
            aria-expanded={open}
            onClick={() => setOpen((v) => !v)}
          >
            {open ? <X aria-hidden /> : <Menu aria-hidden />}
          </Button>
        </div>
      </div>

      {open && (
        <div className="border-t border-border bg-background lg:hidden">
          <nav className="font-sans mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Mobile">
            {mainNav.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                className={cn(
                  "rounded-md px-3 py-2.5 text-base font-medium text-foreground/85 transition-colors hover:bg-muted",
                  pathname === item.href && "text-primary",
                )}
              >
                {item.label}
              </Link>
            ))}
            <Button className="mt-2 sm:hidden" render={<Link href="/donate" />}>
              <Heart aria-hidden />
              Donate
            </Button>
          </nav>
        </div>
      )}
    </header>
  );
}
