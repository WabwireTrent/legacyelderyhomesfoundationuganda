import { LegalPage } from "@/components/site/legal-page";

export const metadata = {
  title: "Terms of Service",
};

export default function TermsOfServicePage() {
  return (
    <LegalPage
      title="Terms of Service"
      updated="1 August 2026"
      sections={[
        {
          heading: "Acceptance of terms",
          body: [
            "By accessing or using www.legacyelderlyhomesfoundationug.org (the \"Site\"), you agree to be bound by these Terms of Service. If you do not agree, please do not use the Site.",
          ],
        },
        {
          heading: "Use of the Site",
          body: [
            "You may use the Site to learn about our work, make donations, register for events, apply to volunteer and contact our team. You agree to provide accurate information and to use the Site lawfully and respectfully.",
          ],
        },
        {
          heading: "Donations",
          body: [
            "Donations are voluntary contributions to our charitable work. Once made, donations are generally non-refundable. If you make an error, contact us within 7 days and we will work with you to correct it. A transaction reference and, where applicable, a receipt are issued for every donation.",
          ],
        },
        {
          heading: "Volunteering and events",
          body: [
            "Volunteer applications and event registrations are subject to our review and to availability. We may decline an application where safeguarding, capacity or other legitimate reasons require it. Volunteers must be at least 18 years old.",
          ],
        },
        {
          heading: "Intellectual property",
          body: [
            "All content on the Site, including text, images, logos and design, is the property of Legacy or its licensors and may not be reproduced without prior written permission.",
          ],
        },
        {
          heading: "Limitation of liability",
          body: [
            "While we strive for accuracy, the Site is provided \"as is\" without warranties of any kind. To the maximum extent permitted by law, Legacy is not liable for any indirect or consequential loss arising from your use of the Site.",
          ],
        },
        {
          heading: "Third-party links",
          body: [
            "The Site may link to third-party websites, including payment providers. We are not responsible for the content or practices of those sites and encourage you to review their policies.",
          ],
        },
        {
          heading: "Governing law",
          body: [
            "These Terms are governed by the laws of the Republic of Uganda. Any disputes shall be subject to the exclusive jurisdiction of the courts of Uganda.",
          ],
        },
        {
          heading: "Contact",
          body: [
            "For questions about these Terms, contact us at info@legacyelderyhomesfoundationugandalimited.org or Legacy Elderly Homes Foundation Uganda Limited, Bunamwaya Town, Makindye-Ssabagabo, Bunamwaya Division, Wakiso District, P.O. Box 179530, Kampala, Uganda.",
          ],
        },
      ]}
    />
  );
}
