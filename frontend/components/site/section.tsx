import { cn } from "@/lib/utils";

interface SectionProps extends Omit<React.HTMLAttributes<HTMLElement>, "title"> {
  eyebrow?: string;
  title?: React.ReactNode;
  description?: string;
  align?: "left" | "center";
  container?: boolean;
  tone?: "light" | "forest" | "cream";
}

const tones = {
  light: "bg-background text-foreground",
  forest: "bg-primary text-primary-foreground",
  cream: "bg-secondary/50 text-foreground",
} as const;

export function Section({
  eyebrow,
  title,
  description,
  align = "left",
  container = true,
  tone = "light",
  className,
  children,
  ...props
}: SectionProps) {
  const centered = align === "center";
  return (
    <section className={cn("py-16 sm:py-24", tones[tone], className)} {...props}>
      <div className={cn(container && "mx-auto w-full max-w-6xl px-4 sm:px-6")}>
        {(eyebrow || title || description) && (
          <div
            className={cn(
              "mb-10 flex max-w-2xl flex-col gap-3 sm:mb-14",
              centered && "mx-auto items-center text-center",
            )}
          >
            {eyebrow && (
              <p className="text-xs font-semibold tracking-[0.2em] text-accent uppercase">
                {eyebrow}
              </p>
            )}
            {title && (
              <h2 className="font-heading text-3xl leading-tight text-balance sm:text-4xl">
                {title}
              </h2>
            )}
            {description && (
              <p className="text-base leading-relaxed text-muted-foreground sm:text-lg">
                {description}
              </p>
            )}
          </div>
        )}
        {children}
      </div>
    </section>
  );
}

export function Eyebrow({
  children,
  className,
  tone = "light",
}: {
  children: React.ReactNode;
  className?: string;
  tone?: "light" | "forest" | "cream";
}) {
  return (
    <p
      className={cn(
        "text-xs font-semibold tracking-[0.2em] uppercase",
        tone === "forest"
          ? "text-accent"
          : tone === "cream"
            ? "text-primary/80"
            : "text-accent",
        className,
      )}
    >
      {children}
    </p>
  );
}
