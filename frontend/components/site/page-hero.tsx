import { cn } from "@/lib/utils";

interface PageHeroProps {
  eyebrow?: string;
  title: React.ReactNode;
  description?: string;
  breadcrumb?: string;
  children?: React.ReactNode;
}

export function PageHero({
  eyebrow,
  title,
  description,
  breadcrumb,
  children,
}: PageHeroProps) {
  return (
    <section className="relative overflow-hidden border-b border-border bg-primary text-primary-foreground">
      <div
        aria-hidden
        className="pointer-events-none absolute inset-0 opacity-[0.08]"
        style={{
          backgroundImage:
            "radial-gradient(circle at 20% 20%, #fff 0, transparent 40%), radial-gradient(circle at 80% 0%, #fff 0, transparent 35%)",
        }}
      />
      <div className="relative mx-auto w-full max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
        {breadcrumb && (
          <p className="mb-4 text-xs font-medium tracking-[0.18em] text-primary-foreground/60 uppercase">
            {breadcrumb}
          </p>
        )}
        {eyebrow && (
          <p className="mb-3 text-xs font-semibold tracking-[0.2em] text-accent uppercase">
            {eyebrow}
          </p>
        )}
        <h1 className="font-heading max-w-3xl text-4xl leading-tight text-balance sm:text-5xl">
          {title}
        </h1>
        {description && (
          <p
            className={cn(
              "mt-5 max-w-2xl text-base leading-relaxed text-primary-foreground/80 sm:text-lg",
            )}
          >
            {description}
          </p>
        )}
        {children}
      </div>
    </section>
  );
}
