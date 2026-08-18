/** Mirror of the Laravel API resource shapes (see docs/api.md). */

export interface PaginationMeta {
  current_page: number;
  from: number | null;
  last_page: number;
  links: { url: string | null; label: string; active: boolean }[];
  path: string;
  per_page: number;
  to: number | null;
  total: number;
}

export interface Paginated<T> {
  data: T[];
  links: { first: string | null; last: string | null; prev: string | null; next: string | null };
  meta: PaginationMeta;
}

export interface MediaItem {
  id: number;
  model_type: string;
  collection_name: string;
  name: string;
  file_name: string;
  mime_type: string;
  size: number;
  url?: string;
  full_url?: string;
  disk?: string;
  custom_properties?: Record<string, unknown>;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  description?: string | null;
  is_active: boolean;
  created_at?: string;
  updated_at?: string;
}

export interface Program {
  id: number;
  slug: string;
  title: string;
  excerpt?: string | null;
  description?: string | null;
  objectives: string[] | null;
  activities: string[] | null;
  is_active: boolean;
  is_featured: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  cover?: MediaItem | null;
  published_at?: string | null;
}

export interface Service {
  id: number;
  slug: string;
  title: string;
  icon_key?: string | null;
  summary?: string | null;
  description?: string | null;
  is_active: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  published_at?: string | null;
}

export interface NewsPost {
  id: number;
  title: string;
  slug: string;
  excerpt?: string | null;
  body?: string | null;
  tags: string[] | null;
  is_published: boolean;
  published_at?: string | null;
  category: Category | null;
  author?: { id: number; name: string } | null;
  media?: MediaItem[] | null;
  cover?: MediaItem | null;
}

export interface EventItem {
  id: number;
  slug: string;
  title: string;
  description?: string | null;
  venue?: string | null;
  address?: string | null;
  start_date?: string | null;
  end_date?: string | null;
  start_time?: string | null;
  end_time?: string | null;
  capacity?: number | null;
  registration_deadline?: string | null;
  is_featured: boolean;
  is_active: boolean;
  media?: MediaItem[] | null;
  cover?: MediaItem | null;
  registrations_count?: number;
}

export interface EventRegistration {
  id: number;
  event_id: number;
  name: string;
  email: string;
  phone?: string | null;
  organization?: string | null;
  notes?: string | null;
  dietary_requirements?: string | null;
  status: "pending" | "confirmed" | "cancelled" | "attended";
  attended_at?: string | null;
  created_at?: string;
}

export interface GalleryAlbum {
  id: number;
  slug: string;
  name: string;
  description?: string | null;
  is_active: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  media_items_count?: number;
  cover?: MediaItem | null;
  items?: GalleryMedia[];
}

export interface GalleryMedia {
  id: number;
  album_id?: number | null;
  title?: string | null;
  description?: string | null;
  type: "image" | "video";
  is_featured: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  file?: MediaItem | null;
}

export interface Testimonial {
  id: number;
  author_name: string;
  role?: string | null;
  organization?: string | null;
  quote: string;
  rating?: number | null;
  is_featured: boolean;
  is_active: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  photo?: MediaItem | null;
}

export interface Partner {
  id: number;
  name: string;
  website?: string | null;
  description?: string | null;
  is_active: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  logo?: MediaItem | null;
}

export interface TeamMember {
  id: number;
  name: string;
  position: string;
  department?: string | null;
  bio?: string | null;
  email?: string | null;
  phone?: string | null;
  socials?: Record<string, string> | null;
  is_board_member: boolean;
  is_active: boolean;
  sort_order: number;
  media?: MediaItem[] | null;
  photo?: MediaItem | null;
}

export interface Setting {
  id: number;
  key: string;
  value?: string | number | boolean | Record<string, unknown> | null;
  group?: string | null;
  type?: string | null;
  is_public: boolean;
}

export interface MenuItem {
  id: number;
  menu_id: number;
  parent_id?: number | null;
  title: string;
  url?: string | null;
  route?: string | null;
  target: string;
  sort_order: number;
  is_active: boolean;
  children?: MenuItem[];
}

export interface Menu {
  id: number;
  name: string;
  location: string;
  description?: string | null;
  is_active: boolean;
  items?: MenuItem[];
}

export interface PageItem {
  id: number;
  slug: string;
  title: string;
  excerpt?: string | null;
  body?: string | null;
  template?: string | null;
  is_published: boolean;
  published_at?: string | null;
  sort_order: number;
  media?: MediaItem[] | null;
  hero?: MediaItem | null;
}

export interface VolunteerApplication {
  id: number;
  user_id?: number | null;
  first_name: string;
  last_name: string;
  email: string;
  phone?: string | null;
  country?: string | null;
  occupation?: string | null;
  date_of_birth?: string | null;
  skills?: string[] | null;
  interests?: string[] | null;
  availability?: string[] | null;
  why_volunteer?: string | null;
  emergency_contact_name?: string | null;
  emergency_contact_phone?: string | null;
  status: "new" | "under_review" | "approved" | "rejected" | "withdrawn";
  reviewer?: { id: number; name: string } | null;
  review_notes?: string | null;
  reviewed_at?: string | null;
  created_at?: string;
}

export interface Volunteer {
  id: number;
  first_name: string;
  last_name: string;
  email: string;
  phone?: string | null;
  country?: string | null;
  status: "active" | "inactive";
  joined_at?: string | null;
  created_at?: string;
}

export interface Donation {
  id: number;
  transaction_reference: string;
  donor_first_name?: string | null;
  donor_last_name?: string | null;
  donor_email?: string | null;
  donor_phone?: string | null;
  donor_address?: string | null;
  donor_country?: string | null;
  currency: string;
  amount: number;
  is_recurring: boolean;
  frequency: string;
  payment_method: string;
  payment_method_label?: string;
  payment_gateway: string;
  gateway_reference?: string | null;
  payment_intent?: {
    kind: string;
    data?: Record<string, unknown>;
    reference?: string;
  } | null;
  status: string;
  status_label?: string;
  is_anonymous: boolean;
  dedication?: string | null;
  receipt_no?: string | null;
  received_at?: string | null;
  notes?: string | null;
  impact_program?: { id: number; slug: string; title: string } | null;
  donor?: { id: number; name: string; email: string } | null;
  created_at?: string;
  updated_at?: string;
}

export interface Contact {
  id: number;
  name: string;
  email: string;
  phone?: string | null;
  subject: string;
  message: string;
  status: "new" | "read" | "replied" | "archived";
  status_label?: string;
  reply_notes?: string | null;
  replied_at?: string | null;
  replier?: { id: number; name: string } | null;
  created_at?: string;
  updated_at?: string;
}

export interface NewsletterSubscriber {
  id: number;
  email: string;
  name?: string | null;
  status: "subscribed" | "unsubscribed" | "bounced";
  subscribed_at?: string | null;
  unsubscribed_at?: string | null;
  created_at?: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  phone?: string | null;
  country?: string | null;
  locale?: string;
  is_active: boolean;
  last_login_at?: string | null;
  email_verified_at?: string | null;
  created_at?: string;
  updated_at?: string;
  roles: string[];
}

export interface DonationReceipt {
  id: number;
  donation_id: number;
  receipt_number: string;
  issued_at?: string | null;
}

export interface HomeData {
  programs: { data: Program[] };
  news: { data: NewsPost[] };
  events: { data: EventItem[] };
  testimonials: { data: Testimonial[] };
  partners: { data: Partner[] };
  services: { data: Service[] };
  settings: { data: Setting[] };
}

export interface AuthResponse {
  user: User;
  token: string;
}

export interface DashboardData {
  stats: {
    totals: Record<string, number>;
    donation_series: { month: string; total: number }[];
  };
  contact_series: { month: string; total: number }[];
  recent: Record<string, unknown>[];
}

export interface ValidationErrors {
  message?: string;
  errors?: Record<string, string[]>;
}

export interface ApiError {
  status: number;
  message: string;
  errors?: Record<string, string[]>;
}
