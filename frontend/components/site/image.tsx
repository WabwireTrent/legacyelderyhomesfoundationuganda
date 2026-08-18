import Image from "next/image";
import { Heart } from "lucide-react";

import { mediaUrl } from "@/lib/api";
import { cn } from "@/lib/utils";

interface CoverImageProps {
  media?: { url?: string; full_url?: string } | null;
  alt: string;
  className?: string;
  fill?: boolean;
  width?: number;
  height?: number;
  sizes?: string;
}

/**
 * Image that falls back to a branded gradient panel when no media is
 * available (e.g. backend offline or record without an upload).
 */
export function CoverImage({
  media,
  alt,
  className,
  fill,
  width = 800,
  height = 480,
  sizes,
}: CoverImageProps) {
  const src = mediaUrl(media);

  if (!src) {
    return (
      <div
        role="img"
        aria-label={alt}
        className={cn(
          "flex items-center justify-center bg-gradient-to-br from-primary/20 via-secondary to-accent/30",
          fill && "absolute inset-0",
          className,
        )}
      >
        <Heart className="size-10 text-primary/30" aria-hidden />
      </div>
    );
  }

  if (fill) {
    return (
      <Image
        src={src}
        alt={alt}
        fill
        sizes={sizes}
        className={cn("object-cover", className)}
        unoptimized
      />
    );
  }

  return (
    <Image
      src={src}
      alt={alt}
      width={width}
      height={height}
      sizes={sizes}
      className={cn("object-cover", className)}
      unoptimized
    />
  );
}
