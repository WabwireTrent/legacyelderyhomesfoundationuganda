"use client";

import { useState } from "react";
import { Loader2, Send } from "lucide-react";
import { toast } from "sonner";

import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { api } from "@/lib/api";

export function NewsletterForm({
  compact = false,
  className,
}: {
  compact?: boolean;
  className?: string;
}) {
  const [email, setEmail] = useState("");
  const [name, setName] = useState("");
  const [loading, setLoading] = useState(false);

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    try {
      await api.post(
        "/newsletter/subscribe",
        { email, name: name || undefined },
        false,
      );
      toast.success("Almost there — check your inbox to confirm.", {
        description: "We've sent a confirmation link to your email.",
      });
      setEmail("");
      setName("");
    } catch {
      toast.error("Subscription failed", {
        description: "Please check your email and try again.",
      });
    } finally {
      setLoading(false);
    }
  }

  return (
    <form onSubmit={onSubmit} className={className}>
      {!compact && (
        <div className="mb-3">
          <Label htmlFor="newsletter-name" className="sr-only">
            Your name
          </Label>
          <Input
            id="newsletter-name"
            type="text"
            placeholder="Your name (optional)"
            value={name}
            onChange={(e) => setName(e.target.value)}
            className="border-white/15 bg-white/5 text-primary-foreground placeholder:text-primary-foreground/50"
          />
        </div>
      )}
      <div className="flex flex-col gap-2 sm:flex-row">
        <Label htmlFor="newsletter-email" className="sr-only">
          Email address
        </Label>
        <Input
          id="newsletter-email"
          type="email"
          required
          placeholder="you@example.com"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          className="border-white/15 bg-white/5 text-primary-foreground placeholder:text-primary-foreground/50"
        />
        <Button
          type="submit"
          variant="secondary"
          className="bg-accent text-accent-foreground hover:bg-accent/90"
          disabled={loading}
        >
          {loading ? <Loader2 className="animate-spin" aria-hidden /> : <Send aria-hidden />}
          Subscribe
        </Button>
      </div>
    </form>
  );
}
