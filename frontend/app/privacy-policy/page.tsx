import { LegalPage } from "@/components/site/legal-page";

export const metadata = {
  title: "Privacy Policy",
};

export default function PrivacyPolicyPage() {
  return (
    <LegalPage
      title="Privacy Policy"
      updated="1 August 2026"
      sections={[
        {
          heading: "Who we are",
          body: [
            "Legacy Elderly Homes Foundation Uganda Limited (\"Legacy\", \"we\", \"us\") is an organisation registered in Uganda. We operate www.legacyelderlyhomesfoundationug.org and related services. This policy explains how we collect, use and protect your personal information.",
          ],
        },
        {
          heading: "Information we collect",
          body: [
            "We collect information you provide directly, such as your name, email address, phone number, postal address and, when applicable, donation and volunteering details. When you donate, payment details are processed by our payment providers and are not stored on our servers.",
          ],
        },
        {
          heading: "How we use your information",
          body: [
            "We use your information to process donations and issue receipts, manage volunteer applications and event registrations, respond to enquiries, send newsletters you have subscribed to, and meet our legal and accounting obligations.",
          ],
        },
        {
          heading: "Legal bases for processing",
          body: [
            "We process personal data where you have consented, where processing is necessary to perform a contract with you, to comply with legal obligations, or for our legitimate interests — such as keeping supporters informed about our work — provided your rights are not overridden.",
          ],
        },
        {
          heading: "Sharing your information",
          body: [
            "We do not sell your personal information. We share it only with service providers who help us operate (such as payment gateways and email providers), or where required by law. These providers are bound by confidentiality and data protection obligations.",
          ],
        },
        {
          heading: "Your rights",
          body: [
            "You may request access to, correction of, or deletion of your personal information, withdraw consent for marketing at any time, and object to or restrict certain processing. To exercise any of these rights, contact us at info@legacyelderyhomesfoundationugandalimited.org.",
          ],
        },
        {
          heading: "Data retention",
          body: [
            "We retain personal information only as long as necessary for the purposes described in this policy or as required by Ugandan law, including statutory record-keeping for donations and financial reporting.",
          ],
        },
        {
          heading: "Security",
          body: [
            "We apply appropriate technical and organisational measures to protect your information against loss, misuse and unauthorised access. Donation transactions are processed over encrypted connections by our regulated payment providers.",
          ],
        },
        {
          heading: "Cookies",
          body: [
            "Our website uses essential cookies to keep you signed in and to maintain basic functionality. We do not use advertising trackers on this site.",
          ],
        },
        {
          heading: "Changes to this policy",
          body: [
            "We may update this policy from time to time. The latest version will always be published on this page with the date of the last update.",
          ],
        },
      ]}
    />
  );
}
