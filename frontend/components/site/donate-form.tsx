"use client";

import { useState } from "react";
import {
  ArrowRight,
  CheckCircle2,
  Copy,
  ExternalLink,
  Heart,
  Landmark,
  Loader2,
  Phone,
  ShieldCheck,
} from "lucide-react";
import { toast } from "sonner";

import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { Textarea } from "@/components/ui/textarea";
import { api, ApiClientError } from "@/lib/api";
import { formatMoney } from "@/lib/format";
import type { Donation, Program } from "@/lib/types";
import { cn } from "@/lib/utils";

const PRESETS = [25000, 50000, 100000, 250000, 500000];

const FREQUENCIES = [
  { value: "one_time", label: "One time" },
  { value: "monthly", label: "Monthly" },
  { value: "quarterly", label: "Quarterly" },
  { value: "annual", label: "Annual" },
];

const METHODS = [
  {
    value: "mtn_momo",
    label: "MTN Mobile Money",
    hint: "MoMo Uganda",
    Icon: Phone,
  },
  {
    value: "airtel_money",
    label: "Airtel Money",
    hint: "Airtel Uganda",
    Icon: Phone,
  },
  {
    value: "card",
    label: "Card",
    hint: "Visa / Mastercard",
    Icon: Landmark,
  },
  {
    value: "bank_transfer",
    label: "Bank transfer",
    hint: "Offline",
    Icon: Landmark,
  },
  { value: "cash", label: "Cash", hint: "In person", Icon: Heart },
];

export function DonateForm({ programs }: { programs: Program[] }) {
  const [amount, setAmount] = useState<number>(50000);
  const [customAmount, setCustomAmount] = useState("");
  const [frequency, setFrequency] = useState("one_time");
  const [method, setMethod] = useState("mtn_momo");
  const [impactProgramId, setImpactProgramId] = useState("");
  const [anonymous, setAnonymous] = useState(false);
  const [dedication, setDedication] = useState("");
  const [details, setDetails] = useState({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    country: "UG",
  });
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({});
  const [loading, setLoading] = useState(false);
  const [result, setResult] = useState<Donation | null>(null);
  const [copied, setCopied] = useState(false);

  function updateDetail(field: keyof typeof details, value: string) {
    setDetails((d) => ({ ...d, [field]: value }));
    setFieldErrors((e) => ({ ...e, [field]: [] }));
  }

  function choosePreset(value: number) {
    setAmount(value);
    setCustomAmount("");
  }

  async function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    setFieldErrors({});
    const finalAmount = customAmount ? Number(customAmount) : amount;
    try {
      const { data } = await api.post<{ data: Donation }>(
        "/donations",
        {
          amount: finalAmount,
          frequency,
          is_recurring: frequency !== "one_time",
          payment_method: method,
          impact_program_id: impactProgramId ? Number(impactProgramId) : undefined,
          is_anonymous: anonymous,
          dedication: dedication || undefined,
          ...details,
        },
        false,
      );
      setResult(data);
    } catch (err) {
      if (err instanceof ApiClientError) {
        setFieldErrors(err.errors ?? {});
        toast.error(err.message);
      } else {
        toast.error("Unable to start your donation right now.");
      }
    } finally {
      setLoading(false);
    }
  }

  if (result) {
    return <DonationResult donation={result} copied={copied} setCopied={setCopied} />;
  }

  return (
    <form onSubmit={onSubmit} className="flex flex-col gap-8">
      {/* Amount */}
      <div className="flex flex-col gap-3">
        <Label>Choose an amount (UGX)</Label>
        <div className="grid grid-cols-3 gap-2 sm:grid-cols-5">
          {PRESETS.map((preset) => (
            <button
              key={preset}
              type="button"
              onClick={() => choosePreset(preset)}
              className={cn(
                "rounded-lg border px-3 py-3 text-sm font-semibold transition-colors",
                !customAmount && amount === preset
                  ? "border-primary bg-primary text-primary-foreground"
                  : "border-border bg-card hover:border-primary/60",
              )}
            >
              {formatMoney(preset)}
            </button>
          ))}
        </div>
        <Input
          type="number"
          min={1000}
          step={1000}
          placeholder="Or enter a custom amount (min 1,000)"
          value={customAmount}
          onChange={(e) => {
            setCustomAmount(e.target.value);
            if (e.target.value) setAmount(0);
          }}
        />
        {fieldErrors.amount?.[0] && (
          <p className="text-xs text-destructive">{fieldErrors.amount[0]}</p>
        )}
      </div>

      {/* Frequency */}
      <div className="flex flex-col gap-3">
        <Label>Frequency</Label>
        <RadioGroup
          value={frequency}
          onValueChange={setFrequency}
          className="flex flex-wrap gap-2"
        >
          {FREQUENCIES.map((f) => (
            <Label
              key={f.value}
              className={cn(
                "cursor-pointer rounded-lg border px-4 py-2.5 text-sm font-medium transition-colors",
                frequency === f.value
                  ? "border-primary bg-primary/5 text-primary"
                  : "border-border hover:border-primary/60",
              )}
            >
              <RadioGroupItem value={f.value} className="sr-only" />
              {f.label}
            </Label>
          ))}
        </RadioGroup>
      </div>

      {/* Program */}
      {programs.length > 0 && (
        <div className="flex flex-col gap-3">
          <Label htmlFor="program">Support a specific program (optional)</Label>
          <select
            id="program"
            value={impactProgramId}
            onChange={(e) => setImpactProgramId(e.target.value)}
            className="h-9 w-full rounded-lg border border-input bg-background px-3 text-sm"
          >
            <option value="">Where it&apos;s needed most</option>
            {programs.map((p) => (
              <option key={p.id} value={p.id}>
                {p.title}
              </option>
            ))}
          </select>
        </div>
      )}

      {/* Payment method */}
      <div className="flex flex-col gap-3">
        <Label>Payment method</Label>
        <div className="grid gap-2 sm:grid-cols-2">
          {METHODS.map(({ value, label, hint, Icon }) => (
            <button
              key={value}
              type="button"
              onClick={() => setMethod(value)}
              className={cn(
                "flex items-center gap-3 rounded-lg border px-4 py-3 text-left transition-colors",
                method === value
                  ? "border-primary bg-primary/5"
                  : "border-border bg-card hover:border-primary/60",
              )}
            >
              <span className="grid size-9 shrink-0 place-items-center rounded-full bg-primary/10 text-primary">
                <Icon className="size-4" aria-hidden />
              </span>
              <span className="flex flex-col">
                <span className="text-sm font-semibold">{label}</span>
                <span className="text-xs text-muted-foreground">{hint}</span>
              </span>
            </button>
          ))}
        </div>
        {fieldErrors.payment_method?.[0] && (
          <p className="text-xs text-destructive">{fieldErrors.payment_method[0]}</p>
        )}
      </div>

      {/* Donor details */}
      <div className="flex flex-col gap-5">
        <div className="grid gap-5 sm:grid-cols-2">
          <DonorField label="First name" error={fieldErrors.first_name}>
            <Input required value={details.first_name} onChange={(e) => updateDetail("first_name", e.target.value)} placeholder="Jane" />
          </DonorField>
          <DonorField label="Last name" error={fieldErrors.last_name}>
            <Input required value={details.last_name} onChange={(e) => updateDetail("last_name", e.target.value)} placeholder="Atim" />
          </DonorField>
        </div>
        <div className="grid gap-5 sm:grid-cols-2">
          <DonorField label="Email" error={fieldErrors.email}>
            <Input type="email" required value={details.email} onChange={(e) => updateDetail("email", e.target.value)} placeholder="you@example.com" />
          </DonorField>
          <DonorField label="Phone" error={fieldErrors.phone}>
            <Input type="tel" required value={details.phone} onChange={(e) => updateDetail("phone", e.target.value)} placeholder="+256 7XX XXX XXX" />
          </DonorField>
        </div>
        <DonorField label="Country code" error={fieldErrors.country}>
          <Input maxLength={2} value={details.country} onChange={(e) => updateDetail("country", e.target.value.toUpperCase())} placeholder="UG" />
        </DonorField>
        <label className="flex items-center gap-3 text-sm">
          <input
            type="checkbox"
            checked={anonymous}
            onChange={(e) => setAnonymous(e.target.checked)}
            className="size-4 rounded border-border accent-[var(--primary)]"
          />
          Keep my donation anonymous
        </label>
        <div className="flex flex-col gap-2">
          <Label htmlFor="dedication">Dedication (optional)</Label>
          <Textarea
            id="dedication"
            rows={3}
            maxLength={500}
            value={dedication}
            onChange={(e) => setDedication(e.target.value)}
            placeholder="In memory of…, in honour of…, or a short note."
          />
        </div>
      </div>

      <Button type="submit" size="lg" disabled={loading} className="w-full sm:w-auto sm:self-start">
        {loading ? <Loader2 className="animate-spin" aria-hidden /> : <Heart aria-hidden />}
        Continue to payment
        <ArrowRight data-icon="inline-end" aria-hidden />
      </Button>
    </form>
  );
}

function DonorField({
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

function DonationResult({
  donation,
  copied,
  setCopied,
}: {
  donation: Donation;
  copied: boolean;
  setCopied: (v: boolean) => void;
}) {
  const intent = donation.payment_intent;
  const isManual = intent?.kind === "manual";
  const isRedirect = intent?.kind === "redirect";
  const isPayload = intent?.kind === "payload";
  const checkoutUrl =
    isRedirect && typeof intent.data?.checkout_url === "string"
      ? (intent.data.checkout_url as string)
      : null;

  async function copyReference() {
    await navigator.clipboard.writeText(donation.transaction_reference);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  }

  return (
    <Card className="flex flex-col gap-6">
      <CardContent className="flex flex-col gap-6">
        <div className="flex items-center gap-4">
          <span className="grid size-12 shrink-0 place-items-center rounded-full bg-primary/10 text-primary">
            <CheckCircle2 className="size-6" aria-hidden />
          </span>
          <div>
            <h3 className="font-heading text-xl font-semibold">
              {isManual ? "Donation recorded" : "Almost there"}
            </h3>
            <p className="text-sm text-muted-foreground">
              {formatMoney(donation.amount)} · {donation.status_label ?? donation.status}
            </p>
          </div>
        </div>

        {isRedirect && checkoutUrl && (
          <div className="rounded-xl bg-secondary/60 p-5">
            <p className="text-sm leading-relaxed text-secondary-foreground">
              You&apos;ll be redirected to our secure payment page to complete your
              donation by card.
            </p>
            <Button className="mt-4" render={<a href={checkoutUrl} target="_blank" rel="noopener noreferrer" />}>
              Continue to payment
              <ExternalLink data-icon="inline-end" aria-hidden />
            </Button>
          </div>
        )}

        {isPayload && (
          <div className="rounded-xl bg-secondary/60 p-5">
            <p className="text-sm leading-relaxed text-secondary-foreground">
              A mobile money request has been initiated on your phone. Enter your
              PIN to approve the payment to <strong>{donation.payment_method_label ?? donation.payment_method}</strong>.
            </p>
            {intentStr(intent, "flw_ref") && (
              <p className="mt-3 text-xs text-muted-foreground">
                Reference: {intentStr(intent, "flw_ref")}
              </p>
            )}
          </div>
        )}

        {isManual && (
          <div className="rounded-xl bg-secondary/60 p-5">
            <h4 className="font-heading text-sm font-semibold text-secondary-foreground">
              Bank transfer details
            </h4>
            <dl className="mt-3 grid gap-2 text-sm text-secondary-foreground">
              {intentStr(intent, "bank_name") && (
                <ManualRow label="Bank" value={intentStr(intent, "bank_name")!} />
              )}
              {intentStr(intent, "account_name") && (
                <ManualRow label="Account name" value={intentStr(intent, "account_name")!} />
              )}
              {intentStr(intent, "account_number") && (
                <ManualRow label="Account number" value={intentStr(intent, "account_number")!} />
              )}
              <ManualRow label="Amount" value={formatMoney(Number(intentStr(intent, "amount") ?? donation.amount))} />
            </dl>
            <p className="mt-4 text-xs text-muted-foreground">
              Use your transaction reference below as the payment description. Our
              team will confirm your donation and issue a receipt.
            </p>
          </div>
        )}

        <div className="flex flex-col gap-2 rounded-xl border border-dashed border-border p-5 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
              Your transaction reference
            </p>
            <p className="mt-1 font-sans text-sm font-semibold">{donation.transaction_reference}</p>
          </div>
          <Button variant="outline" size="sm" onClick={copyReference}>
            {copied ? <CheckCircle2 aria-hidden /> : <Copy aria-hidden />}
            {copied ? "Copied" : "Copy"}
          </Button>
        </div>

        <p className="flex items-start gap-2 text-xs text-muted-foreground">
          <ShieldCheck className="mt-0.5 size-4 shrink-0 text-primary" aria-hidden />
          Payments are processed securely. You&apos;ll receive a receipt by email
          once your donation is confirmed.
        </p>
      </CardContent>
    </Card>
  );
}

function ManualRow({ label, value }: { label: string; value: string }) {
  return (
    <div className="flex justify-between gap-4 border-b border-border/60 pb-2 last:border-0">
      <dt className="text-muted-foreground">{label}</dt>
      <dd className="font-semibold">{value}</dd>
    </div>
  );
}

function intentStr(
  intent: Donation["payment_intent"],
  key: string,
): string | null {
  const value = intent?.data?.[key];
  return value == null ? null : String(value);
}
