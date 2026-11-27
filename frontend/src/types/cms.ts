export interface Author {
  id: number;
  name: string;
}

export interface CmsPage {
  id: number;
  title: string;
  slug: string;
  description: string | null;
  content: string;
  featured_image: string | null;
  featured_image_url: string | null;
  status: 'draft' | 'published';
  published_at: string | null;
  sort_order: number;
  author?: Author | null;
  created_at?: string;
  updated_at?: string;
}

export interface NewsArticle {
  id: number;
  title: string;
  slug: string;
  description: string | null;
  content: string;
  featured_image: string | null;
  featured_image_url: string | null;
  status: 'draft' | 'published';
  published_at: string | null;
  author?: Author | null;
  created_at?: string;
  updated_at?: string;
}

export interface CmsEvent {
  id: number;
  title: string;
  slug: string;
  description: string;
  event_date: string;
  end_date: string | null;
  location: string;
  cover_image: string | null;
  cover_image_url: string | null;
  event_status: 'upcoming' | 'completed' | 'cancelled';
  is_published: boolean;
  author?: Author | null;
}

export interface CmsProgram {
  id: number;
  title: string;
  slug: string;
  description: string;
  objectives: string;
  objectives_list?: string[];
  featured_image: string | null;
  featured_image_url: string | null;
  program_status: 'active' | 'planned' | 'completed' | 'paused';
  is_published: boolean;
  author?: Author | null;
}

export interface GalleryPhoto {
  id: number;
  title: string;
  description: string | null;
  category: string;
  image_path: string;
  image_url: string;
  sort_order: number;
  is_published: boolean;
}

export interface WebsiteSettings {
  organization_name?: string;
  tagline?: string;
  logo?: string | null;
  logo_url?: string | null;
  contact_label?: string;
  contact_title?: string;
  contact_accent?: string;
  contact_text?: string;
  contact_email?: string;
  contact_phone?: string;
  physical_address?: string;
  social_links?: {
    facebook?: string;
    instagram?: string;
    x?: string;
    youtube?: string;
  };
  footer_text?: string;
}

export interface PaginatedResponse<T> {
  data: T[];
  links?: {
    first?: string;
    last?: string;
    prev?: string | null;
    next?: string | null;
  };
  meta?: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}
