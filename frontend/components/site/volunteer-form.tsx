"use client";

import { useState } from "react";
import { CheckCircle2, Loader2, Send } from "lucide-react";
import { toast } from "sonner";

import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { api, ApiClientError } from "@/lib/api";
import { cn } from "@/lib/utils";

const SKILLS = [
  "Healthcare / Nursing",
  "Counselling",
  "Teaching & Mentoring",
  "Cooking & Nutrition",
  "Administration",
  "IT & Design",
  "Fundraising",
  "Driving",
];

const INTERESTS = [
  "Residential care",
  "Home visits",
  "Community outreach",
  "Events & campaigns",
  "Administration",
];

const AVAILABILITY = [
  "Weekdays",
  "Weekends",
  "Mornings",
  "Afternoons",
  "Evenings",
  "Holidays",
];

const initial = {
  first_name: "",
  last_name: "",
  email: "",
  phone: "",
  country: "",
  occupation: "",
  date_of_birth: "",
  why_volunteer: "",
  emergency_contact_name: "",
  emergency_contact_phone: "",
};

export function VolunteerForm() {
  const [values, setValues] = useState(initial);
  const [skills, setSkills] = useState<string[]>([]);
  const [interests, setInterests] = useState<string[]>([]);
  const [availability, setAvailability] = useState<string[]>([]);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});
  const [loading, setLoading] = useState(false);
  const [sent, setSent] = useState(false);

  function update(field: keyof typeof initial, value: string) {
    setValues((v) => ({ ...v, [field]: value }));
    setFieldErrors((e) => ({ ...e, [field]: [] }));
  }

  function toggle(list: string[], setter: (v: string[]) => void, value: string) {
    setter(list.includes(value) ? list.filter((v) => v !== value) : [...list, value]);
  }

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    setFieldErrors({});
    try {
      await api.post(
        "/volunteer-applications",
        {
          ...values,
          date_of_birth: values.date_of_birth || undefined,
          skills,
          interests,
          availability,
        },
        false,
      );
      setSent(true);
    } catch (err) {
      if (err instanceof ApiClientError) {
        setFieldErrors(err.errors ?? {});
        toast.error(err.message);
      } else {
        toast.error("Unable to submit your application right now.");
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
        <h3 className="font-heading text-2xl font-semibold">Application received</h3>
        <p className="max-w-md text-sm text-muted-foreground">
          Thank you for offering your time and heart. Our volunteer team will
          review your application and reach out with next steps.
        </p>
      </div>
    );
  }

  return (
    <form onSubmit={onSubmit} className="flex flex-col gap-6">
      <div className="grid gap-5 sm:grid-cols-2">
        <Field label="First name" error={fieldErrors.first_name}>
          <Input required value={values.first_name} onChange={(e) => update("first_name", e.target.value)} placeholder="Jane" />
        </Field>
        <Field label="Last name" error={fieldErrors.last_name}>
          <Input required value={values.last_name} onChange={(e) => update("last_name", e.target.value)} placeholder="Atim" />
        </Field>
      </div>

      <div className="grid gap-5 sm:grid-cols-2">
        <Field label="Email" error={fieldErrors.email}>
          <Input type="email" required value={values.email} onChange={(e) => update("email", e.target.value)} placeholder="you@example.com" />
        </Field>
        <Field label="Phone" error={fieldErrors.phone}>
          <Input type="tel" value={values.phone} onChange={(e) => update("phone", e.target.value)} placeholder="+256 7XX XXX XXX" />
        </Field>
      </div>

      <div className="grid gap-5 sm:grid-cols-2">
        <Field label="Country" error={fieldErrors.country}>
          <Input value={values.country} onChange={(e) => update("country", e.target.value)} placeholder="Uganda" />
        </Field>
        <Field label="Occupation" error={fieldErrors.occupation}>
          <Input value={values.occupation} onChange={(e) => update("occupation", e.target.value)} placeholder="e.g. Teacher, Nurse, Student" />
        </Field>
      </div>

      <Field label="Date of birth (you must be 18+)" error={fieldErrors.date_of_birth}>
        <Input type="date" value={values.date_of_birth} onChange={(e) => update("date_of_birth", e.target.value)} />
      </Field>

      <ChipGroup
        label="Your skills"
        options={SKILLS}
        selected={skills}
        onToggle={(v) => toggle(skills, setSkills, v)}
      />
      <ChipGroup
        label="Areas you'd like to help in"
        options={INTERESTS}
        selected={interests}
        onToggle={(v) => toggle(interests, setInterests, v)}
      />
      <ChipGroup
        label="Availability"
        options={AVAILABILITY}
        selected={availability}
        onToggle={(v) => toggle(availability, setAvailability, v)}
      />

      <Field label="Why do you want to volunteer with us?" error={fieldErrors.why_volunteer}>
        <Textarea rows={4} value={values.why_volunteer} onChange={(e) => update("why_volunteer", e.target.value)} placeholder="Tell us what inspires you…" />
      </Field>

      <div className="grid gap-5 rounded-xl bg-secondary/50 p-5 sm:grid-cols-2">
        <Field label="Emergency contact name" error={fieldErrors.emergency_contact_name}>
          <Input value={values.emergency_contact_name} onChange={(e) => update("emergency_contact_name", e.target.value)} placeholder="Full name" />
        </Field>
        <Field label="Emergency contact phone" error={fieldErrors.emergency_contact_phone}>
          <Input type="tel" value={values.emergency_contact_phone} onChange={(e) => update("emergency_contact_phone", e.target.value)} placeholder="+256…" />
        </Field>
      </div>

      <Button type="submit" size="lg" disabled={loading} className="w-full sm:w-auto sm:self-start">
        {loading ? <Loader2 className="animate-spin" aria-hidden /> : <Send aria-hidden />}
        Submit application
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

function ChipGroup({
  label,
  options,
  selected,
  onToggle,
}: {
  label: string;
  options: string[];
  selected: string[];
  onToggle: (value: string) => void;
}) {
  return (
    <div className="flex flex-col gap-3">
      <Label>{label}</Label>
      <div className="flex flex-wrap gap-2">
        {options.map((option) => {
          const active = selected.includes(option);
          return (
            <button
              key={option}
              type="button"
              onClick={() => onToggle(option)}
              className={cn(
                "rounded-full border px-3.5 py-1.5 text-sm font-medium transition-colors",
                active
                  ? "border-primary bg-primary text-primary-foreground"
                  : "border-border bg-card hover:border-primary/60",
              )}
            >
              {option}
            </button>
          );
        })}
      </div>
    </div>
  );
}
