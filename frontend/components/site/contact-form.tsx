"use client";

import { useState } from "react";
import { CheckCircle2, Loader2, Send } from "lucide-react";
import { toast } from "sonner";

import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { api, ApiClientError } from "@/lib/api";

const initial = { name: "", email: "", phone: "", subject: "", message: "" };

export function ContactForm() {
  const [values, setValues] = useState(initial);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});
  const [loading, setLoading] = useState(false);
  const [sent, setSent] = useState(false);

  function update(field: keyof typeof initial, value: string) {
    setValues((v) => ({ ...v, [field]: value }));
    setFieldErrors((e) => ({ ...e, [field]: [] }));
  }

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    setFieldErrors({});
    try {
      await api.post("/contact", values, false);
      setSent(true);
    } catch (err) {
      if (err instanceof ApiClientError) {
        setFieldErrors(err.errors ?? {});
        toast.error(err.message);
      } else {
        toast.error("Unable to send your message right now.");
      }
    } finally {
      setLoading(false);
    }
  }

  if (sent) {
    return (
      <div className="flex flex-col items-center gap-4 rounded-2xl bg-card px-6 py-14 text-center ring-1 ring-foreground/10">
        <span className="grid size-14 place-items-center rounded-full bg-primary/10 text-primary">
          <CheckCircle2 className="size-7" aria-hidden />
        </span>
        <h3 className="font-heading text-2xl font-semibold">Message sent</h3>
        <p className="max-w-md text-sm text-muted-foreground">
          Thank you for reaching out. Our team will get back to you within two
          working days.
        </p>
        <Button variant="outline" onClick={() => { setValues(initial); setSent(false); }}>
          Send another message
        </Button>
      </div>
    );
  }

  return (
    <form onSubmit={onSubmit} className="flex flex-col gap-5">
      <div className="grid gap-5 sm:grid-cols-2">
        <Field label="Full name" error={fieldErrors.name}>
          <Input
            required
            value={values.name}
            onChange={(e) => update("name", e.target.value)}
            placeholder="Jane Atim"
          />
        </Field>
        <Field label="Email" error={fieldErrors.email}>
          <Input
            type="email"
            required
            value={values.email}
            onChange={(e) => update("email", e.target.value)}
            placeholder="you@example.com"
          />
        </Field>
      </div>
      <Field label="Phone (optional)" error={fieldErrors.phone}>
        <Input
          type="tel"
          value={values.phone}
          onChange={(e) => update("phone", e.target.value)}
          placeholder="+256 7XX XXX XXX"
        />
      </Field>
      <Field label="Subject" error={fieldErrors.subject}>
        <Input
          required
          value={values.subject}
          onChange={(e) => update("subject", e.target.value)}
          placeholder="How can we help?"
        />
      </Field>
      <Field label="Message" error={fieldErrors.message}>
        <Textarea
          required
          rows={5}
          value={values.message}
          onChange={(e) => update("message", e.target.value)}
          placeholder="Tell us a little about your enquiry…"
        />
      </Field>
      <Button type="submit" size="lg" className="self-start" disabled={loading}>
        {loading ? <Loader2 className="animate-spin" aria-hidden /> : <Send aria-hidden />}
        Send message
      </Button>
    </form>
  );
}

function Field({
  label,
  error,
  children,
}: {
  label: string;
  error?: string[];
  children: React.ReactNode;
}) {
  return (
    <div className="flex flex-col gap-2">
      <Label>{label}</Label>
      {children}
      {error?.[0] && <p className="text-xs text-destructive">{error[0]}</p>}
    </div>
  );
}
